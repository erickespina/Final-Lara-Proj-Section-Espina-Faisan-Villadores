<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-semibold text-green-900">Create event</h1><p class="text-sm text-green-700">Add an event for your organization.</p></div></x-slot>
    <section class="mx-auto max-w-3xl rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-8">@include('modules.events.partials.flash')<form method="POST" action="{{ route('events.store') }}" class="mt-5">@csrf @include('modules.events.partials.form', ['submitLabel' => 'Create event'])</form></section>
</x-app-layout>
