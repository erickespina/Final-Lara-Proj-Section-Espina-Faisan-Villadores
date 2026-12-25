<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-white">Edit event</h1>
            <p class="text-sm text-green-100">Update the event schedule and details</p>
        </div>
    </x-slot>
    <div class="mx-auto max-w-4xl space-y-4">
        <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-green-800 hover:underline">← Event details</a>
        @include('modules.events.partials.flash')
        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('events.update', $event) }}">
                @csrf
                @method('PUT')
                @include('modules.events.partials.form', ['submitLabel' => 'Save changes'])
            </form>
        </section>
    </div>
</x-app-layout>
