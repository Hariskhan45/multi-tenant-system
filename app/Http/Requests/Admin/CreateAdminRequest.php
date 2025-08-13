<?php

namespace App\Http\Requests\Admin;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\Registration\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CreateAdminRequest extends FormRequest
{
    use PasswordValidationRules;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('create', Admin::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'alpha_dash',
                'max:255',
                'unique:admins,username'
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:admins,email'
            ],
            'password' => $this->passwordRules(),
            'directorate_id' => ['nullable', 'exists:directorates,id'],
            'roles' => ['required', 'array'],
            'roles.*' => ['required', 'exists:roles,id'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        return array_merge(
            parent::validated($key, $default),
            [
                'password' => Hash::make($this->password)
            ]
        );
    }
}
