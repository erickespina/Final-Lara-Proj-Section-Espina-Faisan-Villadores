<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $officer = User::where('email', 'staff@org.test')->first();
        if (! $officer) {
            return;
        }

        $legacyEvent = Event::query()
            ->where('user_id', $officer->id)
            ->where('event_name', 'Demo Attendance Session')
            ->first();

        $samples = [
            ['id' => 'DEMO-0001', 'first' => 'Avery', 'last' => 'Santos', 'course' => 'BSIT', 'year' => '1st Year', 'email' => 'avery.santos@org.test', 'phone' => '09170000001', 'status' => 'Present', 'time' => '08:00', 'event' => 'Campus Welcome Mixer', 'venue' => 'Main Hall', 'days_ago' => 3],
            ['id' => 'DEMO-0002', 'first' => 'Jordan', 'last' => 'Reyes', 'course' => 'BSIT', 'year' => '2nd Year', 'email' => 'jordan.reyes@org.test', 'phone' => '09170000002', 'status' => 'Present', 'time' => '08:10', 'event' => 'Intro to Web Development', 'venue' => 'Computer Lab 2', 'days_ago' => 6],
            ['id' => 'DEMO-0003', 'first' => 'Casey', 'last' => 'Cruz', 'course' => 'BSCS', 'year' => '1st Year', 'email' => 'casey.cruz@org.test', 'phone' => '09170000003', 'status' => 'Late', 'time' => '08:35', 'event' => 'Community Clean-Up Drive', 'venue' => 'North Quad', 'days_ago' => 9],
            ['id' => 'DEMO-0004', 'first' => 'Taylor', 'last' => 'Garcia', 'course' => 'BSIT', 'year' => '3rd Year', 'email' => 'taylor.garcia@org.test', 'phone' => '09170000004', 'status' => 'Absent', 'time' => null, 'event' => 'Culture and Arts Showcase', 'venue' => 'Activity Hall', 'days_ago' => 12],
            ['id' => 'DEMO-0005', 'first' => 'Morgan', 'last' => 'Dela Cruz', 'course' => 'BSCS', 'year' => '2nd Year', 'email' => 'morgan.delacruz@org.test', 'phone' => '09170000005', 'status' => 'Present', 'time' => '08:05', 'event' => 'Student Leadership Workshop', 'venue' => 'Conference Room', 'days_ago' => 15],
        ];

        foreach ($samples as $sample) {
            $event = Event::updateOrCreate(
                ['user_id' => $officer->id, 'event_name' => $sample['event']],
                [
                    'description' => 'Past sample event for attendance demonstration.',
                    'venue' => $sample['venue'],
                    'event_date' => now()->subDays($sample['days_ago'])->toDateString(),
                    'start_time' => '09:00',
                    'end_time' => '12:00',
                    'max_participants' => 40,
                    'status' => 'completed',
                ],
            );

            $member = Member::updateOrCreate(
                ['student_id' => $sample['id']],
                [
                    'first_name' => $sample['first'],
                    'last_name' => $sample['last'],
                    'course' => $sample['course'],
                    'year_level' => $sample['year'],
                    'contact_number' => $sample['phone'],
                    'email' => $sample['email'],
                    'status' => 'Active',
                ],
            );

            $present = $sample['status'] !== 'Absent';
            $attendanceData = [
                'event_id' => $event->id,
                'recorded_by' => $officer->id,
                'role' => 'student',
                'attendance_status' => $sample['status'],
                'attendance_date' => $event->event_date,
                'morning_time_in' => $present ? $sample['time'] : null,
                'lunch_time_out' => $present ? '12:00' : null,
                'afternoon_time_in' => $present ? '13:00' : null,
                'afternoon_time_out' => $present ? '16:00' : null,
            ];
            $legacyAttendance = $legacyEvent?->attendances()->where('member_id', $member->id)->first();

            if ($legacyAttendance) {
                $legacyAttendance->update($attendanceData);
            } else {
                Attendance::updateOrCreate(
                    ['event_id' => $event->id, 'member_id' => $member->id],
                    $attendanceData,
                );
            }
        }

        if ($legacyEvent && ! $legacyEvent->attendances()->exists()) {
            $legacyEvent->delete();
        }
    }
}
