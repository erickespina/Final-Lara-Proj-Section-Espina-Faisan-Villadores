<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="event_id" class="mb-1 block text-sm font-semibold text-green-800">Event</label>
        <select id="event_id" name="event_id" required class="w-full rounded-lg border-green-200">
            <option value="">Select an event</option>
            @foreach ($events as $event)
                <option value="{{ $event->id }}" @selected(old('event_id', $attendance->event_id) == $event->id)>{{ $event->event_name }} ({{ $event->event_date->format('M j, Y') }})</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="member_id" class="mb-1 block text-sm font-semibold text-green-800">Member</label>
        <select id="member_id" name="member_id" required class="w-full rounded-lg border-green-200">
            <option value="">Select a member</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id', $attendance->member_id) == $member->id)>{{ $member->last_name }}, {{ $member->first_name }} ({{ $member->student_id }})</option>
            @endforeach
        </select>
        @if ($members->isEmpty())
            <p class="mt-1 text-sm text-rose-700">No active members yet. Add members first.</p>
        @endif
    </div>

    <div>
        <label for="role" class="mb-1 block text-sm font-semibold text-green-800">Role</label>
        <select id="role" name="role" required class="w-full rounded-lg border-green-200">
            @foreach (\App\Models\Attendance::ROLES as $role)
                <option value="{{ $role }}" @selected(old('role', $attendance->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="attendance_status" class="mb-1 block text-sm font-semibold text-green-800">Status</label>
        <select id="attendance_status" name="attendance_status" required class="w-full rounded-lg border-green-200">
            <option value="">Select a status</option>
            @foreach (\App\Models\Attendance::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('attendance_status', $attendance->attendance_status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>

    @foreach (\App\Models\Attendance::TIME_FIELDS as $field => $label)
        <div>
            <label for="{{ $field }}" class="mb-1 block text-sm font-semibold text-green-800">{{ $label }}</label>
            <input type="time" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, substr((string) $attendance->$field, 0, 5)) }}" class="w-full rounded-lg border-green-200">
        </div>
    @endforeach
</div>
<p class="mt-3 text-sm text-green-700">The attendance date comes from the event. Times are cleared for Absent members.</p>