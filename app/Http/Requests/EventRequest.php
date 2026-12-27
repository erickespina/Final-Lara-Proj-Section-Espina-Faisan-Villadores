<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $this->user() !== null && (
            ! $event instanceof Event
            || $this->user()->role === 'admin'
            || $this->user()->id === $event->user_id
        );
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('venue'))) {
            $this->merge(['venue' => Str::squish($this->input('venue'))]);
        }

        foreach (['start', 'end'] as $prefix) {
            if (! $this->hasAny(["{$prefix}_hour", "{$prefix}_minute", "{$prefix}_period"])) {
                continue;
            }

            $hour = $this->input("{$prefix}_hour");
            $minute = $this->input("{$prefix}_minute");
            $period = $this->input("{$prefix}_period");
            $valid = is_scalar($hour) && ctype_digit((string) $hour) && (int) $hour >= 1 && (int) $hour <= 12
                && is_scalar($minute) && ctype_digit((string) $minute) && (int) $minute <= 59
                && in_array($period, ['AM', 'PM'], true);

            $this->merge(["{$prefix}_time" => $valid
                ? sprintf('%02d:%02d', ((int) $hour % 12) + ($period === 'PM' ? 12 : 0), (int) $minute)
                : null]);
        }
    }

    public function rules(): array
    {
        $event = $this->route('event');
        $originalDate = $event instanceof Event ? $event->event_date?->format('Y-m-d') : null;
        $keepingOriginalDate = $originalDate !== null && $this->input('event_date') === $originalDate;

        return [
            'event_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'venue' => ['required', 'string', 'max:255'],
            'event_date' => ['bail', 'required', 'date_format:Y-m-d', ...($keepingOriginalDate ? [] : [
                'after_or_equal:'.now(config('events.timezone'))->toDateString(),
            ])],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:1000000'],
            'status' => ['required', Rule::in(Event::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'event_date.after_or_equal' => 'The event date cannot be in the past. Choose today or a future date.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || ! in_array($this->input('status'), ['upcoming', 'ongoing'], true)) {
                return;
            }

            $event = $this->route('event');
            $conflict = Event::query()
                ->whereDate('event_date', $this->input('event_date'))
                ->whereIn('status', ['upcoming', 'ongoing'])
                ->when($event instanceof Event, fn ($query) => $query->whereKeyNot($event->id))
                ->get(['id', 'event_name', 'venue', 'start_time', 'end_time'])
                ->first(function (Event $candidate) {
                    $sameVenue = Str::lower(Str::squish($candidate->venue)) === Str::lower($this->input('venue'));

                    return $sameVenue
                        && substr($candidate->start_time, 0, 5) < $this->input('end_time')
                        && substr($candidate->end_time, 0, 5) > $this->input('start_time');
                });

            if ($conflict) {
                $validator->errors()->add('venue', "This venue overlaps with {$conflict->event_name}. Choose another time or venue.");
            }
        }];
    }
}
