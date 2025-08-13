<?php

namespace App\Http\Livewire\DataTables;

use App\Models\Registration\Stage;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class StagesDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Stage::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.stage.messages.empty'));
        // $this->setConfigurableAreas([
        //     'toolbar-right-end' => [
        //         'datatable.areas.manage-resource-buttons', [
        //             'createBtn' => true,
        //             'createRoute' => route('stages.create'),
        //             'trashBtn' => true,
        //             'trashRoute' => route('stages.trash'),
        //         ]
        //     ],
        // ]);
        $this->setTableRowUrl(function ($row) {
            return route('stages.edit', ['stage' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        return parent::builder();
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.stage.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.stage.name'), 'name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.stage.level'), 'level')
                ->format(fn ($value) => view('datatable.formats.badge')->with([
                    'color' => $value->getColor(),
                    'text' => $value->getLabel(),
                ]))
                ->searchable()
                ->sortable(),

            Column::make(__('entity.stage.type'), 'allowed_types')
                ->format(fn ($value) => view('datatable.formats.badge')->with([
                    'color' => $value->getColor(),
                    'text' => $value->getLabel(),
                ]))
        ];
    }
}
