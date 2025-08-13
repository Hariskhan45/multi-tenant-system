<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Rules\Password;

class UpdateAdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('update', $this->admin);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $roles = [
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:admins,email,' . $this->admin->id
            ],
            'password' => ['nullable', 'string', new Password, 'confirmed'],
        ];
        if (!$this->admin->locked) {
            $roles = array_merge($roles, [
                'name' => ['required', 'string', 'max:255'],
                'username' => [
                    'required',
                    'string',
                    'alpha_dash',
                    'max:255',
                    'unique:admins,username,' . $this->admin->id
                ],
                'directorate_id' => ['nullable', 'exists:directorates,id'],
                'roles' => ['required', 'array'],
                'roles.*' => ['required', 'exists:roles,id'],
            ]);
        }
        return $roles;
    }

    public function validated($key = null, $default = null)
    {
        if ($this->password != null) {
            return array_merge(
                parent::validated($key, $default),
                [
                    'password' => Hash::make($this->password)
                ]
            );
        }

        return Arr::except(parent::validated($key, $default), 'password');
    }
}
