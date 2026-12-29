<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\RequiredResource;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSchoolDataSeeder extends Seeder
{
    public function run(): void
    {
        $officer = User::where('email', 'staff@org.test')->first();
        $admin = User::where('email', 'admin@org.test')->first();

        if (! $officer || ! $admin) {
            return;
        }

        $samples = [
            ['name' => 'Welcome Week Gathering', 'description' => 'Welcome program for new and returning organization members.', 'venue' => 'Main Hall', 'days' => 7, 'start' => '09:00', 'end' => '12:00', 'capacity' => 80, 'request' => 'pending', 'resource' => 'Wireless microphone', 'quantity' => 2, 'resource_status' => 'pending'],
            ['name' => 'Campus Clean-Up Day', 'description' => 'A campus-wide community service activity.', 'venue' => 'North Quad', 'days' => 14, 'start' => '08:00', 'end' => '11:00', 'capacity' => 50, 'request' => 'approved', 'resource' => 'Reusable gloves', 'quantity' => 30, 'resource_status' => 'approved'],
            ['name' => 'Student Tech Forum', 'description' => 'Student speakers share technology projects and ideas.', 'venue' => 'Computer Lab 1', 'days' => 21, 'start' => '13:00', 'end' => '16:00', 'capacity' => 60, 'request' => 'pending', 'resource' => 'HDMI projector', 'quantity' => 1, 'resource_status' => 'pending'],
            ['name' => 'Culture Week Exhibit', 'description' => 'An exhibit celebrating student culture and creativity.', 'venue' => 'Activity Hall', 'days' => 28, 'start' => '10:00', 'end' => '15:00', 'capacity' => 100, 'request' => 'rejected', 'resource' => 'Display tables', 'quantity' => 8, 'resource_status' => 'rejected'],
            ['name' => 'Leadership Workshop', 'description' => 'A practical workshop for organization officers.', 'venue' => 'Conference Room', 'days' => 35, 'start' => '09:30', 'end' => '12:30', 'capacity' => 35, 'request' => 'approved', 'resource' => 'Whiteboard markers', 'quantity' => 6, 'resource_status' => 'pending'],
        ];

        foreach ($samples as $sample) {
            $booking = Booking::updateOrCreate(
                ['user_id' => $officer->id, 'event_name' => $sample['name']],
                [
                    'description' => $sample['description'],
                    'venue' => $sample['venue'],
                    'event_date' => now()->addDays($sample['days'])->toDateString(),
                    'start_time' => $sample['start'],
                    'end_time' => $sample['end'],
                    'max_participants' => $sample['capacity'],
                    'status' => 'upcoming',
                ],
            );

            $isPending = $sample['request'] === 'pending';
            BookingRequest::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'status' => $sample['request'],
                    'remarks' => $isPending ? null : 'Demo review note for this booking request.',
                    'reviewed_by' => $isPending ? null : $admin->id,
                    'reviewed_at' => $isPending ? null : now(),
                ],
            );

            $resourcePending = $sample['resource_status'] === 'pending';
            RequiredResource::updateOrCreate(
                ['booking_id' => $booking->id, 'resource_name' => $sample['resource']],
                [
                    'quantity' => $sample['quantity'],
                    'remarks' => 'Demo request for '.$sample['name'].'.',
                    'status' => $sample['resource_status'],
                    'reviewed_by' => $resourcePending ? null : $admin->id,
                    'review_remarks' => $resourcePending ? null : 'Demo review note for this resource request.',
                    'reviewed_at' => $resourcePending ? null : now(),
                ],
            );
        }
    }
}
