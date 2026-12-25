<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FirstReleaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_schedule_owner_can_read_or_change_it(): void
    {
        $owner = User::factory()->create();
        $schedule = $owner->schedules()->create(['title' => 'Morning']);
        $this->actingAs(User::factory()->create());
        $this->get(route('schedule.show', $schedule))->assertForbidden();
        $this->get(route('schedule.edit', $schedule))->assertForbidden();
        $this->put(route('schedule.update', $schedule), ['title' => 'Other', 'slots' => []])->assertForbidden();
        $this->delete(route('schedule.destroy', $schedule))->assertForbidden();
        $slot = ['day' => 'Sunday', 'start_time' => '8:00 AM', 'end_time' => '9:20 AM', 'label' => 'Math'];
        $this->actingAs($owner)->put(route('schedule.update', $schedule), [
            'title' => 'Morning', 'slots' => [$slot],
        ])->assertSessionHasNoErrors()->assertRedirect(route('schedule.show', $schedule));
        $this->put(route('schedule.update', $schedule), [
            'title' => 'Invalid', 'slots' => [[...$slot, 'end_time' => '7:00 AM']],
        ])->assertSessionHasErrors('slots.0.end_time');
        $this->assertSame('Math', $schedule->slots()->sole()->label);
    }

    public function test_a_journal_opens_one_entry_at_a_time_in_creation_order(): void
    {
        $owner = User::factory()->create();
        $book = $owner->journals()->create(['title' => 'Field notes']);
        $book->entries()->create(['title' => 'First walk']);
        $this->actingAs($owner)->post(route('journals.entries.store', $book), ['title' => 'Second walk'])
            ->assertRedirect(route('journals.show', [$book, 'page' => 2]));
        $this->get(route('journals.show', $book))->assertInertia(fn ($page) => $page
            ->where('entry.title', 'First walk')->where('pageCount', 2)->missing('journal.entries'));
        $this->get(route('journals.show', [$book, 'page' => 2]))->assertInertia(fn ($page) => $page
            ->where('entry.title', 'Second walk')->where('pageNumber', 2));
    }

    public function test_a_new_journal_upload_is_private(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $owner = User::factory()->create();
        $journal = $owner->journals()->create(['title' => 'Daily notes']);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j2S8AAAAASUVORK5CYII=');
        $image = \Illuminate\Http\UploadedFile::fake()->createWithContent('photo.png', $png);

        $this->actingAs($owner)->post(route('journals.entries.store', $journal), [
            'title' => 'A photo', 'image' => $image,
        ])->assertSessionHasNoErrors();
        $path = $journal->entries()->sole()->image_path;
        Storage::disk('local')->assertExists($path);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_existing_image_is_moved_intact_and_only_served_to_owner(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $owner = User::factory()->create();
        $journal = $owner->journals()->create(['title' => 'Notes']);
        $entry = $journal->entries()->create(['title' => 'Entry', 'image_path' => 'entries/photo.jpg']);
        Storage::disk('public')->put($entry->image_path, 'original bytes');

        $this->artisan('journal:protect-images')->assertSuccessful();
        $this->artisan('journal:protect-images')->assertSuccessful();
        Storage::disk('public')->assertMissing($entry->image_path);
        $this->assertSame('original bytes', Storage::disk('local')->get($entry->image_path));
        $this->actingAs(User::factory()->create())->get(route('entries.image', $entry))->assertForbidden();
        $this->actingAs($owner)->get(route('entries.image', $entry))->assertOk()->assertStreamedContent('original bytes');
    }

    public function test_today_adds_to_existing_calendar_and_focus_retries_count_once(): void
    {
        $user = User::factory()->create();
        $date = '2026-11-08';
        $old = ['text' => 'Read', 'done' => true];
        $plan = $user->dayPlans()->create(['date' => $date, 'notes' => 'Keep this', 'tasks' => [$old]]);
        $this->actingAs($user)->post('/today/tasks', ['date' => $date, 'text' => 'Study'])
            ->assertSessionHasNoErrors();
        $this->patch('/today/tasks/1', ['date' => $date, 'text' => 'Study', 'done' => true])
            ->assertSessionHasNoErrors();
        $plan->refresh();
        $this->assertSame([$old, ['text' => 'Study', 'done' => true]], $plan->tasks);
        $this->assertSame('Keep this', $plan->notes);

        $session = ['duration' => 25, 'session_key' => (string) \Illuminate\Support\Str::uuid()];
        $this->postJson('/pomodoros', $session)->assertOk();
        $this->postJson('/pomodoros', $session)->assertOk();
        $this->assertSame(1, $user->pomodoros()->count());
    }
}
