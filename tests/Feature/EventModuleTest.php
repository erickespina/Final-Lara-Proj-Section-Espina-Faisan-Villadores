<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EventModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-26 12:00:00'));
    }

    public function test_guests_are_redirected_from_events(): void
    {
        $this->get(route('events.index'))->assertRedirect(route('login'));
    }

    public function test_staff_can_create_view_and_update_an_event(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $this->actingAs($user)->post(route('events.store'), $this->eventData())
            ->assertSessionHas('success');

        $event = Event::firstOrFail();
        $this->assertEquals($user->id, $event->user_id);
        $this->get(route('events.show', $event))->assertOk()->assertSee('Community Day');
        $this->get(route('events.edit', $event))->assertOk();
        $this->put(route('events.update', $event), $this->eventData(['venue' => 'Gym']))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('events', ['id' => $event->id, 'venue' => 'Gym']);
    }

    public function test_invalid_event_fields_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->from(route('events.create'))
            ->post(route('events.store'), $this->eventData([
                'end_time' => '08:00',
                'max_participants' => 0,
                'status' => 'invalid',
            ]))->assertSessionHasErrors(['end_time', 'max_participants', 'status']);
        $this->assertDatabaseCount('events', 0);
    }

    public function test_editing_requires_creator_or_admin_and_deletion_requires_admin(): void
    {
        $creator = User::factory()->create(['role' => 'staff']);
        $other = User::factory()->create(['role' => 'staff']);
        $admin = User::factory()->create(['role' => 'admin']);
        $event = Event::create($this->eventData() + ['user_id' => $creator->id]);

        $this->actingAs($other)->get(route('events.edit', $event))->assertForbidden();
        $this->put(route('events.update', $event), $this->eventData())->assertForbidden();
        $this->actingAs($creator)->delete(route('events.destroy', $event))->assertForbidden();
        $this->actingAs($admin)->get(route('events.edit', $event))->assertOk();
        $this->delete(route('events.destroy', $event))->assertSessionHas('success');
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_events_with_attendance_records_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = Event::create($this->eventData() + ['user_id' => $admin->id]);
               $member = \App\Models\Member::create(['student_id' => 'T-1', 'first_name' => 'Test', 'last_name' => 'Member']);
        \App\Models\Attendance::create([
            'event_id' => $event->id,
            'member_id' => $member->id,
            'attendance_status' => 'Present',
            'attendance_date' => $event->event_date,
        ]);
        $this->actingAs($admin)->delete(route('events.destroy', $event))->assertSessionHas('error');
        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }

    public function test_search_and_status_filter_work(): void
    {
        $user = User::factory()->create();
        Event::create($this->eventData() + ['user_id' => $user->id]);
        Event::create($this->eventData(['event_name' => 'Sports Fest', 'status' => 'completed']) + ['user_id' => $user->id]);

        $this->actingAs($user)->get(route('events.index', ['search' => 'Sports', 'status' => 'completed']))
            ->assertOk()->assertSee('Sports Fest')->assertDontSee('Community Day');
    }

    public function test_date_filters_and_sort_apply_to_the_full_directory(): void
    {
        $user = User::factory()->create();
        Event::create($this->eventData(['event_name' => 'Later Event', 'event_date' => '2027-02-20']) + ['user_id' => $user->id]);
        Event::create($this->eventData(['event_name' => 'Earlier Event', 'event_date' => '2027-02-10']) + ['user_id' => $user->id]);
        Event::create($this->eventData(['event_name' => 'Outside Range', 'event_date' => '2027-03-01']) + ['user_id' => $user->id]);

        $this->actingAs($user)->get(route('events.index', [
            'from' => '2027-02-01', 'to' => '2027-02-28', 'sort' => 'date_asc',
        ]))->assertOk()->assertSeeInOrder(['Earlier Event', 'Later Event'])->assertDontSee('Outside Range');
    }

    public function test_overlapping_active_events_at_the_same_venue_are_rejected(): void
    {
        $user = User::factory()->create();
        Event::create($this->eventData() + ['user_id' => $user->id]);

        $this->actingAs($user)->post(route('events.store'), $this->eventData([
            'event_name' => 'Second event', 'venue' => '  MAIN   HALL ', 'start_time' => '10:00', 'end_time' => '12:00',
        ]))->assertSessionHasErrors('venue');

        $this->post(route('events.store'), $this->eventData([
            'event_name' => 'Adjacent event', 'start_time' => '11:00', 'end_time' => '12:00',
        ]))->assertSessionHas('success');
    }

    public function test_an_event_can_be_duplicated_as_a_draft_without_creating_a_record(): void
    {
        $user = User::factory()->create();
        $event = Event::create($this->eventData() + ['user_id' => $user->id]);

        $this->actingAs($user)->get(route('events.duplicate', $event))
            ->assertOk()->assertSee('Duplicate event')->assertSee('Community Day');
        $this->assertDatabaseCount('events', 1);
    }

    public function test_ajax_filter_returns_only_the_results_fragment(): void
    {
        $user = User::factory()->create();
        Event::create($this->eventData() + ['user_id' => $user->id]);

        $this->actingAs($user)->get(route('events.index', ['search' => 'Community']), [
            'X-Requested-With' => 'XMLHttpRequest',
        ])->assertOk()->assertSee('Community Day')->assertDontSee('Events workspace');
    }

    public function test_twelve_hour_time_selections_are_saved_correctly(): void
    {
        $user = User::factory()->create();
        $data = $this->eventData([
            'start_hour' => '12', 'start_minute' => '00', 'start_period' => 'AM',
            'end_hour' => '12', 'end_minute' => '30', 'end_period' => 'PM',
        ]);

        $this->actingAs($user)->post(route('events.store'), $data)->assertSessionHas('success');
        $event = Event::firstOrFail();
        $this->assertSame('00:00', substr($event->start_time, 0, 5));
        $this->assertSame('12:30', substr($event->end_time, 0, 5));
    }

    public function test_incomplete_time_selections_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('events.store'), $this->eventData([
            'start_hour' => '13', 'start_minute' => '00', 'start_period' => 'AM',
        ]))->assertSessionHasErrors('start_time');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_new_events_cannot_be_scheduled_in_the_past(): void
    {
        $this->actingAs(User::factory()->create())->post(route('events.store'), $this->eventData([
            'event_date' => '2026-12-21',
        ]))->assertSessionHasErrors('event_date');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_historical_event_can_keep_its_date_but_cannot_be_rescheduled_to_another_past_date(): void
    {
        $user = User::factory()->create();
        $event = Event::create($this->eventData(['event_date' => '2026-12-21']) + ['user_id' => $user->id]);

        $this->actingAs($user)->put(route('events.update', $event), $this->eventData([
            'event_date' => '2026-12-21',
        ]))->assertSessionHas('success');

        $this->put(route('events.update', $event), $this->eventData([
            'event_date' => '2026-12-22',
        ]))->assertSessionHasErrors('event_date');
    }

    private function eventData(array $overrides = []): array
    {
        return array_merge([
            'event_name' => 'Community Day',
            'description' => 'A school activity.',
            'venue' => 'Main Hall',
            'event_date' => '2027-01-15',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'max_participants' => 100,
            'status' => 'upcoming',
        ], $overrides);
    }
}
