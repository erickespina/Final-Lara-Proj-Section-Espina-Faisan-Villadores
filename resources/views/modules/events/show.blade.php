<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-white">Event details</h1>
            <p class="text-sm text-green-100">Schedule and event information</p>
        </div>
    </x-slot>
    <div class="mx-auto max-w-4xl space-y-4">
        <a href="{{ route('events.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← All events</a>
        @include('modules.events.partials.flash')
        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-5">
                <div class="min-w-0">
                    @include('modules.events.partials.status', ['status' => $event->status])
                    <h2 class="mt-3 break-words text-2xl font-semibold tracking-tight text-green-950 sm:text-3xl">{{ $event->event_name }}</h2>
                    <p class="mt-1 text-sm text-green-700">Created by {{ $event->creator->name }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('events.duplicate', $event) }}" class="rounded-lg border border-green-200 px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Duplicate</a>
                    @if (Auth::user()->role === 'admin' || Auth::id() === $event->user_id)
                        <a href="{{ route('events.edit', $event) }}" class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Edit event</a>
                    @endif
                </div>
            </div>
            <dl class="mt-7 grid gap-5 border-t border-green-100 pt-6 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">Date</dt>
                    <dd class="mt-1 font-medium text-green-950">{{ $event->event_date->format('l, F j, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">Time</dt>
                    <dd class="mt-1 font-medium text-green-950">{{ \Illuminate\Support\Carbon::parse($event->start_time)->format('g:i A') }} – {{ \Illuminate\Support\Carbon::parse($event->end_time)->format('g:i A') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">Venue</dt>
                    <dd class="mt-1 font-medium text-green-950">{{ $event->venue }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">Capacity</dt>
                    <dd class="mt-1 font-medium text-green-950">{{ number_format($event->max_participants) }} participants</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">Description</dt>
                    <dd class="mt-1 whitespace-pre-line text-green-900">{{ $event->description ?: 'No description provided.' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">Event reference</dt>
                    <dd class="mt-1 font-mono text-green-900">#{{ $event->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">Last updated</dt>
                    <dd class="mt-1 text-green-900">{{ $event->updated_at->format('M j, Y · g:i A') }}</dd>
                </div>
            </dl>
            @if (Auth::user()->role === 'admin')
                <details class="mt-7 border-t border-green-100 pt-5">
                    <summary class="cursor-pointer text-sm font-semibold text-rose-700">Delete event</summary>
                    <p class="mt-3 text-sm text-green-800">Deletion is permanent. Events with attendance records cannot be deleted.</p>
                    <form method="POST" action="{{ route('events.destroy', $event) }}" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800">Confirm deletion</button>
                    </form>
                </details>
            @endif
        </section>
    </div>
</x-app-layout>
