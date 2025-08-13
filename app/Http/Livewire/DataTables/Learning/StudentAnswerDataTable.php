<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\ExamStudentAnswer;
use App\Models\Learning\EClass;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class StudentAnswerDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;
    protected $model = ExamStudentAnswer::class;
    public $exam_id;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('exam_student_answers.id', 'asc');
        $this->setEmptyMessage(__('entity.examStudentAnswer.messages.empty'));
        $this->setTableRowUrl(function ($row) {
            return route('student.answer', ['AnswerId' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        return ExamStudentAnswer::query()
                                ->with(['exam', 'student.class'])
                                ->whereNotNull('complete_date')
                                ->when($this->exam_id, function ($query) {
                                    return $query->where('exam_id', $this->exam_id);
                                });
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.examStudentAnswer.id'), 'id')
                ->searchable()
                ->sortable(),
            Column::make(__('entity.student.name'), 'student.name')
                ->sortable()
                ->searchable(),
            Column::make(__('entity.class.name'), 'student.class.name')
                ->sortable()
                ->searchable(),
            Column::make(__('entity.examStudentAnswer.complete_date'), 'complete_date')
                ->sortable()
                ->searchable(),
            Column::make(__('entity.examStudentAnswer.score'), 'score')
                ->sortable(),
        ];
    }

    public function filters(): array
    {
        return [
            SelectFilter::make(__('entity.class.class'), 'class_id')
                ->options(
                    EClass::query()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($class) => $class->name)
                        ->prepend(__('entity.class.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->whereHas('student', function ($query) use ($value) {
                    $query->where('class_id', $value);
                })),
        ];
    }
}
