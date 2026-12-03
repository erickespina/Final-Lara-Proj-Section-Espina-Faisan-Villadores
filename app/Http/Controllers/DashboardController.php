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

        $hasAttendanceStatus = Schema::hasTable('attendances')
            && Schema::hasColumn('attendances', 'status');
        $attendanceRate = 0;

        if ($hasAttendanceStatus) {
            $totalAttendanceRecords = DB::table('attendances')->count();

            if ($totalAttendanceRecords > 0) {
                $presentAttendanceRecords = DB::table('attendances')
                    ->where('status', 'present')
                    ->count();

                $attendanceRate = (int) round(($presentAttendanceRecords / $totalAttendanceRecords) * 100);
            }
        }

        return view('dashboard', [
            'totalMembers' => $totalMembers,
            'totalEvents' => $totalEvents,
            'attendanceRate' => $attendanceRate,
            'chartLabels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'chartAttendance' => [18, 24, 20, 32, 28, 40],
            'hasAttendanceStatus' => $hasAttendanceStatus,
        ]);
    }
}
