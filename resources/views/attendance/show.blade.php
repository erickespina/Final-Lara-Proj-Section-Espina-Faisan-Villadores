
@extends('attendance.layout')

@section('title', 'Attendance Details')

@section('content')

<h1>Attendance Details</h1>

<table>
    <tr>
        <th>ID</th>
        <td>{{ $attendance->id }}</td>
    </tr>

    <tr>
        <th>Event ID</th>
        <td>{{ $attendance->event_id }}</td>
    </tr>

    <tr>
        <th>Student ID</th>
        <td>{{ $attendance->student_id }}</td>
    </tr>

    <tr>
        <th>Student Name</th>
        <td>{{ $attendance->student_name }}</td>
    </tr>

    <tr>
        <th>Attendance Status</th>
        <td>{{ $attendance->attendance_status }}</td>
    </tr>

    <tr>
        <th>Attendance Date</th>
        <td>{{ $attendance->attendance_date }}</td>
    </tr>
</table>

<br>

<a href="{{ route('attendance.edit', $attendance->id) }}"
   class="btn btn-success">
    Edit Record
</a>

<a href="{{ route('attendance.index') }}"
   class="btn btn-secondary">
    Back
</a>

@endsection