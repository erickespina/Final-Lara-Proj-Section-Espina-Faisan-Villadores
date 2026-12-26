<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalMembers = Schema::hasTable('members')
            ? DB::table('members')->count()
            : 0;

        $totalEvents = Schema::hasTable('events')
            ? DB::table('events')->count()
            : 0;

        $totalBookings = Schema::hasTable('bookings')
            ? DB::table('bookings')->count()
            : 0;

        $hasAttendeeStatus = Schema::hasTable('attendees')
            && Schema::hasColumn('attendees', 'status');
        $attendanceRate = 0;

        if ($hasAttendeeStatus) {
            $totalAttendanceRecords = DB::table('attendees')->count();

            if ($totalAttendanceRecords > 0) {
                $presentAttendanceRecords = DB::table('attendees')
                    ->whereIn('status', ['present', 'Present'])
                    ->count();

                $attendanceRate = (int) round(($presentAttendanceRecords / $totalAttendanceRecords) * 100);
            }
        }

        $hasRequestStatus = Schema::hasTable('requests') && Schema::hasColumn('requests', 'status');
        $pendingRequests = $hasRequestStatus
            ? DB::table('requests')->whereIn('status', ['pending', 'Pending'])->count()
            : 0;

        return view('dashboard', [
            'totalMembers' => $totalMembers,
            'totalBookings' => $totalBookings,
            'totalEvents' => $totalEvents,
            'attendanceRate' => $attendanceRate,
            'pendingRequests' => $pendingRequests,
            'hasRequestStatus' => $hasRequestStatus,
            'chartLabels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'chartAttendance' => [18, 24, 20, 32, 28, 40],
            'hasAttendeeStatus' => $hasAttendeeStatus,
        ]);
    }
}
