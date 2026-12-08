
@extends('attendance.layout')

@section('title', 'Edit Attendance')

@section('content')

<h1>Edit Attendance Record</h1>

<form action="{{ route('attendance.update', $attendance->id) }}" method="POST">

    @csrf
    @method('PUT')

    @include('attendance.form')

    <button type="submit" class="btn-success">
        Update Attendance
    </button>

    <a href="{{ route('attendance.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection