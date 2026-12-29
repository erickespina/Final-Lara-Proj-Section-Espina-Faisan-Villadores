<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-semibold text-white">Event Management</h1><p class="text-sm font-normal text-green-100">Required resource requests</p></div></x-slot>
    <div class="space-y-5">
        <nav class="flex flex-wrap items-center gap-2 rounded-xl border border-green-100 bg-white p-2 shadow-sm" aria-label="Event management">
            <a href="{{ route('bookings.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Bookings</a>
            <a href="{{ route('bookings.requests.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Booking requests</a>
            <a href="{{ route('bookings.resources.index') }}" class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white">Required resources</a>
        </nav>
        @if (session('success'))<div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('success') }}</div>@endif
        <section class="overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
            <div class="border-b border-green-100 px-5 py-4"><h2 class="font-semibold text-green-950">Resource requests</h2><p class="mt-1 text-sm text-green-700">Officers submit resource needs for bookings. Admin reviews and records a decision.</p></div>
            @if ($resources->isEmpty())
                <div class="px-5 py-12 text-center text-sm text-green-700">No resource requests have been submitted yet.</div>
            @else
                <div class="divide-y divide-green-100">
                    @foreach ($resources as $resource)
                        <article class="grid gap-4 px-5 py-5 lg:grid-cols-[1fr_auto] lg:items-start">
                            <div><div class="flex flex-wrap items-center gap-2"><h3 class="font-semibold text-green-950">{{ $resource->resource_name }} <span class="font-normal text-green-700">× {{ $resource->quantity }}</span></h3><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $resource->status === 'approved' ? 'bg-green-100 text-green-800' : ($resource->status === 'rejected' ? 'bg-rose-100 text-rose-800' : ($resource->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : 'bg-yellow-100 text-yellow-900')) }}">{{ ucfirst($resource->status) }}</span></div>
                                <p class="mt-1 text-sm text-green-700"><a href="{{ route('bookings.index') }}" class="font-semibold hover:underline">{{ $resource->booking->event_name }}</a> · {{ $resource->booking->event_date->format('M j, Y') }} · {{ $resource->booking->venue }} · requested by {{ $resource->booking->creator->name }}</p>
                                @if ($resource->remarks)<p class="mt-2 text-sm text-green-900">{{ $resource->remarks }}</p>@endif
                                @if ($resource->review_remarks)<p class="mt-2 rounded-lg bg-green-50 px-3 py-2 text-sm text-green-900"><strong>Admin remarks:</strong> {{ $resource->review_remarks }}</p>@endif
                                @if ($resource->reviewer)<p class="mt-2 text-xs text-green-700">Reviewed by {{ $resource->reviewer->name }}{{ $resource->reviewed_at ? ' · '.$resource->reviewed_at->format('M j, Y g:i A') : '' }}</p>@endif
                            </div>
                            @if (auth()->user()->isAdmin() && $resource->status === 'pending')
                                <form method="POST" action="{{ route('bookings.resources.review', $resource) }}" class="grid gap-2 sm:grid-cols-[minmax(12rem,1fr)_auto_auto]">@csrf @method('PATCH')<div><label for="resource-remarks-{{ $resource->id }}" class="sr-only">Review remarks</label><input id="resource-remarks-{{ $resource->id }}" name="review_remarks" maxlength="2000" placeholder="Remarks (optional)" class="w-full rounded-lg border-green-200 text-sm">@error('review_remarks')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div><button name="status" value="approved" class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Approve</button><button name="status" value="rejected" class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600">Reject</button></form>
                            @elseif (auth()->user()->isOfficer() && $resource->status === 'pending')
                                <form method="POST" action="{{ route('bookings.resources.cancel', $resource) }}">@csrf @method('PATCH')<button class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-50">Cancel request</button></form>
                            @endif
                        </article>
                    @endforeach
                </div>
                <div class="border-t border-green-100 px-5 py-4">{{ $resources->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
