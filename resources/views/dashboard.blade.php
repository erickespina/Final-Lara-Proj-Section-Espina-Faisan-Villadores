<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-white">Dashboard</h1>
            <p class="text-sm font-normal text-green-100">A quick look at your organization.</p>
        </div>
    </x-slot>

    <div class="space-y-7">
        <section class="rounded-2xl bg-gradient-to-r from-green-950 to-green-800 px-6 py-7 text-white shadow-sm sm:px-8">
            <p class="text-sm font-medium text-yellow-300">Welcome back, {{ Auth::user()->name }}</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Your organization at a glance</h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-green-50/90">Review bookings, approval requests, members, and attendance across your school organization.</p>
        </section>

        <section aria-label="Organization summary" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-green-700">Total Members</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-green-950">{{ number_format($totalMembers) }}</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl bg-green-100 text-green-800">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 19.25h4.25v-1.5a3.25 3.25 0 0 0-5.45-2.4M16 19.25H8m8 0v-1.5c0-.85-.21-1.65-.58-2.35M8 19.25H3.75v-1.5a3.25 3.25 0 0 1 5.45-2.4M8 19.25v-1.5c0-.85.21-1.65.58-2.35m0 0a4.5 4.5 0 0 1 6.84 0M15.5 7.25a3.25 3.25 0 1 1-6.5 0 3.25 3.25 0 0 1 6.5 0Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-green-700">{{ $totalMembers === 0 ? 'Member totals appear when the Members module is connected.' : 'Registered organization members.' }}</p>
            </article>

            <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-green-700">Total Events</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-green-950">{{ number_format($totalEvents) }}</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl bg-yellow-100 text-yellow-800">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15m-13.5-4.5h12A1.5 1.5 0 0 1 19.5 6v13.5H4.5V6A1.5 1.5 0 0 1 6 4.5Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-green-700">{{ $totalEvents === 0 ? 'Event totals appear when the Events module is connected.' : 'Events in the organization calendar.' }}</p>
            </article>

            <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-green-700">Total Bookings</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-green-950">{{ number_format($totalBookings) }}</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl bg-yellow-100 text-yellow-800">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15m-13.5-4.5h12A1.5 1.5 0 0 1 19.5 6v13.5H4.5V6A1.5 1.5 0 0 1 6 4.5Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-green-700">{{ $totalBookings === 0 ? 'Booking totals appear when the Booking module is connected.' : 'Bookings submitted by organization officers.' }}</p>
            </article>

            <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-green-700">Attendance Rate</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-green-950">{{ $attendanceRate }}%</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl bg-green-100 text-green-800">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 4.5 4.5 10.5-10.5" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-green-700">{{ $hasAttendeeStatus ? 'Based on attendees marked present.' : 'Placeholder until the Attendees module is connected.' }}</p>
            </article>

            <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-green-700">Pending Requests</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-green-950">{{ number_format($pendingRequests) }}</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl bg-yellow-100 text-yellow-800">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2.5 1.5M20.25 12A8.25 8.25 0 1 1 3.75 12a8.25 8.25 0 0 1 16.5 0Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-green-700">{{ $hasRequestStatus ? 'Bookings awaiting an admin decision.' : 'Approval totals appear when the Requests module is connected.' }}</p>
            </article>
        </section>

        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-7" aria-labelledby="attendance-chart-title">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="attendance-chart-title" class="text-base font-semibold text-green-950">Booking Attendance Overview</h2>
                    <p class="mt-1 text-sm text-green-700">
                        {{ $hasAttendanceDate ? 'Monthly attendees marked present over the last six months.' : 'Attendance data will appear after the attendance table is connected.' }}
                    </p>
                </div>
                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-900">Last 6 months</span>
            </div>
            <div class="mt-6 h-64 sm:h-80">
                <canvas
                    id="event-attendance-chart"
                    data-labels="{{ json_encode($chartLabels) }}"
                    data-values="{{ json_encode($chartAttendance) }}"
                    role="img"
                    aria-label="Bar chart of attendees marked present by month"
                ></canvas>
            </div>
        </section>
    </div>
</x-app-layout>
