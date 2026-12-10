<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-green-950">Members</h1>
            <p class="text-sm font-normal text-green-700">Organization directory</p>
        </div>
    </x-slot>

    <section class="rounded-2xl border border-green-100 bg-white px-6 py-14 text-center shadow-sm sm:px-10">
        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-green-100 text-green-800">
            <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 19.25h4.25v-1.5a3.25 3.25 0 0 0-5.45-2.4M16 19.25H8m8 0v-1.5c0-.85-.21-1.65-.58-2.35M8 19.25H3.75v-1.5a3.25 3.25 0 0 1 5.45-2.4M8 19.25v-1.5c0-.85.21-1.65.58-2.35m0 0a4.5 4.5 0 0 1 6.84 0M15.5 7.25a3.25 3.25 0 1 1-6.5 0 3.25 3.25 0 0 1 6.5 0Z" />
            </svg>
        </span>
        <h2 class="mt-5 text-xl font-semibold text-green-950">Members Module Coming Soon</h2>
        <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-green-700">The member directory and its records will be added in the next project module.</p>
        <a href="{{ route('dashboard') }}" class="mt-6 inline-flex rounded-lg bg-green-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-900">Back to dashboard</a>
    </section>
</x-app-layout>
