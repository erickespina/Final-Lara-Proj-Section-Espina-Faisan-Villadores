<x-app-layout>
    <x-slot name="header">Add member</x-slot>

    <div class="mx-auto max-w-3xl space-y-4">
        @include('modules.members.flash')
        <a href="{{ route('members.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← All members</a>

        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-8">
            <h2 class="text-xl font-semibold text-green-950">New member record</h2>
            <p class="mt-1 text-sm text-green-700">Fields marked with * are required.</p>

            <form method="POST" action="{{ route('members.store') }}" class="mt-6 space-y-6">
                @csrf
                @include('modules.members.partials.form')
                <div class="flex flex-wrap gap-3 border-t border-green-100 pt-5">
                    <button class="rounded-lg bg-green-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-800">Save member</button>
                    <a href="{{ route('members.index') }}" class="rounded-lg border border-green-200 px-4 py-2.5 text-sm font-semibold text-green-800 hover:bg-green-50">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
