<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_tasks_for_another_date_preserves_its_notes_and_meetings(): void
    {
        $user = User::factory()->create();
        $date = '2028-02-29';
        $oldTasks = [['text' => 'First draft', 'done' => false]];
        $plan = $user->dayPlans()->create(['date' => $date, 'notes' => 'Keep me', 'tasks' => $oldTasks]);
        $meeting = [
            'id' => (string) \Illuminate\Support\Str::uuid(), 'title' => 'Study group',
            'start' => '10:30', 'end' => '11:00', 'url' => 'https://calendly.com/example/study',
        ];
        $this->actingAs($user)->post(route('plan.store'), [
            'date' => $date, 'meetings' => [$meeting], 'previous' => ['meetings' => []],
        ])->assertSessionHasNoErrors();

        $newTasks = [['text' => 'Final draft', 'done' => true]];
        $this->post(route('plan.store'), [
            'date' => $date, 'tasks' => $newTasks, 'previous' => ['tasks' => $oldTasks],
        ])->assertSessionHasNoErrors();
        $this->post(route('plan.store'), [
            'date' => $date, 'tasks' => [], 'previous' => ['tasks' => $oldTasks],
        ])->assertSessionHasErrors('conflict');
        $plan->refresh();
        $this->assertSame('Keep me', $plan->notes);
        $this->assertSame($newTasks, $plan->tasks);
        $this->assertEquals([$meeting], $plan->meetings);

        $this->get(route('plan.create', ['year' => 2028, 'month' => 1]))
            ->assertInertia(fn ($page) => $page->component('Plan/Create')
                ->where("plans.$date.meetings.0.title", 'Study group'));
        $this->actingAs(User::factory()->create())->get(route('plan.create', ['year' => 2028, 'month' => 1]))
            ->assertInertia(fn ($page) => $page->missing("plans.$date"));
    }

    public function test_meeting_completion_is_shared_without_copying_a_task(): void
    {
        $user = User::factory()->create();
        $date = '2028-02-29';
        $meeting = [
            'id' => (string) \Illuminate\Support\Str::uuid(), 'title' => 'Design review',
            'start' => '09:00', 'end' => '09:30',
        ];
        $plan = $user->dayPlans()->create(['date' => $date, 'meetings' => [$meeting], 'tasks' => []]);
        $dashboard = route('dashboard', ['date' => $date]);
        $this->actingAs($user)->get($dashboard)->assertInertia(fn ($page) => $page
            ->where('meetings.0.title', 'Design review')->has('tasks', 0));

        $this->post(route('plan.store'), [
            'date' => $date, 'meetings' => [$meeting + ['done' => true]], 'previous' => ['meetings' => [$meeting]],
        ])->assertSessionHasNoErrors();
        $this->get($dashboard)->assertInertia(fn ($page) => $page->where('meetings.0.done', true));
        $this->assertSame([], $plan->fresh()->tasks);
        $this->get(route('dashboard', ['date' => '2028-03-01']))->assertInertia(fn ($page) => $page->has('meetings', 0));
        $this->actingAs(User::factory()->create())->get($dashboard)->assertInertia(fn ($page) => $page->has('meetings', 0));
    }

    public function test_rescheduling_moves_only_the_selected_meeting_and_rejects_stale_edits(): void
    {
        $user = User::factory()->create();
        $meeting = [
            'id' => (string) \Illuminate\Support\Str::uuid(), 'title' => 'Review', 'done' => true,
            'start' => '09:00', 'end' => '10:00', 'url' => 'https://example.test/room',
        ];
        $other = array_replace($meeting, ['id' => (string) \Illuminate\Support\Str::uuid()]);
        $source = $user->dayPlans()->create(['date' => '2028-02-29', 'meetings' => [$meeting], 'notes' => 'Keep']);
        $target = $user->dayPlans()->create(['date' => '2028-03-01', 'meetings' => [$other]]);
        $url = route('plan.meetings.update', $meeting['id']);
        $changes = [
            'source_date' => '2028-02-29', 'date' => '2028-03-01', 'title' => 'Catch-up',
            'start' => '08:00', 'end' => '08:30', 'url' => null, 'previous' => $meeting,
        ];
        $this->actingAs(User::factory()->create())->patch($url, $changes)->assertSessionHasErrors('conflict');
        $this->actingAs($user)->patch($url, $changes)->assertSessionHasNoErrors();
        $this->patch($url, $changes)->assertSessionHasErrors('conflict');
        $this->assertSame([], $source->fresh()->meetings);
        $this->assertSame('Keep', $source->fresh()->notes);
        [$moved, $untouched] = $target->fresh()->meetings;
        $this->assertSame($other, $untouched);
        $this->assertSame(array_replace($meeting, ['title' => 'Catch-up', 'start' => '08:00', 'end' => '08:30', 'url' => null]), $moved);
    }

    public function test_invalid_meetings_do_not_write_a_day_plan(): void
    {
        $this->actingAs(User::factory()->create())->post(route('plan.store'), [
            'date' => '2028-02-29', 'meetings' => [[
                'id' => (string) \Illuminate\Support\Str::uuid(), 'title' => 'Study group',
                'start' => '11:00', 'end' => '10:30', 'url' => 'invalid',
            ]],
        ])->assertSessionHasErrors(['meetings.0.end', 'meetings.0.url']);
        $this->assertDatabaseCount('day_plans', 0);
    }
}
