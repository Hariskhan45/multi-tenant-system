<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use App\Models\Learning\Stage;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class ClassDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = EClass::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.class.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => Gate::allows('create', EClass::class),
                    'createRoute' => route('classes.create'),
                ]
            ],
        ]);
        $this->setTableRowUrl(function (EClass $row) {
            if (Gate::allows('update', $row)) {
                return route('classes.edit', ['class' => $row->id]);
            }
        });
    }

    public function builder(): Builder
    {
        $query = EClass::query()->withCount('students');
        if (auth()->user()->directorate_id != null) {
            $query->where('directorate_id', auth()->user()->directorate_id);
        }
        return $query;
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.academic_year.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.class.name'), 'name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.class.stage'), 'stage.name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.class.directorate'), 'directorate.name')
                ->searchable()
                ->sortable(),
            Column::make(__('entity.student.count'), 'id')
                ->sortable()
                ->format(fn ($_, $row) => $row->students_count),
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
                ->filter(fn (Builder $builder, $value) => $builder->where('stage_id',  $value))
        ];
    }
}
