<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('update', auth()->user());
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
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:admins,email,' . auth()->id(),
            ],
            'password' => ['nullable', 'string', new Password, 'confirmed'],
        ];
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
