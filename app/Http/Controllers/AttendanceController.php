<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'event_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(Attendance::STATUSES)],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        // Event and date filters apply to both the table and the summary cards.
        $base = Attendance::query()
            ->when($filters['event_id'] ?? null, fn ($query, $id) => $query->where('event_id', $id))
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('attendance_date', $date));

        $summary = [];

        foreach (Attendance::STATUSES as $status) {
            $summary[$status] = (clone $base)->where('attendance_status', $status)->count();
        }

        $attendances = $base
            ->with(['event', 'member'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('attendance_status', $status))
            ->when(trim($filters['search'] ?? ''), function ($query, $search) {
                // Every word must match, so "Avery Santos" works.
                foreach (preg_split('/\s+/', $search) as $word) {
                    $query->whereHas('member', function ($member) use ($word) {
                        $member->where(function ($member) use ($word) {
                            $member->whereLike('first_name', "%{$word}%")
                                ->orWhereLike('last_name', "%{$word}%")
                                ->orWhereLike('student_id', "%{$word}%");
                        });
                    });
                }
            })
            ->orderByDesc('attendance_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $events = Event::orderByDesc('event_date')->get(['id', 'event_name', 'event_date']);

        return view('modules.attendance.index', compact('attendances', 'events', 'summary'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isOfficer(), 403);

        $attendance = new Attendance([
            'event_id' => $request->integer('event_id') ?: null,
            'role' => 'student',
        ]);

        return view('modules.attendance.create', $this->formData($attendance));
    }

    public function store(AttendanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['attendance_date'] = Event::findOrFail($data['event_id'])->event_date;
        $data['recorded_by'] = $request->user()->id;

        Attendance::create($data);

        // Return to the form with the same event selected, for fast check-ins.
        if ($request->boolean('add_another')) {
            return redirect()
                ->route('attendance.create', ['event_id' => $data['event_id']])
                ->with('success', 'Attendance recorded. You can add the next member.');
        }

        return redirect()->route('attendance.index')->with('success', 'Attendance record added successfully.');
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load(['event', 'member', 'recorder']);

        return view('modules.attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance): View
    {
        abort_unless(request()->user()->isOfficer(), 403);

        return view('modules.attendance.edit', $this->formData($attendance));
    }

    public function update(AttendanceRequest $request, Attendance $attendance): RedirectResponse
    {
        $data = $request->validated();
        $data['attendance_date'] = Event::findOrFail($data['event_id'])->event_date;

        $attendance->update($data);

        return redirect()->route('attendance.show', $attendance)->with('success', 'Attendance record updated successfully.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        Gate::authorize('delete-records');

        $attendance->delete();

        return redirect()->route('attendance.index')->with('success', 'Attendance record deleted successfully.');
    }

    private function formData(Attendance $attendance): array
    {
        return [
            'attendance' => $attendance,
            'events' => Event::query()
                ->where(fn ($query) => $query->where('status', '!=', 'cancelled')
                    ->orWhere('id', $attendance->event_id))
                ->orderByDesc('event_date')
                ->get(['id', 'event_name', 'event_date']),
            'members' => Member::query()
                ->where(fn ($query) => $query->where('status', 'Active')
                    ->orWhere('id', $attendance->member_id))
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get(),
        ];
    }
}
