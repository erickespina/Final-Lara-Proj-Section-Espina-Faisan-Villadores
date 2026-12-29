<?php

namespace App\Http\Requests;

use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOfficer() ?? false;
    }

    protected function prepareForValidation(): void
    {
        // An absent member has no time records.
        if ($this->input('attendance_status') === 'Absent') {
            $this->merge(array_fill_keys(array_keys(Attendance::TIME_FIELDS), null));
        }
    }

    public function rules(): array
    {
        $rules = [
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'member_id' => [
                'required', 'integer', 'exists:members,id',
                Rule::unique('attendances')
                    ->where('event_id', $this->input('event_id'))
                    ->ignore($this->route('attendance')),
            ],
            'role' => ['required', Rule::in(Attendance::ROLES)],
            'attendance_status' => ['required', Rule::in(Attendance::STATUSES)],
        ];

        foreach (array_keys(Attendance::TIME_FIELDS) as $field) {
            $rules[$field] = ['nullable', 'date_format:H:i'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'member_id.unique' => 'This member already has an attendance record for this event.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $attendance = $this->route('attendance');
            $event = Event::find($this->input('event_id'));
            $keepingEvent = $attendance && $attendance->event_id === $event->id;

            if ($event->status === 'cancelled' && ! $keepingEvent) {
                $validator->errors()->add('event_id', 'Attendance cannot be recorded for a cancelled event.');
            }

            if ($this->input('attendance_status') === 'Absent') {
                return;
            }

            if (! $this->filled('morning_time_in') && ! $this->filled('afternoon_time_in')) {
                $validator->errors()->add('morning_time_in', 'Enter a morning or afternoon time in.');
            }

            foreach (['lunch_time_out' => 'morning_time_in', 'afternoon_time_out' => 'afternoon_time_in'] as $out => $in) {
                if ($this->filled($out) && ! $this->filled($in)) {
                    $validator->errors()->add($out, Attendance::TIME_FIELDS[$out].' needs a matching time in.');
                }
            }

            // Every time that was filled in must be later than the one before it.
            $previous = null;

            foreach (Attendance::TIME_FIELDS as $field => $label) {
                if (! $this->filled($field)) {
                    continue;
                }

                if ($previous !== null && $this->input($field) <= $previous) {
                    $validator->errors()->add($field, "{$label} must be later than the time before it.");
                }

                $previous = $this->input($field);
            }
        }];
    }
}
