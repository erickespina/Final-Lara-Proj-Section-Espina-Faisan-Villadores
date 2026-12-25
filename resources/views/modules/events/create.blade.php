<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-white">{{ $isDuplicate ? 'Duplicate event' : 'Create event' }}</h1>
            <p class="text-sm text-green-100">Plan a school organization activity</p>
        </div>
    </x-slot>
    <div class="mx-auto max-w-4xl space-y-4">
        <a href="{{ route('events.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← All events</a>
        @include('modules.events.partials.flash')
        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-8">
            @if ($isDuplicate)
                <p class="mb-5 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-green-900">Details were copied into a new draft. Choose a new date before saving.</p>
            @endif
            <form method="POST" action="{{ route('events.store') }}">
                @csrf
                @include('modules.events.partials.form', ['submitLabel' => 'Create event'])
            </form>
        </section>
    </div>
</x-app-layout>
