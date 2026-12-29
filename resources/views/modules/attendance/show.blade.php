<x-app-layout>
    <x-slot name="header">Attendance details</x-slot>

    <div class="mx-auto max-w-3xl space-y-4">
        <a href="{{ route('attendance.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← All attendance</a>
        @include('modules.attendance.flash')

        <section class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
            @include('modules.attendance.status', ['status' => $attendance->attendance_status])
            <h2 class="mt-3 text-2xl font-semibold text-green-950">{{ $attendance->member->first_name }} {{ $attendance->member->last_name }}</h2>

            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    'Student ID' => $attendance->member->student_id,
                    'Role' => ucfirst($attendance->role),
                    'Event' => $attendance->event->event_name,
                    'Date' => $attendance->attendance_date->format('F j, Y'),
                    'Recorded by' => $attendance->recorder?->name ?? '—',
                ] as $label => $value)
                    <div>
                        <dt class="text-xs font-semibold uppercase text-green-700">{{ $label }}</dt>
                        <dd class="mt-1 font-medium">{{ $value }}</dd>
                    </div>
                @endforeach
                @foreach (\App\Models\Attendance::TIME_FIELDS as $field => $label)
                    <div>
                        <dt class="text-xs font-semibold uppercase text-green-700">{{ $label }}</dt>
                        <dd class="mt-1 font-medium">{{ $attendance->$field ? \Illuminate\Support\Carbon::parse($attendance->$field)->format('g:i A') : '—' }}</dd>
                    </div>
                @endforeach
            </dl>

            @if (auth()->user()->isOfficer())<a href="{{ route('attendance.edit', $attendance) }}" class="mt-6 inline-flex rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Edit record</a>@endif
        </section>
    </div>
</x-app-layout>
