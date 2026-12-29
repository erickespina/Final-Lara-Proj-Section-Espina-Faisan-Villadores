<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-semibold text-white">Event Management</h1><p class="text-sm font-normal text-green-100">Booking request approvals</p></div></x-slot>
    <div class="space-y-5">
        <nav class="flex flex-wrap items-center gap-2 rounded-xl border border-green-100 bg-white p-2 shadow-sm" aria-label="Event management">
            <a href="{{ route('bookings.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Bookings</a>
            <a href="{{ route('bookings.requests.index') }}" class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white">Booking requests</a>
            <a href="{{ route('bookings.resources.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Required resources</a>
        </nav>
        @if (session('success'))<div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('success') }}</div>@endif
        <section class="space-y-4">
            @forelse ($requests as $bookingRequest)
                <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div><h2 class="text-lg font-semibold text-green-950">{{ $bookingRequest->booking->event_name }}</h2><p class="mt-1 text-sm text-green-700">Requested by {{ $bookingRequest->booking->creator->name }} · {{ $bookingRequest->booking->event_date->format('M j, Y') }} · {{ $bookingRequest->booking->venue }}</p><p class="mt-2 text-sm text-green-800">{{ $bookingRequest->booking->description ?: 'No description provided.' }}</p></div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $bookingRequest->status === 'approved' ? 'bg-green-100 text-green-800' : ($bookingRequest->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-yellow-100 text-yellow-900') }}">{{ ucfirst($bookingRequest->status) }}</span>
                    </div>
                    @if ($bookingRequest->remarks)<p class="mt-3 rounded-lg bg-green-50 px-3 py-2 text-sm text-green-900"><strong>Admin remarks:</strong> {{ $bookingRequest->remarks }}</p>@endif
                    @if (auth()->user()->isAdmin() && $bookingRequest->status === 'pending')
                        <form method="POST" action="{{ route('bookings.requests.review', $bookingRequest) }}" class="mt-4 grid gap-3 border-t border-green-100 pt-4 sm:grid-cols-[1fr_auto_auto]">@csrf @method('PATCH')<div><label for="remarks-{{ $bookingRequest->id }}" class="sr-only">Review remarks</label><input id="remarks-{{ $bookingRequest->id }}" name="remarks" maxlength="2000" placeholder="Remarks (optional)" class="w-full rounded-lg border-green-200 text-sm">@error('remarks')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div><button name="status" value="approved" class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Approve</button><button name="status" value="rejected" class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600">Reject</button></form>
                    @elseif ($bookingRequest->reviewer)
                        <p class="mt-3 text-xs text-green-700">Reviewed by {{ $bookingRequest->reviewer->name }}{{ $bookingRequest->reviewed_at ? ' · '.$bookingRequest->reviewed_at->format('M j, Y g:i A') : '' }}</p>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-green-100 bg-white px-5 py-12 text-center text-sm text-green-700">No booking requests yet.</div>
            @endforelse
            @if ($requests->hasPages())<div>{{ $requests->links() }}</div>@endif
        </section>
    </div>
</x-app-layout>
