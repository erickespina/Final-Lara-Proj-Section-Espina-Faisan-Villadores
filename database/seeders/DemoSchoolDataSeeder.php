<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DemoSchoolDataSeeder extends Seeder
{
    public function run(): void
    {
        $officer = User::where('email', 'staff@org.test')->first();
        $admin = User::where('email', 'admin@org.test')->first();

        if (! $officer || ! $admin) {
            return;
        }

        $now = now();
        $students = [
            ['student_id' => 'DEMO-0001', 'first_name' => 'Avery', 'last_name' => 'Santos', 'course' => 'BSIT', 'year_level' => '1st Year', 'contact_number' => '09000000001', 'email' => 'avery.santos@org.test', 'status' => 'Active'],
            ['student_id' => 'DEMO-0002', 'first_name' => 'Jordan', 'last_name' => 'Reyes', 'course' => 'BSIT', 'year_level' => '2nd Year', 'contact_number' => '09000000002', 'email' => 'jordan.reyes@org.test', 'status' => 'Active'],
            ['student_id' => 'DEMO-0003', 'first_name' => 'Casey', 'last_name' => 'Cruz', 'course' => 'BSCS', 'year_level' => '1st Year', 'contact_number' => '09000000003', 'email' => 'casey.cruz@org.test', 'status' => 'Active'],
            ['student_id' => 'DEMO-0004', 'first_name' => 'Taylor', 'last_name' => 'Garcia', 'course' => 'BSIT', 'year_level' => '3rd Year', 'contact_number' => '09000000004', 'email' => 'taylor.garcia@org.test', 'status' => 'Active'],
        ];

        $memberColumns = [
            'student_id', 'first_name', 'last_name', 'course', 'year_level',
            'contact_number', 'email', 'status', 'created_at', 'updated_at',
        ];

        if (! $this->hasColumns('members', $memberColumns)) {
            return;
        }

        foreach ($students as $student) {
            DB::table('members')->updateOrInsert(
                ['student_id' => $student['student_id']],
                [...$student, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        $bookings = [
            ['event_name' => 'Welcome Week Gathering', 'description' => 'A sample organization welcome booking.', 'venue' => 'Main Hall', 'event_date' => $now->copy()->addDays(7)->toDateString(), 'start_time' => '09:00:00', 'end_time' => '12:00:00', 'max_participants' => 80, 'status' => 'Upcoming'],
            ['event_name' => 'Campus Clean-Up Day', 'description' => 'A sample school community service booking.', 'venue' => 'North Quad', 'event_date' => $now->copy()->addDays(14)->toDateString(), 'start_time' => '08:00:00', 'end_time' => '11:00:00', 'max_participants' => 50, 'status' => 'Upcoming'],
            ['event_name' => 'Student Tech Forum', 'description' => 'A sample student technology forum booking.', 'venue' => 'Computer Lab 1', 'event_date' => $now->copy()->addDays(21)->toDateString(), 'start_time' => '13:00:00', 'end_time' => '16:00:00', 'max_participants' => 60, 'status' => 'Upcoming'],
        ];

        $bookingColumns = [
            'user_id', 'event_name', 'description', 'venue', 'event_date', 'start_time',
            'end_time', 'max_participants', 'status', 'created_at', 'updated_at',
        ];

        if (! $this->hasColumns('bookings', $bookingColumns)) {
            return;
        }

        foreach ($bookings as $booking) {
            DB::table('bookings')->updateOrInsert(
                ['user_id' => $officer->id, 'event_name' => $booking['event_name']],
                [...$booking, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        $bookingIds = DB::table('bookings')
            ->where('user_id', $officer->id)
            ->whereIn('event_name', array_column($bookings, 'event_name'))
            ->pluck('id', 'event_name');

        $resources = [
            ['event_name' => 'Welcome Week Gathering', 'resource_name' => 'Microphone', 'quantity' => 2, 'remarks' => 'For hosts and announcements.'],
            ['event_name' => 'Welcome Week Gathering', 'resource_name' => 'Speaker', 'quantity' => 2, 'remarks' => 'Main hall sound system.'],
            ['event_name' => 'Campus Clean-Up Day', 'resource_name' => 'Gloves', 'quantity' => 30, 'remarks' => 'Reusable work gloves.'],
            ['event_name' => 'Student Tech Forum', 'resource_name' => 'Projector', 'quantity' => 1, 'remarks' => 'HDMI connection required.'],
        ];

        if ($this->hasColumns('required_resources', ['booking_id', 'resource_name', 'quantity', 'remarks', 'created_at', 'updated_at'])) {
            foreach ($resources as $resource) {
                $bookingId = $bookingIds->get($resource['event_name']);

                if ($bookingId) {
                    DB::table('required_resources')->updateOrInsert(
                        ['booking_id' => $bookingId, 'resource_name' => $resource['resource_name']],
                        [
                            'quantity' => $resource['quantity'],
                            'remarks' => $resource['remarks'],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ],
                    );
                }
            }
        }

        $requests = [
            ['event_name' => 'Welcome Week Gathering', 'status' => 'Approved', 'remarks' => 'Approved for the scheduled date.'],
            ['event_name' => 'Campus Clean-Up Day', 'status' => 'Pending', 'remarks' => 'Awaiting admin review.'],
            ['event_name' => 'Student Tech Forum', 'status' => 'Rejected', 'remarks' => 'Please submit an alternate venue.'],
        ];

        if ($this->hasColumns('requests', ['booking_id', 'reviewed_by', 'status', 'remarks', 'reviewed_at', 'created_at', 'updated_at'])) {
            foreach ($requests as $request) {
                $bookingId = $bookingIds->get($request['event_name']);

                if ($bookingId) {
                    DB::table('requests')->updateOrInsert(
                        ['booking_id' => $bookingId],
                        [
                            'reviewed_by' => $request['status'] === 'Pending' ? null : $admin->id,
                            'status' => $request['status'],
                            'remarks' => $request['remarks'],
                            'reviewed_at' => $request['status'] === 'Pending' ? null : $now,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ],
                    );
                }
            }
        }

        $attendeeColumns = [
            'booking_id', 'member_id', 'recorded_by', 'role', 'status', 'attendance_date',
            'morning_time_in', 'lunch_time_out', 'afternoon_time_in', 'afternoon_time_out',
            'created_at', 'updated_at',
        ];

        if (! $this->hasColumns('attendees', $attendeeColumns)) {
            return;
        }

        $memberIds = DB::table('members')
            ->whereIn('student_id', array_column($students, 'student_id'))
            ->pluck('id', 'student_id');

        foreach ($bookings as $bookingIndex => $booking) {
            $bookingId = $bookingIds->get($booking['event_name']);

            foreach ($students as $studentIndex => $student) {
                $memberId = $memberIds->get($student['student_id']);

                if (! $bookingId || ! $memberId) {
                    continue;
                }

                $present = ($bookingIndex + $studentIndex) % 4 !== 0;

                DB::table('attendees')->updateOrInsert(
                    ['booking_id' => $bookingId, 'member_id' => $memberId],
                    [
                        'recorded_by' => $officer->id,
                        'role' => 'student',
                        'status' => $present ? 'Present' : 'Absent',
                        'attendance_date' => $booking['event_date'],
                        'morning_time_in' => $present ? '08:00:00' : null,
                        'lunch_time_out' => $present ? '12:00:00' : null,
                        'afternoon_time_in' => $present ? '13:00:00' : null,
                        'afternoon_time_out' => $present ? '16:00:00' : null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                );
            }
        }
    }

    /** @param array<int, string> $columns */
    private function hasColumns(string $table, array $columns): bool
    {
        if (! Schema::hasTable($table)) {
            return false;
        }

        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return false;
            }
        }

        return true;
    }
}
