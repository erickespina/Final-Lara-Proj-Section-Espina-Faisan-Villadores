<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-semibold text-white">Required resources</h1><p class="text-sm text-green-100">{{ $booking->event_name }} · {{ $booking->event_date->format('M j, Y') }}</p></div></x-slot>
    <div class="mx-auto max-w-5xl space-y-5">
        <a href="{{ route('bookings.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← Back to bookings</a>
        @if (session('success'))<div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('success') }}</div>@endif
        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-semibold text-green-950">Add a resource request</h2>
            <p class="mt-1 text-sm text-green-700">Submit each resource separately so Admin can approve or reject them individually.</p>
            <form method="POST" action="{{ route('bookings.resources.store', $booking) }}" class="mt-5 grid gap-4 sm:grid-cols-[1fr_10rem_1.5fr_auto] sm:items-end">@csrf
                <div><label for="resource_name" class="text-sm font-semibold text-green-900">Resource *</label><input id="resource_name" name="resource_name" value="{{ old('resource_name') }}" required maxlength="255" placeholder="Microphone" class="mt-1 w-full rounded-lg border-green-200 text-sm">@error('resource_name')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                <div><label for="quantity" class="text-sm font-semibold text-green-900">Quantity *</label><input id="quantity" name="quantity" type="number" min="1" max="100000" value="{{ old('quantity', 1) }}" required class="mt-1 w-full rounded-lg border-green-200 text-sm">@error('quantity')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                <div><label for="remarks" class="text-sm font-semibold text-green-900">Details / remarks</label><input id="remarks" name="remarks" value="{{ old('remarks') }}" maxlength="2000" placeholder="Purpose or specifications" class="mt-1 w-full rounded-lg border-green-200 text-sm">@error('remarks')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                <button class="rounded-lg bg-green-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-800">Submit request</button>
            </form>
        </section>
        <section class="space-y-3">
            <h2 class="px-1 text-lg font-semibold text-green-950">Submitted resource requests</h2>
            @forelse ($booking->requiredResources as $resource)
                <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2"><h3 class="font-semibold text-green-950">{{ $resource->resource_name }} <span class="font-normal text-green-700">× {{ $resource->quantity }}</span></h3><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $resource->status === 'approved' ? 'bg-green-100 text-green-800' : ($resource->status === 'rejected' ? 'bg-rose-100 text-rose-800' : ($resource->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : 'bg-yellow-100 text-yellow-900')) }}">{{ ucfirst($resource->status) }}</span></div>
                    @if ($resource->review_remarks)<p class="mb-3 rounded-lg bg-green-50 px-3 py-2 text-sm text-green-900"><strong>Admin remarks:</strong> {{ $resource->review_remarks }}</p>@endif
                    @if ($resource->status !== 'cancelled')
                        <form method="POST" action="{{ route('bookings.resources.update', [$booking, $resource]) }}" class="grid gap-3 border-t border-green-100 pt-4 sm:grid-cols-[1fr_8rem_1.5fr_auto] sm:items-end">@csrf @method('PUT')
                            <div><label for="resource_name_{{ $resource->id }}" class="text-xs font-semibold text-green-800">Resource</label><input id="resource_name_{{ $resource->id }}" name="resource_name" value="{{ old('resource_name', $resource->resource_name) }}" required maxlength="255" class="mt-1 w-full rounded-lg border-green-200 text-sm"></div>
                            <div><label for="quantity_{{ $resource->id }}" class="text-xs font-semibold text-green-800">Quantity</label><input id="quantity_{{ $resource->id }}" name="quantity" type="number" min="1" max="100000" value="{{ old('quantity', $resource->quantity) }}" required class="mt-1 w-full rounded-lg border-green-200 text-sm"></div>
                            <div><label for="remarks_{{ $resource->id }}" class="text-xs font-semibold text-green-800">Details / remarks</label><input id="remarks_{{ $resource->id }}" name="remarks" value="{{ old('remarks', $resource->remarks) }}" maxlength="2000" class="mt-1 w-full rounded-lg border-green-200 text-sm"></div>
                            <button class="rounded-lg border border-green-300 px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">Save and resubmit</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-green-100 bg-white px-5 py-10 text-center text-sm text-green-700">No resources have been requested for this booking.</div>
            @endforelse
        </section>
    </div>
</x-app-layout>
