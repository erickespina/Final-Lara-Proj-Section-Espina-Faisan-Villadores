<x-app-layout>
    <x-slot name="header">Attendance</x-slot>

    <div class="space-y-6">
        @include('modules.attendance.flash')

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-2xl font-semibold text-green-950">Attendance records</h2>
            @if (auth()->user()->isOfficer())<a href="{{ route('attendance.create', array_filter(['event_id' => request('event_id')])) }}" class="rounded-lg bg-yellow-400 px-4 py-2.5 text-sm font-semibold text-green-950 hover:bg-yellow-300">+ Record attendance</a>@endif
        </div>

        <section class="grid gap-3 sm:grid-cols-3">
            @foreach ($summary as $status => $count)
                <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-green-700">{{ $status }}</p>
                    <p class="mt-1 text-3xl font-semibold text-green-950">{{ number_format($count) }}</p>
                </div>
            @endforeach
        </section>

        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('attendance.index') }}" class="mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <input name="search" value="{{ request('search') }}" placeholder="Name or student ID" aria-label="Search member" class="rounded-lg border-green-200 text-sm">
                <select name="event_id" aria-label="Event" class="rounded-lg border-green-200 text-sm">
                    <option value="">All events</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" @selected(request('event_id') == $event->id)>{{ $event->event_name }} ({{ $event->event_date->format('M j, Y') }})</option>
                    @endforeach
                </select>
                <select name="status" aria-label="Status" class="rounded-lg border-green-200 text-sm">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Attendance::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" value="{{ request('date') }}" aria-label="Date" class="rounded-lg border-green-200 text-sm">
                <div class="flex gap-2 sm:col-span-2 lg:col-span-4">
                    <button class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Apply filters</button>
                    <a href="{{ route('attendance.index') }}" class="rounded-lg border border-green-200 px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Clear all</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-green-900 text-white">
                        <tr>
                            @foreach (['Member', 'Event', 'Date', 'Status', 'AM in', 'Lunch out', 'PM in', 'PM out', 'Actions'] as $heading)
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-green-100">
                        @forelse ($attendances as $attendance)
                            <tr>
                                <td class="px-3 py-3">
                                    <p class="font-semibold">{{ $attendance->member->last_name }}, {{ $attendance->member->first_name }}</p>
                                    <p class="text-xs text-green-700">{{ $attendance->member->student_id }}</p>
                                </td>
                                <td class="px-3 py-3">{{ $attendance->event->event_name }}</td>
                                <td class="whitespace-nowrap px-3 py-3">{{ $attendance->attendance_date->format('M j, Y') }}</td>
                                <td class="px-3 py-3">@include('modules.attendance.status', ['status' => $attendance->attendance_status])</td>
                                @foreach (array_keys(\App\Models\Attendance::TIME_FIELDS) as $field)
                                    <td class="whitespace-nowrap px-3 py-3">{{ $attendance->$field ? \Illuminate\Support\Carbon::parse($attendance->$field)->format('g:i A') : '—' }}</td>
                                @endforeach
                                <td class="px-3 py-3">
                                    <div class="flex gap-3 font-semibold">
                                        <a href="{{ route('attendance.show', $attendance) }}" class="text-green-800 hover:underline">View</a>
                                        @if (auth()->user()->isOfficer())
                                        <a href="{{ route('attendance.edit', $attendance) }}" class="text-green-800 hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('attendance.destroy', $attendance) }}" onsubmit="return confirm('Delete this attendance record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="font-semibold text-rose-700 hover:underline">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-3 py-10 text-center text-green-700">No attendance records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $attendances->links() }}</div>
        </section>
    </div>
</x-app-layout>
