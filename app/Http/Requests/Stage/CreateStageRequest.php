<?php

namespace App\Http\Requests\Stage;

use App\Enums\AllowedType;
use App\Enums\StageLevel;
use App\Models\Registration\Stage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Enum;

class CreateStageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('create', Stage::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'max:150', 'unique:stages,name'],
            'level' => ['required', new Enum(StageLevel::class)],
            'order' => ['required', 'numeric', 'min:1', 'max:12'],
            'allowed_types' => ['required', new Enum(AllowedType::class)],
            'homeschooler_price' => ['required', 'numeric', 'min:250', 'max:1000000'],
            'retrograduate_price' => ['required', 'numeric', 'min:250', 'max:1000000'],
        ];
    }
}
