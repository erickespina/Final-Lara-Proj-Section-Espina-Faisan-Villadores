<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $creator = User::where('email', 'admin@org.test')->first();

        if (! $creator) {
            return;
        }

        $events = [
            ['Leadership Orientation', 'Introduction to the organization and its officers.', 'Main Auditorium'],
            ['Campus Clean-up Drive', 'A volunteer clean-up activity around campus.', 'North Campus'],
            ['Student Skills Workshop', 'Peer-led workshops on study and presentation skills.', 'Room 204'],
            ['Foundation Day Program', 'Organization participation in the annual foundation program.', 'School Grounds'],
            ['Community Outreach', 'A service visit planned by the student organization.', 'Community Center'],
            ['Sports Fest', 'Friendly games and activities for organization members.', 'Gymnasium'],
            ['General Assembly', 'Quarterly updates and member announcements.', 'AVR'],
            ['Culture Week Exhibit', 'Student organization exhibit for culture week.', 'Activity Hall'],
            ['Year-end Recognition', 'Recognition program for active organization members.', 'Main Auditorium'],
            ['Planning Session', 'Planning session for next term activities.', 'Conference Room'],
        ];

        foreach ($events as $index => [$name, $description, $venue]) {
            Event::firstOrCreate(
                ['user_id' => $creator->id, 'event_name' => $name],
                [
                    'description' => $description,
                    'venue' => $venue,
                    'event_date' => now()->addDays($index + 1)->toDateString(),
                    'start_time' => '09:00',
                    'end_time' => '11:00',
                    'max_participants' => 40 + ($index * 5),
                    'status' => 'upcoming',
                ],
            );
        }
    }
}
