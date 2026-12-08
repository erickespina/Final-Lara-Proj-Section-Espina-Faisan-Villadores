
@extends('attendance.layout')

@section('title', 'Add Attendance')

@section('content')

<h1>Add Attendance Record</h1>

<form action="{{ route('attendance.store') }}" method="POST">

    @csrf

    @include('attendance.form')

    <button type="submit" class="btn-success">
        Save Attendance
    </button>

    <a href="{{ route('attendance.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection