<?php

namespace App\Http\Requests\School;

use App\Models\Registration\School;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;


class ImportSchoolRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('create', School::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'file' => 'required|file|mimes:xlsx,xls',
        ];
    }
}
