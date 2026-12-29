<x-app-layout>
    <x-slot name="header">Record attendance</x-slot>

    <div class="mx-auto max-w-3xl space-y-4">
        @include('modules.attendance.flash')

        <form method="POST" action="{{ route('attendance.store') }}" class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
            @csrf
            @include('modules.attendance.form')
            <div class="mt-6 flex flex-wrap gap-3">
                <button class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Save</button>
                <button name="add_another" value="1" class="rounded-lg bg-yellow-400 px-4 py-2 text-sm font-semibold text-green-950 hover:bg-yellow-300">Save and add another</button>
                <a href="{{ route('attendance.index') }}" class="rounded-lg border border-green-200 px-4 py-2 text-sm font-semibold text-green-800">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>