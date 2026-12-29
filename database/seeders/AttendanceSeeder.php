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
        $names = [
            ['Juan', 'Dela Cruz'], ['Maria', 'Santos'], ['Jose', 'Ramos'], ['Ana', 'Reyes'], ['Mark', 'Bautista'],
            ['Liza', 'Mendoza'], ['Paolo', 'Garcia'], ['Carla', 'Torres'], ['Miguel', 'Flores'], ['Jenny', 'Villanueva'],
        ];

        $members = [];

        foreach ($names as $i => [$first, $last]) {
            $members[] = Member::firstOrCreate(
                ['student_id' => sprintf('2026-%04d', $i + 1)],
                ['first_name' => $first, 'last_name' => $last, 'course' => 'BSIT', 'year_level' => '2nd Year', 'status' => 'Active'],
            );
        }

        $recorder = User::where('email', 'staff@org.test')->first();
        $events = Event::orderBy('event_date')->orderBy('id')->take(2)->get();

        // 10 members x 2 events = 20 attendance records.
        foreach ($events as $event) {
            foreach ($members as $i => $member) {
                $status = ['Present', 'Present', 'Present', 'Late', 'Absent'][$i % 5];
                $here = $status !== 'Absent';

                Attendance::updateOrCreate(
                    ['event_id' => $event->id, 'member_id' => $member->id],
                    [
                        'recorded_by' => $recorder?->id,
                        'role' => 'student',
                        'attendance_status' => $status,
                        'attendance_date' => $event->event_date,
                        'morning_time_in' => $here ? ($status === 'Late' ? '08:30' : '08:00') : null,
                        'lunch_time_out' => $here ? '12:00' : null,
                        'afternoon_time_in' => $here ? '13:00' : null,
                        'afternoon_time_out' => $here ? '17:00' : null,
                    ],
                );
            }
        }
    }
}