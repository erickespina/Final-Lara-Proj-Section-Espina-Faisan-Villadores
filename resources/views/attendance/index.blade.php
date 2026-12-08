
@extends('attendance.layout')

@section('title', 'Attendance Records')

@section('content')

<h1>Attendance Records</h1>

@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('attendance.create') }}" class="btn btn-success">
    + Add Attendance
</a>

<form action="{{ route('attendance.index') }}" method="GET">

    <div class="filters">

        <input
            type="text"
            name="search"
            placeholder="Search student..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Status</option>
            <option value="Present" {{ request('status') == 'Present' ? 'selected' : '' }}>Present</option>
            <option value="Absent" {{ request('status') == 'Absent' ? 'selected' : '' }}>Absent</option>
            <option value="Late" {{ request('status') == 'Late' ? 'selected' : '' }}>Late</option>
        </select>

        <input
            type="date"
            name="date"
            value="{{ request('date') }}"
        >

        <button type="submit">Filter</button>

        <a href="{{ route('attendance.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </div>

</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Event ID</th>
            <th>Student ID</th>
            <th>Student Name</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse($attendances as $attendance)

            <tr>
                <td>{{ $attendance->id }}</td>
                <td>{{ $attendance->event_id }}</td>
                <td>{{ $attendance->student_id }}</td>
                <td>{{ $attendance->student_name }}</td>
                <td>{{ $attendance->attendance_status }}</td>
                <td>{{ $attendance->attendance_date }}</td>

                <td>
                    <div class="actions">

                        <a href="{{ route('attendance.show', $attendance->id) }}"
                           class="btn">
                            View
                        </a>

                        <a href="{{ route('attendance.edit', $attendance->id) }}"
                           class="btn btn-success">
                            Edit
                        </a>

                        <form action="{{ route('attendance.destroy', $attendance->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-danger">
                                Delete
                            </button>

                        </form>

                    </div>
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="7" style="text-align:center;">
                    No attendance records found.
                </td>
            </tr>

        @endforelse

    </tbody>
</table>

<div class="pagination">
    {{ $attendances->withQueryString()->links() }}
</div>

@endsection