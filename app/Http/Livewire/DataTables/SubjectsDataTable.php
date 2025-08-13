<?php

namespace App\Http\Livewire\DataTables;

use App\Models\Registration\Stage;
use App\Models\Registration\Subject;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class SubjectsDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Subject::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.subject.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => true,
                    'createRoute' => route('subjects.create'),
                    'trashBtn' => true,
                    'trashRoute' => route('subjects.trash')
                ]
            ],
        ]);
        $this->setTableRowUrl(function ($row) {
            return route('subjects.edit', ['subject' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        return parent::builder();
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.subject.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.subject.name'), 'name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.stage.stage'), 'stage.name')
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
                ->filter(fn (Builder $builder, $value) => $builder->where('stage_id', $value))
        ];
    }
}
