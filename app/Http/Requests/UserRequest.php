<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $userId = auth()->id();

        // Handle update request (so unique validation ignores the current record)
        if ($this->routeIs('admin.update') && $this->user) {
            $userId = $this->user->id;
        }

        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => ['required_without:mobile', 'email', "unique:users,email,{$userId},id"],
            'mobile'     => ['required_without:email', 'numeric', "unique:users,mobile,{$userId},id"],
            'gender'     => 'nullable|string',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'   => $this->isMethod('post')
                                ? 'required|confirmed|min:6'
                                : 'nullable|confirmed|min:6',
        ];

        return $rules;
    }

    /**
     * Custom validation messages.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'first_name.required' => 'First name is required.',
            'email.required_without' => 'Email or mobile number is required.',
            'mobile.required_without' => 'Mobile number or email is required.',
            'email.unique' => 'This email is already taken.',
            'mobile.unique' => 'This mobile number is already taken.',
            'password.required' => 'Password is required for new admins.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
