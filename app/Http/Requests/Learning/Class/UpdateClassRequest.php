<?php

namespace App\Http\Requests\Learning\Class;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateClassRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('update', $this->class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {

        $rules = [
            'name' =>  [
                'required',
                 'max:150',
                 Rule::unique('learning_pgsql.classes')->where(function ($query) {
                    return $query->where('directorate_id', $this->directorate_id)
                                ->where('stage_id', $this->stage_id);
                })->ignore($this->class->id)
                ],
            'stage_id' => ['required', 'exists:learning_pgsql.stages,id']
        ];
        if (auth()->user()->directorate_id == null) {
            $rules['directorate_id'] = ['required', 'exists:learning_pgsql.directorates,id'];
        }
        return $rules;
    }
}
