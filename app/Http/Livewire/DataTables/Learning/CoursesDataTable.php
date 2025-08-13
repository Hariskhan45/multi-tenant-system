<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\Course;
use App\Models\Registration\Stage;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class CoursesDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Course::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.course.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => Gate::allows('create', Course::class),
                    'createRoute' => route('courses.create'),
                    'trashBtn' => Gate::allows('delete', new Course()),
                    'trashRoute' => route('courses.trash')
                ]
            ],
        ]);
        $this->setTableRowUrl(function ($row) {
            if(Gate::allows('update', $row))
            {
                return route('courses.edit', ['course' => $row->id]);
            } else {
                return false;
            }
        });
    }

    public function builder(): Builder
    {
        return parent::builder();
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.course.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.course.title'), 'title')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.stage.stage'), 'stage.name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.subject.subject'), 'subject.name')
                ->searchable()
                ->sortable(),
        ];
    }

    public function filters(): array
    {
        return [
            SelectFilter::make(__('entity.stage.stage'), 'dir')
                ->options(
                    Stage::query()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($dir) => $dir->name)
                        ->prepend(__('entity.stage.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('courses.stage_id', $value))
        ];
    }
}
