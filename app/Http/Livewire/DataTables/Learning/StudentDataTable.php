<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\Directorate;
use App\Models\Learning\Stage;
use App\Models\Learning\Student;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;


class StudentDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Student::class;

    public function configure(): void
    {
        parent::configure();

        $this->setEmptyMessage(__('entity.student.messages.empty'));
        $this->setTableRowUrl(function (Student $row) {
            if (Gate::allows('update', $row)) {
                return route('students.edit', ['student' => $row->user_id]);
            }
        });
    }

    public function builder(): Builder
    {
        $query =$query = Student::query()->with('class');
        if (auth()->user()->directorate_id != null) {
            $query->where('directorate_id', auth()->user()->directorate_id);
        }
        return $query->addSelect(['directorate_id', 'user_id']);
    }

    public function columns(): array
    {
        return [

            Column::make(__('entity.student.name'), 'name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.student.directorate'), 'directorate.name')
                ->searchable()
                ->sortable(),
            Column::make(__('entity.stage.stage') .' - ' .__('entity.class.class'), 'class_id')
                ->sortable()
                ->format(fn ($_, $row) => ($row->class->stage->name ?? null) . ' - ' . ($row->class->name ?? null)),
        ];
    }


    public function filters(): array
    {
        return [
            SelectFilter::make(__('entity.directorate.directorate'), 'dir')
                ->options(
                    Directorate::query()
                        ->CurrentUser()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($dir) => $dir->name)
                        ->prepend(__('entity.directorate.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('directorate_id', $value)),
            SelectFilter::make(__('entity.stage.stage'), 'stage')
                ->options(
                    Stage::query()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($stage) => $stage->name)
                        ->prepend(__('entity.stage.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->whereHas('class', function (Builder $query) use ($value) {
                    $query->where('stage_id', $value);
                }))
        ];
    }

}
