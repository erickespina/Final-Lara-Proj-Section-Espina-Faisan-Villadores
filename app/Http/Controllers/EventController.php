<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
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
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('from') ? ['after_or_equal:from'] : [])],
            'sort' => ['nullable', Rule::in(['date_desc', 'date_asc', 'name'])],
        ]);

        $query = Event::query()->with('creator:id,name');

        if (($filters['search'] ?? '') !== '') {
            $search = trim($filters['search']);
            $query->where(function ($query) use ($search) {
                $query->where('event_name', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        $query->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $date) => $query->whereDate('event_date', '>=', $date))
            ->when($filters['to'] ?? null, fn ($query, $date) => $query->whereDate('event_date', '<=', $date));

        match ($filters['sort'] ?? 'date_desc') {
            'date_asc' => $query->orderBy('event_date')->orderBy('start_time'),
            'name' => $query->orderBy('event_name'),
            default => $query->orderByDesc('event_date')->orderBy('start_time'),
        };

        $events = $query->orderBy('id')->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('modules.events.partials.results', compact('events'));
        }

        $summary = [
            'total' => Event::count(),
            'upcoming' => Event::where('status', 'upcoming')->count(),
            'ongoing' => Event::where('status', 'ongoing')->count(),
        ];

        return view('modules.events.index', compact('events', 'summary'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isOfficer(), 403);

        return view('modules.events.create', ['event' => new Event, 'isDuplicate' => false]);
    }

    public function duplicate(Request $request, Event $event): View
    {
        abort_unless($request->user()->isOfficer(), 403);

        // Start a new draft without copying ownership, date, or the original status.
        $draft = $event->replicate(['user_id', 'event_date', 'status']);
        $draft->status = 'upcoming';

        return view('modules.events.create', ['event' => $draft, 'isDuplicate' => true]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated() + ['user_id' => $request->user()->id]);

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

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $this->authorizeEdit($request, $event);
        $event->update($request->validated());

        return redirect()->route('events.show', $event)->with('success', 'Event updated successfully.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        abort_unless($request->user()->isOfficer(), 403);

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
        abort_unless($request->user()->isOfficer(), 403);
    }
}
