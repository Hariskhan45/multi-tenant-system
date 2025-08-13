<?php

namespace App\Http\Livewire\DataTables;

use App\Models\Registration\Directorate;
use App\Models\Registration\School;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class SchoolsDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = School::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.school.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => true,
                    'createRoute' => route('schools.create'),
                    'trashBtn' => true,
                    'trashRoute' => route('schools.trash'),
                    'exportBtn'    => true,
                    'importBtn'    => true,
                    'importRoute' => route('schools.import'),

                ]
            ],
        ]);
        $this->setTableRowUrl(function ($row) {
            return route('schools.edit', ['school' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        $query = School::query();
        if (auth()->user()->directorate_id != null) {
            $query->where('directorate_id', auth()->user()->directorate_id);
        }
        return $query;
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.school.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.school.name'), 'name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.school.code'), 'code')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.directorate.directorate'), 'directorate.name')
                ->searchable()
                ->sortable(),
        ];
    }

    public function filters(): array
    {
        return [
            SelectFilter::make(__('entity.directorate.directorate'), 'dir')
                ->options(
                    Directorate::query()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($dir) => $dir->name)
                        ->prepend(__('entity.directorate.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('directorate_id', $value))
        ];
    }
}
