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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('member_id');
        });
        DB::table('attendances')->insert(['event_id' => $event->id, 'member_id' => 1]);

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
