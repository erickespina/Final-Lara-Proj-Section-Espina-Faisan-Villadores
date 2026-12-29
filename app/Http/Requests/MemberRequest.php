<?php

namespace App\Http\Requests;

use App\Models\Member;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOfficer() ?? false;
    }

    protected function prepareForValidation(): void
    {
        foreach (['student_id', 'first_name', 'last_name', 'course', 'year_level', 'contact_number', 'email'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => trim($this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        $member = $this->route('member');

        return [
            'student_id' => [
                'required', 'string', 'max:50',
                Rule::unique('members', 'student_id')->ignore($member?->id),
            ],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'course' => ['nullable', 'string', 'max:255'],
            'year_level' => ['nullable', 'string', 'max:100'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', Rule::in(Member::STATUSES)],
        ];
    }
}
