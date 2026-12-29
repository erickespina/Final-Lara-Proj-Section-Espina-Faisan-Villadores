<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-semibold text-white">Submit a booking</h1><p class="text-sm text-green-100">The booking request will be sent to Admin for approval.</p></div></x-slot>
    <div class="mx-auto max-w-4xl space-y-4">
        <a href="{{ route('bookings.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← All bookings</a>
        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('bookings.store') }}">@csrf @include('modules.bookings.form', ['submitLabel' => 'Submit booking'])</form>
        </section>
    </div>
</x-app-layout>
