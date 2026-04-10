<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'          => 'required|min:5|max:50',
            'email'         => 'required|email|unique:users,email',
            'age'           => 'required|integer|min:18|max:100',
            'profile_photo' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];

        if ($this->method() === 'PUT' || $this->method() === 'PATCH') {
            $rules['email'] = 'required|email|unique:users,email,' . $this->route('user');
            $rules['profile_photo'] = [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required'          => 'Name field cannot be empty.',
            'name.min'               => 'Name must be at least :min characters.',
            'name.max'               => 'Name cannot exceed :max characters.',

            'email.required'         => 'Email address cannot be empty.',
            'email.email'            => 'Please enter a valid email address.',
            'email.unique'           => 'This email is already registered.',

            'age.required'           => 'Age field cannot be empty.',
            'age.integer'            => 'Age must be a number.',
            'age.min'                => 'Age must be at least :min years.',
            'age.max'                => 'Age cannot exceed :max years.',

            'profile_photo.required' => 'Please upload a profile photo.',
            'profile_photo.file'     => 'The uploaded file is invalid.',
            'profile_photo.mimes'    => 'Only JPG, PNG, and WebP formats are allowed.',
            'profile_photo.max'      => 'Photo size cannot exceed 2MB.',
        ];
    }
}
