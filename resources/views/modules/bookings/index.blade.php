<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-white">Event Management</h1>
            <p class="text-sm font-normal text-green-100">Bookings and booking request approvals</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <nav class="flex flex-wrap items-center gap-2 rounded-xl border border-green-100 bg-white p-2 shadow-sm" aria-label="Event management">
            <a href="{{ route('bookings.index') }}" class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white">Bookings</a>
            <a href="{{ route('bookings.requests.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Booking requests</a>
            <a href="{{ route('bookings.resources.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Required resources</a>
            @if (auth()->user()->isOfficer())
                <a href="{{ route('bookings.create') }}" class="ms-auto rounded-lg bg-yellow-400 px-4 py-2 text-sm font-semibold text-green-950 hover:bg-yellow-300">+ New booking</a>
            @endif
        </nav>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('success') }}</div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
            <div class="border-b border-green-100 px-5 py-4">
                <h2 class="font-semibold text-green-950">Bookings</h2>
                <p class="mt-1 text-sm text-green-700">Officers can submit and update bookings. New bookings are sent to Admin for review.</p>
            </div>
            @if ($bookings->isEmpty())
                <div class="px-5 py-12 text-center text-sm text-green-700">No bookings have been submitted yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-green-100 text-left text-sm">
                        <thead class="bg-green-50 text-xs uppercase tracking-wide text-green-800"><tr>
                            <th class="px-5 py-3">Event</th><th class="px-5 py-3">Date &amp; time</th><th class="px-5 py-3">Venue</th><th class="px-5 py-3">Submitted by</th><th class="px-5 py-3">Request status</th><th class="px-5 py-3">Action</th>
                        </tr></thead>
                        <tbody class="divide-y divide-green-50">
                            @foreach ($bookings as $booking)
                                @php($latestRequest = $booking->requests->first())
                                <tr class="align-top">
                                    <td class="px-5 py-4"><p class="font-semibold text-green-950">{{ $booking->event_name }}</p><p class="mt-1 text-xs text-green-700">Capacity: {{ $booking->max_participants }}</p></td>
                                    <td class="whitespace-nowrap px-5 py-4 text-green-900">{{ $booking->event_date->format('M j, Y') }}<br><span class="text-xs text-green-700">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</span></td>
                                    <td class="px-5 py-4 text-green-900">{{ $booking->venue }}</td>
                                    <td class="px-5 py-4 text-green-900">{{ $booking->creator->name }}</td>
                                    <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $latestRequest?->status === 'approved' ? 'bg-green-100 text-green-800' : ($latestRequest?->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-yellow-100 text-yellow-900') }}">{{ ucfirst($latestRequest?->status ?? 'no request') }}</span></td>
                                    <td class="px-5 py-4"><div class="flex flex-wrap gap-x-3 gap-y-1">@if (auth()->user()->isOfficer())<a href="{{ route('bookings.edit', $booking) }}" class="font-semibold text-green-800 hover:underline">Edit</a><a href="{{ route('bookings.resources.manage', $booking) }}" class="font-semibold text-green-800 hover:underline">Resources</a>@else<a href="{{ route('bookings.requests.index') }}" class="font-semibold text-green-800 hover:underline">Review</a>@endif</div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-green-100 px-5 py-4">{{ $bookings->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
