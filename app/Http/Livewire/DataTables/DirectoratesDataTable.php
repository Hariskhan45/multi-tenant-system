<?php

namespace App\Http\Livewire\DataTables;

use App\Models\Registration\Directorate;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DirectoratesDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Directorate::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.directorate.messages.empty'));
        // $this->setConfigurableAreas([
        //     'toolbar-right-end' => [
        //         'datatable.areas.manage-resource-buttons', [
        //             'createBtn' => true,
        //             'createRoute' => route('directorates.create'),
        //             'trashBtn' => true,
        //             'trashRoute' => route('directorates.trash'),
        //         ]
        //     ],
        // ]);
        $this->setTableRowUrl(function ($row) {
            return route('directorates.edit', ['directorate' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        return parent::builder();
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.directorate.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.directorate.name'), 'name')
                ->searchable()
                ->sortable(),
        ];
    }
}
