<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="student_id" class="mb-1 block text-sm font-semibold text-green-900">Student ID <span class="text-rose-700">*</span></label>
        <input id="student_id" name="student_id" value="{{ old('student_id', $member->student_id) }}" required maxlength="50" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
        @error('student_id') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="status" class="mb-1 block text-sm font-semibold text-green-900">Status <span class="text-rose-700">*</span></label>
        <select id="status" name="status" required class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
            @foreach (\App\Models\Member::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $member->status ?: 'Active') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="first_name" class="mb-1 block text-sm font-semibold text-green-900">First name <span class="text-rose-700">*</span></label>
        <input id="first_name" name="first_name" value="{{ old('first_name', $member->first_name) }}" required maxlength="255" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
        @error('first_name') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="last_name" class="mb-1 block text-sm font-semibold text-green-900">Last name <span class="text-rose-700">*</span></label>
        <input id="last_name" name="last_name" value="{{ old('last_name', $member->last_name) }}" required maxlength="255" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
        @error('last_name') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="course" class="mb-1 block text-sm font-semibold text-green-900">Course</label>
        <input id="course" name="course" value="{{ old('course', $member->course) }}" maxlength="255" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
        @error('course') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="year_level" class="mb-1 block text-sm font-semibold text-green-900">Year level</label>
        <input id="year_level" name="year_level" value="{{ old('year_level', $member->year_level) }}" maxlength="100" placeholder="For example, 1st Year" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
        @error('year_level') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="contact_number" class="mb-1 block text-sm font-semibold text-green-900">Contact number</label>
        <input id="contact_number" name="contact_number" value="{{ old('contact_number', $member->contact_number) }}" maxlength="30" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
        @error('contact_number') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="email" class="mb-1 block text-sm font-semibold text-green-900">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $member->email) }}" maxlength="255" class="w-full rounded-lg border-green-200 text-sm focus:border-green-700 focus:ring-green-700">
        @error('email') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
</div>
