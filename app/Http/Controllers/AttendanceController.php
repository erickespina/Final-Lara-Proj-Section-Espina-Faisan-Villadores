<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('student_name', 'like', '%' . $request->search . '%')
                  ->orWhere('student_id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('attendance_status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('attendance_date', $request->date);
        }

        $attendances = $query->latest()->paginate(10);

        return view('attendance.index', compact('attendances'));
    }

    public function create()
    {
        return view('attendance.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|integer|min:1',
            'student_id' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'attendance_status' => 'required|in:Present,Absent,Late',
            'attendance_date' => 'required|date',
        ]);

        Attendance::create($validated);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance record added successfully!');
    }

    public function show(Attendance $attendance)
    {
        return view('attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        return view('attendance.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'event_id' => 'required|integer|min:1',
            'student_id' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'attendance_status' => 'required|in:Present,Absent,Late',
            'attendance_date' => 'required|date',
        ]);

        $attendance->update($validated);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance record updated successfully!');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance record deleted successfully!');
    }
}
