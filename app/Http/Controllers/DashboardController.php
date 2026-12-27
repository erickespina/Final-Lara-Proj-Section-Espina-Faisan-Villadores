<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalMembers = Schema::hasTable('members')
            ? DB::table('members')->count()
            : 0;

        $totalBookings = Schema::hasTable('bookings')
            ? DB::table('bookings')->count()
            : 0;

        $totalEvents = Schema::hasTable('events')
            ? DB::table('events')->count()
            : 0;

        $attendanceTable = Schema::hasTable('attendees')
            ? 'attendees'
            : (Schema::hasTable('attendances') ? 'attendances' : null);
        $attendanceStatusColumn = $attendanceTable !== null
            ? (Schema::hasColumn($attendanceTable, 'attendance_status')
                ? 'attendance_status'
                : (Schema::hasColumn($attendanceTable, 'status') ? 'status' : null))
            : null;
        $hasAttendeeStatus = $attendanceStatusColumn !== null;
        $hasAttendanceDate = $hasAttendeeStatus
            && Schema::hasColumn($attendanceTable, 'attendance_date');
        $attendanceRate = 0;

        if ($hasAttendeeStatus) {
            $totalAttendanceRecords = DB::table($attendanceTable)->count();

            if ($totalAttendanceRecords > 0) {
                $presentAttendanceRecords = DB::table($attendanceTable)
                    ->whereIn($attendanceStatusColumn, ['present', 'Present'])
                    ->count();

                $attendanceRate = (int) round(($presentAttendanceRecords / $totalAttendanceRecords) * 100);
            }
        }

        $hasRequestStatus = Schema::hasTable('requests') && Schema::hasColumn('requests', 'status');
        $pendingRequests = $hasRequestStatus
            ? DB::table('requests')->whereIn('status', ['pending', 'Pending'])->count()
            : 0;

        $chartMonths = collect(range(5, 0))
            ->map(fn (int $monthsAgo) => now()->startOfMonth()->subMonthsNoOverflow($monthsAgo));
        $chartAttendanceByMonth = $chartMonths
            ->mapWithKeys(fn (Carbon $month): array => [$month->format('Y-m') => 0])
            ->all();

        if ($hasAttendanceDate) {
            $presentAttendanceDates = DB::table($attendanceTable)
                ->whereIn($attendanceStatusColumn, ['present', 'Present'])
                ->whereBetween('attendance_date', [
                    $chartMonths->first()->toDateString(),
                    $chartMonths->last()->copy()->endOfMonth()->toDateString(),
                ])
                ->pluck('attendance_date');

            foreach ($presentAttendanceDates as $attendanceDate) {
                $monthKey = substr((string) $attendanceDate, 0, 7);

                if (array_key_exists($monthKey, $chartAttendanceByMonth)) {
                    $chartAttendanceByMonth[$monthKey]++;
                }
            }
        }

        return view('dashboard', [
            'totalMembers' => $totalMembers,
            'totalEvents' => $totalEvents,
            'totalBookings' => $totalBookings,
            'attendanceRate' => $attendanceRate,
            'pendingRequests' => $pendingRequests,
            'hasRequestStatus' => $hasRequestStatus,
            'chartLabels' => $chartMonths->map(fn (Carbon $month): string => $month->format('M y'))->all(),
            'chartAttendance' => array_values($chartAttendanceByMonth),
            'hasAttendanceDate' => $hasAttendanceDate,
            'hasAttendeeStatus' => $hasAttendeeStatus,
        ]);
    }
}
