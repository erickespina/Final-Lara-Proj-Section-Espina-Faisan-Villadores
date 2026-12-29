<x-app-layout>
    <x-slot name="header">Member details</x-slot>

    <div class="mx-auto max-w-4xl space-y-4">
        @include('modules.members.flash')
        <a href="{{ route('members.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← All members</a>

        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span @class([
                        'rounded-full px-3 py-1 text-xs font-semibold',
                        'bg-green-100 text-green-800' => $member->status === 'Active',
                        'bg-stone-100 text-stone-700' => $member->status !== 'Active',
                    ])>{{ $member->status }}</span>
                    <h2 class="mt-3 text-2xl font-semibold text-green-950">{{ $member->first_name }} {{ $member->last_name }}</h2>
                    <p class="mt-1 text-sm text-green-700">Student ID: {{ $member->student_id }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if (auth()->user()->isOfficer())
                    <a href="{{ route('members.edit', $member) }}" class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Edit member</a>
                        <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Delete this member record?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Delete member</button>
                        </form>
                    @endif
                </div>
            </div>

            <dl class="mt-7 grid gap-5 border-t border-green-100 pt-6 sm:grid-cols-2">
                @foreach ([
                    'Course' => $member->course ?: '—',
                    'Year level' => $member->year_level ?: '—',
                    'Contact number' => $member->contact_number ?: '—',
                    'Email' => $member->email ?: '—',
                    'Attendance records' => number_format($member->attendances_count),
                    'Added' => $member->created_at?->format('M j, Y') ?? '—',
                ] as $label => $value)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-green-700">{{ $label }}</dt>
                        <dd class="mt-1 font-medium text-green-950">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="text-lg font-semibold text-green-950">Recent attendance</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-green-900 text-white">
                        <tr>
                            <th class="px-3 py-3 font-semibold">Event</th>
                            <th class="px-3 py-3 font-semibold">Date</th>
                            <th class="px-3 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-green-100">
                        @forelse ($member->attendances as $attendance)
                            <tr>
                                <td class="px-3 py-3">{{ $attendance->event?->event_name ?? 'Event unavailable' }}</td>
                                <td class="whitespace-nowrap px-3 py-3">{{ $attendance->attendance_date->format('M j, Y') }}</td>
                                <td class="px-3 py-3">{{ $attendance->attendance_status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-7 text-center text-green-700">No attendance records for this member.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
