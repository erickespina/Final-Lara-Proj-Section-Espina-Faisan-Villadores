<span @class([
    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
    'bg-emerald-100 text-emerald-900' => $status === 'Present',
    'bg-yellow-100 text-yellow-900' => $status === 'Late',
    'bg-rose-100 text-rose-800' => $status === 'Absent',
])>{{ $status }}</span>