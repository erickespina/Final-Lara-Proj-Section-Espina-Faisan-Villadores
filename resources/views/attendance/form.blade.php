
<div>

    <label>Event ID</label>
    <input
        type="number"
        name="event_id"
        value="{{ old('event_id', isset($attendance) ? $attendance->event_id : '') }}"
        min="1"
        required
    >

    @error('event_id')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Student ID</label>
    <input
        type="text"
        name="student_id"
        value="{{ old('student_id', isset($attendance) ? $attendance->student_id : '') }}"
        required
    >

    @error('student_id')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Student Name</label>
    <input
        type="text"
        name="student_name"
        value="{{ old('student_name', isset($attendance) ? $attendance->student_name : '') }}"
        required
    >

    @error('student_name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Attendance Status</label>
    <select name="attendance_status" required>
        <option value="">Select Status</option>

        @foreach(['Present', 'Absent', 'Late'] as $status)

            <option value="{{ $status }}"
                {{ old('attendance_status', isset($attendance) ? $attendance->attendance_status : '') == $status ? 'selected' : '' }}>
                {{ $status }}
            </option>

        @endforeach

    </select>

    @error('attendance_status')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Attendance Date</label>
    <input
        type="date"
        name="attendance_date"
        value="{{ old('attendance_date', isset($attendance) ? $attendance->attendance_date : date('Y-m-d')) }}"
        required
    >

    @error('attendance_date')
        <div class="error">{{ $message }}</div>
    @enderror

</div>