<x-app-layout>
    <x-slot name="header">Edit attendance</x-slot>

    <div class="mx-auto max-w-3xl space-y-4">
        @include('modules.attendance.flash')

        <form method="POST" action="{{ route('attendance.update', $attendance) }}" class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('modules.attendance.form')
            <div class="mt-6 flex gap-3">
                <button class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Update</button>
                <a href="{{ route('attendance.index') }}" class="rounded-lg border border-green-200 px-4 py-2 text-sm font-semibold text-green-800">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>