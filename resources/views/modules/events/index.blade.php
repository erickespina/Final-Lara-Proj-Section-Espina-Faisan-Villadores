<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-white">Events</h1>
            <p class="text-sm text-green-100">School organization calendar</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @include('modules.events.partials.flash')

        <section class="relative overflow-hidden rounded-2xl bg-green-950 px-6 py-7 text-white shadow-sm sm:px-8">
            <div aria-hidden="true" class="pointer-events-none absolute -right-12 -top-20 size-64 rounded-full border-[32px] border-green-800/50"></div>
            <div class="relative flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-yellow-300">Events workspace</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Plan your next activity</h2>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-green-100">Manage schedules, venues, and event details in one place.</p>
                </div>
                @if (auth()->user()->isOfficer())<a href="{{ route('events.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-yellow-400 px-4 py-2.5 text-sm font-semibold text-green-950 hover:bg-yellow-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-300">
                    <span aria-hidden="true" class="text-lg leading-none">+</span> Create event
                </a>@endif
            </div>
        </section>

        <section aria-label="Event overview" class="grid gap-3 sm:grid-cols-3">
            @foreach ([
                ['label' => 'All events', 'count' => $summary['total'], 'status' => null, 'caption' => 'Across all statuses'],
                ['label' => 'Upcoming', 'count' => $summary['upcoming'], 'status' => 'upcoming', 'caption' => 'Planned activities'],
                ['label' => 'Ongoing', 'count' => $summary['ongoing'], 'status' => 'ongoing', 'caption' => 'Currently marked ongoing'],
            ] as $card)
                <a href="{{ route('events.index', array_filter(['status' => $card['status']])) }}" class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm transition hover:border-green-400 hover:shadow-md focus-visible:outline-2 focus-visible:outline-green-700">
                    <p class="text-sm font-medium text-green-700">{{ $card['label'] }}</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-green-950">{{ number_format($card['count']) }}</p>
                    <p class="mt-1 text-xs text-green-700">{{ $card['caption'] }}</p>
                </a>
            @endforeach
        </section>

        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="event-list-title">
            <div class="mb-5">
                <h2 id="event-list-title" class="text-xl font-semibold text-green-950">Event directory</h2>
                <p class="mt-1 text-sm text-green-700">Search and filter the full event list.</p>
            </div>

            <form method="GET" action="{{ route('events.index') }}" data-event-filters class="mb-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-6">
                <div class="sm:col-span-2">
                    <label for="search" class="mb-1 block text-xs font-semibold text-green-800">Search</label>
                    <input id="search" name="search" maxlength="255" value="{{ request('search') }}" placeholder="Event name or venue" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
                </div>
                <div>
                    <label for="status" class="mb-1 block text-xs font-semibold text-green-800">Status</label>
                    <select id="status" name="status" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
                        <option value="">All statuses</option>
                        @foreach (\App\Models\Event::STATUSES as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="from" class="mb-1 block text-xs font-semibold text-green-800">From</label>
                    <input id="from" name="from" type="date" value="{{ request('from') }}" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
                </div>
                <div>
                    <label for="to" class="mb-1 block text-xs font-semibold text-green-800">To</label>
                    <input id="to" name="to" type="date" value="{{ request('to') }}" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
                </div>
                <div>
                    <label for="sort" class="mb-1 block text-xs font-semibold text-green-800">Sort by</label>
                    <select id="sort" name="sort" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
                        @foreach (['date_desc' => 'Latest date', 'date_asc' => 'Earliest date', 'name' => 'Event name'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('sort', 'date_desc') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-wrap gap-2 sm:col-span-2 xl:col-span-6">
                    <button class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Apply filters</button>
                    <a href="{{ route('events.index') }}" class="rounded-lg border border-green-200 px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Clear all</a>
                </div>
            </form>

            <p class="sr-only" role="status" aria-live="polite" data-event-status></p>
            <p role="alert" data-event-error class="mb-3 hidden rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-800">
                Live updates are unavailable. Select Apply filters to reload the page.
            </p>
            <div data-event-results aria-busy="false">
                @include('modules.events.partials.results')
            </div>
        </section>
    </div>
</x-app-layout>
