@php
    $time = $defaults[$prefix.'_time'];
    $hour24 = $time !== null ? (int) substr($time, 0, 2) : null;
    $hour = $hour24 !== null ? ($hour24 % 12 ?: 12) : '';
    $minute = $time !== null ? (int) substr($time, 3, 2) : 0;
    $period = $hour24 !== null && $hour24 >= 12 ? 'PM' : 'AM';
    $field = $prefix.'_time';
@endphp

<fieldset>
    <legend class="text-sm font-semibold text-green-900">{{ $label }} <span class="text-rose-700">*</span></legend>
    <div class="grid grid-cols-3 gap-2">
        <div>
            <label for="{{ $prefix }}_hour" class="sr-only">{{ $label }} hour</label>
            <select id="{{ $prefix }}_hour" name="{{ $prefix }}_hour" required class="{{ $inputClass }}">
                <option value="">Hour</option>
                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" @selected((string) old($prefix.'_hour', $hour) === (string) $i)>{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label for="{{ $prefix }}_minute" class="sr-only">{{ $label }} minute</label>
            <select id="{{ $prefix }}_minute" name="{{ $prefix }}_minute" required class="{{ $inputClass }}">
                @for ($i = 0; $i < 60; $i++)
                    <option value="{{ sprintf('%02d', $i) }}" @selected((int) old($prefix.'_minute', $minute) === $i)>{{ sprintf('%02d', $i) }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label for="{{ $prefix }}_period" class="sr-only">{{ $label }} AM or PM</label>
            <select id="{{ $prefix }}_period" name="{{ $prefix }}_period" required class="{{ $inputClass }}">
                @foreach (['AM', 'PM'] as $option)
                    <option value="{{ $option }}" @selected(old($prefix.'_period', $period) === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @include('modules.events.partials.field-error', compact('field'))
</fieldset>
