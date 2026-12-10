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
        $admin = User::where('email', 'admin@org.test')->first();

        if (! $admin) {
            return;
        }

        $memberColumns = [
            'student_id', 'first_name', 'last_name', 'course', 'year_level',
            'contact_number', 'email', 'status', 'created_at', 'updated_at',
        ];

        if (! $this->hasColumns('members', $memberColumns)) {
            return;
        }

        $now = now();
        $students = [
            ['student_id' => 'DEMO-0001', 'first_name' => 'Avery', 'last_name' => 'Santos', 'course' => 'BSIT', 'year_level' => '1st Year', 'contact_number' => '09000000001', 'email' => 'avery.santos@org.test', 'status' => 'active'],
            ['student_id' => 'DEMO-0002', 'first_name' => 'Jordan', 'last_name' => 'Reyes', 'course' => 'BSIT', 'year_level' => '2nd Year', 'contact_number' => '09000000002', 'email' => 'jordan.reyes@org.test', 'status' => 'active'],
            ['student_id' => 'DEMO-0003', 'first_name' => 'Casey', 'last_name' => 'Cruz', 'course' => 'BSCS', 'year_level' => '1st Year', 'contact_number' => '09000000003', 'email' => 'casey.cruz@org.test', 'status' => 'active'],
            ['student_id' => 'DEMO-0004', 'first_name' => 'Taylor', 'last_name' => 'Garcia', 'course' => 'BSIT', 'year_level' => '3rd Year', 'contact_number' => '09000000004', 'email' => 'taylor.garcia@org.test', 'status' => 'active'],
        ];

        foreach ($students as $student) {
            DB::table('members')->updateOrInsert(
                ['student_id' => $student['student_id']],
                [...$student, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        $eventColumns = [
            'user_id', 'event_name', 'description', 'venue', 'event_date',
            'start_time', 'end_time', 'max_participants', 'status', 'created_at', 'updated_at',
        ];

        if (! $this->hasColumns('events', $eventColumns)) {
            return;
        }

        $events = [
            ['event_name' => 'Welcome Week Gathering', 'description' => 'A sample organization welcome event.', 'venue' => 'Main Hall', 'event_date' => $now->copy()->addDays(7)->toDateString(), 'start_time' => '09:00:00', 'end_time' => '12:00:00', 'max_participants' => 80, 'status' => 'upcoming'],
            ['event_name' => 'Campus Clean-Up Day', 'description' => 'A sample school community service event.', 'venue' => 'North Quad', 'event_date' => $now->copy()->addDays(14)->toDateString(), 'start_time' => '08:00:00', 'end_time' => '11:00:00', 'max_participants' => 50, 'status' => 'upcoming'],
            ['event_name' => 'Student Tech Forum', 'description' => 'A sample student technology forum.', 'venue' => 'Computer Lab 1', 'event_date' => $now->copy()->addDays(21)->toDateString(), 'start_time' => '13:00:00', 'end_time' => '16:00:00', 'max_participants' => 60, 'status' => 'upcoming'],
        ];

        foreach ($events as $event) {
            DB::table('events')->updateOrInsert(
                ['user_id' => $admin->id, 'event_name' => $event['event_name']],
                [...$event, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        $attendanceColumns = ['event_id', 'member_id', 'status', 'attendance_date', 'created_at', 'updated_at'];

        if (! $this->hasColumns('attendances', $attendanceColumns)) {
            return;
        }

        $memberIds = DB::table('members')
            ->whereIn('student_id', array_column($students, 'student_id'))
            ->pluck('id', 'student_id');
        $eventIds = DB::table('events')
            ->where('user_id', $admin->id)
            ->whereIn('event_name', array_column($events, 'event_name'))
            ->pluck('id', 'event_name');

        foreach ($events as $eventIndex => $event) {
            foreach ($students as $studentIndex => $student) {
                $eventId = $eventIds->get($event['event_name']);
                $memberId = $memberIds->get($student['student_id']);

                if (! $eventId || ! $memberId) {
                    continue;
                }

                DB::table('attendances')->updateOrInsert(
                    ['event_id' => $eventId, 'member_id' => $memberId],
                    [
                        'status' => ($eventIndex + $studentIndex) % 4 === 0 ? 'absent' : 'present',
                        'attendance_date' => $event['event_date'],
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
