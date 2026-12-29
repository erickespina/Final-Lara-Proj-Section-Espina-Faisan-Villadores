@php
    $inputClass = 'mt-1 w-full rounded-lg border-green-200 text-sm text-green-950 focus:border-green-700 focus:ring-green-700';
    $defaults = [
        'event_name' => $event->event_name,
        'venue' => $event->venue,
        'event_date' => $event->event_date?->format('Y-m-d'),
        'start_time' => $event->start_time ? substr($event->start_time, 0, 5) : null,
        'end_time' => $event->end_time ? substr($event->end_time, 0, 5) : null,
        'max_participants' => $event->max_participants,
    ];
@endphp

<div class="space-y-7">
    <fieldset>
        <legend class="text-lg font-semibold text-green-950">Event information</legend>
        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            @foreach (['event_name' => 'Event name', 'venue' => 'Venue'] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="text-sm font-semibold text-green-900">{{ $label }} <span class="text-rose-700">*</span></label>
                    <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $defaults[$field]) }}" required maxlength="255"
                        aria-invalid="{{ $errors->has($field) ? 'true' : 'false' }}" @if ($errors->has($field)) aria-describedby="{{ $field }}-error" @endif class="{{ $inputClass }}">
                    @include('modules.events.partials.field-error', compact('field'))
                </div>
            @endforeach
            <div class="sm:col-span-2">
                <label for="description" class="text-sm font-semibold text-green-900">Description <span class="font-normal text-green-700">(optional)</span></label>
                <textarea id="description" name="description" rows="4" maxlength="5000" aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
                    @if ($errors->has('description')) aria-describedby="description-error" @endif class="{{ $inputClass }}">{{ old('description', $event->description) }}</textarea>
                @include('modules.events.partials.field-error', ['field' => 'description'])
            </div>
        </div>
    </fieldset>

    <fieldset class="border-t border-green-100 pt-6">
        <legend class="float-left w-full text-lg font-semibold text-green-950">Schedule</legend>
        <div class="clear-both grid gap-5 pt-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="event_date" class="text-sm font-semibold text-green-900">Event date <span class="text-rose-700">*</span></label>
                <input id="event_date" name="event_date" type="date" value="{{ old('event_date', $defaults['event_date']) }}" required
                    data-event-date data-today="{{ now(config('events.timezone'))->toDateString() }}"
                    data-original-date="{{ $event->exists ? $defaults['event_date'] : '' }}"
                    aria-describedby="event-date-guidance event-date-warning{{ $errors->has('event_date') ? ' event_date-error' : '' }}"
                    aria-invalid="{{ $errors->has('event_date') ? 'true' : 'false' }}" class="{{ $inputClass }}">
                <p id="event-date-guidance" class="mt-1 text-xs text-green-700">Choose today or a future date for a new or rescheduled event.</p>
                <p id="event-date-warning" data-event-date-warning role="alert" class="mt-1 hidden text-sm font-medium text-rose-700">
                    This date is in the past. Choose today or a future date.
                </p>
                @include('modules.events.partials.field-error', ['field' => 'event_date'])
            </div>
            @foreach (['start' => 'Start time', 'end' => 'End time'] as $prefix => $label)
                @include('modules.events.partials.time-picker', ['prefix' => $prefix, 'label' => $label])
            @endforeach
        </div>
        <p data-duration-preview aria-live="polite" class="mt-3 text-sm text-green-700">Choose start and end times to see the duration.</p>
    </fieldset>

    <fieldset class="border-t border-green-100 pt-6">
        <legend class="float-left w-full text-lg font-semibold text-green-950">Participation</legend>
        <div class="clear-both grid gap-5 pt-4 sm:grid-cols-2">
            <div>
                <label for="max_participants" class="text-sm font-semibold text-green-900">Maximum participants <span class="text-rose-700">*</span></label>
                <input id="max_participants" name="max_participants" type="number" min="1" max="1000000" required value="{{ old('max_participants', $defaults['max_participants']) }}"
                    aria-invalid="{{ $errors->has('max_participants') ? 'true' : 'false' }}" @if ($errors->has('max_participants')) aria-describedby="max_participants-error" @endif class="{{ $inputClass }}">
                @include('modules.events.partials.field-error', ['field' => 'max_participants'])
            </div>
            <div>
                <label for="status" class="text-sm font-semibold text-green-900">Status <span class="text-rose-700">*</span></label>
                <select id="status" name="status" required aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}"
                    @if ($errors->has('status')) aria-describedby="status-error" @endif class="{{ $inputClass }}">
                    @foreach (\App\Models\Event::STATUSES as $status)
                        <option value="{{ $status }}" @selected(old('status', $event->status ?: 'upcoming') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                @include('modules.events.partials.field-error', ['field' => 'status'])
            </div>
        </div>
    </fieldset>
</div>

<div class="mt-7 flex flex-wrap gap-3 border-t border-green-100 pt-5">
    <button type="submit" class="rounded-lg bg-green-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800">{{ $submitLabel }}</button>
    <a href="{{ route('events.index') }}" class="rounded-lg border border-green-200 px-5 py-2.5 text-sm font-semibold text-green-800 hover:bg-green-50">Cancel</a>
</div>
