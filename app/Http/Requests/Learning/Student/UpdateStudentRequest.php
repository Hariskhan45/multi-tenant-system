<?php

namespace App\Http\Requests\Learning\Student;

use App\Models\Learning\EClass;
use App\Models\Learning\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('update', $this->student);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'max:150'],
            'class_id' => ['required', 'exists:learning_pgsql.classes,id']
        ];
        if (auth()->user()->directorate_id == null) {
            $rules['directorate_id'] = ['required', 'exists:learning_pgsql.directorates,id'];
        }
        return $rules;
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Assuming you're in an update context and you have an instance of the model
            $modelStageId = $this->student->class->stage_id; // Get the model's stage_id from the route

            $class = EClass::find($this->input('class_id'));

            if ($class && $class->directorate_id != $this->input('directorate_id')) {
                $validator->errors()->add('class_id', 'The selected class does not belong to the provided directorate.');
            }

            if ($class && $class->stage_id != $modelStageId) {
                $validator->errors()->add('class_id', 'The selected class does not match the model\'s stage.');
            }
        });
    }

}
