<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleSlotTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_activity_can_move_without_replacing_other_blocks(): void
    {
        $owner = User::factory()->create();
        $schedule = $owner->schedules()->create(['title' => 'Campus']);
        $morning = $schedule->slots()->create([
            'day' => 'Monday', 'label' => 'Class', 'start_time' => '09:00', 'end_time' => '10:00',
        ]);
        $activity = ['day' => 'Monday', 'label' => 'Lunch', 'start_time' => '12:00 PM', 'end_time' => '1:00 PM'];
        $this->actingAs($owner)->post(route('schedule.slots.store', $schedule), $activity)
            ->assertSessionHasNoErrors()->assertRedirect(route('schedule.show', $schedule));
        $lunch = $schedule->slots()->where('label', 'Lunch')->sole();
        $url = route('schedule.slots.update', [$schedule, $lunch]);
        $this->patch($url, [...$activity, 'end_time' => '11:00 AM'])->assertSessionHasErrors('end_time');
        $this->patch($url, [...$activity, 'day' => 'Friday'])->assertSessionHasNoErrors();
        $this->assertSame('Friday', $lunch->refresh()->day);
        $this->delete($url)->assertRedirect(route('schedule.show', $schedule));
        $this->assertTrue($schedule->slots()->sole()->is($morning));
        $this->assertSame('09:00', $morning->refresh()->start_time);
    }

    public function test_other_schedules_cannot_be_used_to_change_a_block(): void
    {
        $owner = User::factory()->create();
        $foreign = User::factory()->create()->schedules()->create(['title' => 'Private']);
        $own = $owner->schedules()->create(['title' => 'Work']);
        $data = ['day' => 'Friday', 'label' => 'Lunch', 'start_time' => '1:00 PM', 'end_time' => '2:00 PM'];
        $slot = $foreign->slots()->create($data);
        $this->actingAs($owner)->post(route('schedule.slots.store', $foreign), $data)->assertForbidden();
        $this->patch(route('schedule.slots.update', [$foreign, $slot]), $data)->assertForbidden();
        $this->delete(route('schedule.slots.destroy', [$own, $slot]))->assertNotFound();
        $this->assertTrue($foreign->slots()->sole()->is($slot));
    }
}
