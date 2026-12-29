<x-app-layout>
    <x-slot name="header">Members</x-slot>

    <div class="space-y-6">
        @include('modules.members.flash')

        <section class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-green-950 px-6 py-6 text-white shadow-sm sm:px-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-yellow-300">Member directory</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight">Organization members</h2>
                <p class="mt-1 text-sm text-green-100">View and update member records.</p>
            </div>
            @if (auth()->user()->isOfficer())<a href="{{ route('members.create') }}" class="rounded-lg bg-yellow-400 px-4 py-2.5 text-sm font-semibold text-green-950 hover:bg-yellow-300">+ Add member</a>@endif
        </section>

        <section aria-label="Member summary" class="grid gap-3 sm:grid-cols-3">
            @foreach ([['Total members', $summary['total']], ['Active', $summary['active']], ['Inactive', $summary['inactive']]] as [$label, $count])
                <article class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-green-700">{{ $label }}</p>
                    <p class="mt-1 text-3xl font-semibold text-green-950">{{ number_format($count) }}</p>
                </article>
            @endforeach
        </section>

        <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-6">
            <form method="GET" action="{{ route('members.index') }}" class="mb-5 grid gap-3 sm:grid-cols-[1fr_12rem_auto_auto]">
                <input name="search" value="{{ request('search') }}" placeholder="Name, student ID, or email" aria-label="Search members" class="rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
                <select name="status" aria-label="Member status" class="rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Member::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Search</button>
                <a href="{{ route('members.index') }}" class="rounded-lg border border-green-200 px-4 py-2 text-center text-sm font-semibold text-green-800 hover:bg-green-50">Clear</a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="bg-green-900 text-white">
                        <tr>
                            @foreach (['Member', 'Student ID', 'Course / Year', 'Status', 'Attendance', auth()->user()->isOfficer() ? 'Actions' : 'View'] as $heading)
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-green-100">
                        @forelse ($members as $member)
                            <tr>
                                <td class="px-3 py-3">
                                    <p class="font-semibold text-green-950">{{ $member->last_name }}, {{ $member->first_name }}</p>
                                    <p class="text-xs text-green-700">{{ $member->email ?: 'No email provided' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3">{{ $member->student_id }}</td>
                                <td class="px-3 py-3">{{ $member->course ?: '—' }}<span class="text-green-600">{{ $member->year_level ? ' · '.$member->year_level : '' }}</span></td>
                                <td class="px-3 py-3">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-green-100 text-green-800' => $member->status === 'Active',
                                        'bg-stone-100 text-stone-700' => $member->status !== 'Active',
                                    ])>{{ $member->status }}</span>
                                </td>
                                <td class="px-3 py-3">{{ number_format($member->attendances_count) }}</td>
                                <td class="px-3 py-3">
                                    <div class="flex flex-wrap gap-3 font-semibold">
                                        <a href="{{ route('members.show', $member) }}" class="text-green-800 hover:underline">View</a>
                                        @if (auth()->user()->isOfficer())
                                            <a href="{{ route('members.edit', $member) }}" class="text-green-800 hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Delete this member record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-rose-700 hover:underline">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-3 py-10 text-center text-green-700">No members match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $members->links() }}</div>
        </section>
    </div>
</x-app-layout>
