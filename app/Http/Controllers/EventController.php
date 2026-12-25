<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(Event::STATUSES)],
        ]);

        $events = Event::query()
            ->with('creator:id,name')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('event_name', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->orderByDesc('event_date')
            ->orderBy('start_time')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('modules.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('modules.events.create', ['event' => new Event]);
    }

    public function store(Request $request): RedirectResponse
    {
        $event = Event::create($this->validatedData($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('events.show', $event)->with('success', 'Event created successfully.');
    }

    public function show(Event $event): View
    {
        return view('modules.events.show', ['event' => $event->load('creator:id,name')]);
    }

    public function edit(Request $request, Event $event): View
    {
        $this->authorizeEdit($request, $event);

        return view('modules.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->authorizeEdit($request, $event);
        $event->update($this->validatedData($request));

        return redirect()->route('events.show', $event)->with('success', 'Event updated successfully.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        // The project brief reserves deletion of records for admins.
        abort_unless($request->user()->role === 'admin', 403);

        if (Schema::hasTable('attendances')) {
            if (! class_exists(\App\Models\Attendance::class) || $event->attendances()->exists()) {
                return back()->with('error', 'This event cannot be deleted while attendance records may reference it.');
            }
        }

        try {
            $event->delete();
        } catch (QueryException $exception) {
            if (! str_starts_with((string) $exception->getCode(), '23')) {
                throw $exception;
            }

            return back()->with('error', 'This event is referenced by other records and cannot be deleted.');
        }

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    private function authorizeEdit(Request $request, Event $event): void
    {
        abort_unless($request->user()->role === 'admin' || $request->user()->id === $event->user_id, 403);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'event_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'venue' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:1000000'],
            'status' => ['required', Rule::in(Event::STATUSES)],
        ]);
    }
}
