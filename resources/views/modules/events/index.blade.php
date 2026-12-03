<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-slate-900">Events &amp; Attendance</h1>
            <p class="text-sm font-normal text-slate-500">Organization activities</p>
        </div>
    </x-slot>

    <section class="rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center shadow-sm sm:px-10">
        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-amber-50 text-amber-700">
            <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15m-13.5-4.5h12A1.5 1.5 0 0 1 19.5 6v13.5H4.5V6A1.5 1.5 0 0 1 6 4.5Zm3.75 7.75h.01v.01h-.01v-.01Zm3 0h.01v.01h-.01v-.01Zm3 0h.01v.01h-.01v-.01ZM9.75 15.5h.01v.01h-.01v-.01Zm3 0h.01v.01h-.01v-.01Z" />
            </svg>
        </span>
        <h2 class="mt-5 text-xl font-semibold text-slate-900">Events &amp; Attendance Module Coming Soon</h2>
        <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-500">Event planning and attendance tracking will be added in the next project modules.</p>
        <a href="{{ route('dashboard') }}" class="mt-6 inline-flex rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Back to dashboard</a>
    </section>
</x-app-layout>
