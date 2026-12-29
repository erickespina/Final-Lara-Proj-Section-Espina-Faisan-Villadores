<div class="mb-3 flex flex-wrap items-center justify-between gap-2">
    <p class="text-sm text-green-700">
        @if ($events->total())
            Showing {{ $events->firstItem() }}–{{ $events->lastItem() }} of {{ number_format($events->total()) }} events
        @else
            No matching events
        @endif
    </p>
</div>

<div class="divide-y divide-green-100 overflow-hidden rounded-xl border border-green-100">
    @forelse ($events as $event)
        <article class="grid gap-3 p-4 md:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)_minmax(0,1fr)_auto] md:items-center md:gap-4">
            <div class="min-w-0">
                <a href="{{ route('events.show', $event) }}" class="break-words font-semibold text-green-950 hover:text-green-700 hover:underline">
                    {{ $event->event_name }}
                </a>
                <p class="mt-1 text-xs text-green-700">Created by {{ $event->creator->name }}</p>
            </div>
            <div class="text-sm text-green-900">
                <time datetime="{{ $event->event_date->format('Y-m-d') }}" class="font-medium">{{ $event->event_date->format('M j, Y') }}</time>
                <p class="mt-1 text-xs text-green-700">
                    {{ \Illuminate\Support\Carbon::parse($event->start_time)->format('g:i A') }} – {{ \Illuminate\Support\Carbon::parse($event->end_time)->format('g:i A') }}
                </p>
            </div>
            <div class="min-w-0 text-sm text-green-900">
                <p class="break-words font-medium">{{ $event->venue }}</p>
                <p class="mt-1 text-xs text-green-700">{{ number_format($event->max_participants) }} participants max.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 md:justify-end">
                @include('modules.events.partials.status', ['status' => $event->status])
                <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-green-800 hover:underline" aria-label="View {{ $event->event_name }}">View</a>
            </div>
        </article>
    @empty
        <div class="px-5 py-12 text-center">
            <h3 class="font-semibold text-green-950">No events found</h3>
            <p class="mt-1 text-sm text-green-700">Try clearing your filters or create a new event.</p>
            @if (auth()->user()->isOfficer())<a href="{{ route('events.create') }}" class="mt-4 inline-flex rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Create event</a>@endif
        </div>
    @endforelse
</div>

@if ($events->hasPages())
    <nav aria-label="Event pagination" class="mt-5">{{ $events->links() }}</nav>
@endif
