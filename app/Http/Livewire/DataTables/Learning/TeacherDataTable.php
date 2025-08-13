<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\Directorate;
use App\Models\Learning\Stage;
use App\Models\Learning\Teacher;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class TeacherDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Teacher::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.teacher.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => Gate::allows('create', Teacher::class),
                    'createRoute' => route('teachers.create'),
                ]
            ],
        ]);
        $this->setTableRowUrl(function (Teacher $row) {
            if (Gate::allows('update', $row)) {
                return route('teachers.edit', ['teacher' => $row->user_id]);
            }
        });
    }

    public function builder(): Builder
    {
        $query = Teacher::query()->with(['classTeachers', 'classTeachers.class', 'classTeachers.subject', 'classTeachers.class.stage']);
        if (auth()->user()->directorate_id != null) {
            $query->where('directorate_id', auth()->user()->directorate_id);
        }
        return $query->addSelect(['directorate_id', 'user_id']);
    }

    public function columns(): array
    {
        return [

            Column::make(__('entity.teacher.name'), 'name')
                ->searchable()
                ->sortable(),

                Column::make(__('entity.class.directorate'), 'directorate.name')
                ->searchable()
                ->sortable(),

                Column::make(__('entity.stage.stage') . ' - ' . __('entity.class.class') . ' - ' . __('entity.subject.subject') , 'user_id')
                ->format(
                    function ($value, $row) {
                        $items = [];
                        foreach ($row->classTeachers as $value) {
                            $items[] = [
                                'text' => $value?->class->stage->name . ' - ' . $value?->class->name . ' - ' . $value?->subject->name,
                                'color' => 'green'
                            ];
                        }
                        return view('datatable.formats.badges')->with(['items'=> $items]);
                    }
                )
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
                ->filter(fn (Builder $builder, $value) => $builder->whereHas('classTeachers.class', function (Builder $query) use ($value) {
                    $query->where('stage_id', $value);
                }))
        ];
    }
}
