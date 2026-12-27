@php
    $tone = match ($status) {
        'upcoming' => 'bg-yellow-100 text-yellow-900',
        'ongoing' => 'bg-emerald-100 text-emerald-900',
        'completed' => 'bg-slate-100 text-slate-700',
        default => 'bg-rose-100 text-rose-800',
    };
@endphp
<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $tone }}">
    {{ ucfirst($status) }}
</span>
