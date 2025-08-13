<?php

namespace App\Http\Livewire\DataTables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Registration\Admin;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;

class AdminsDataTable extends BaseDataTableComponent
{
    protected $model = Admin::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.admin.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => true,
                    'createRoute' => route('admins.create'),
                    'trashBtn' => true,
                    'trashRoute' => route('admins.trash'),
                ]
            ],
        ]);
        $this->setTableRowUrl(function ($row) {
            return route('admins.edit', ['admin' => $row->id]);
        });
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.admin.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.admin.name'), 'name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.admin.username'), 'username')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.directorate.directorate'), 'directorate.name')
                ->format(fn ($value) => $value ? $value : __('entity.directorate.all'))
                ->searchable()
                ->sortable(),

            Column::make(__('entity.role.roles'), 'id')
                ->format(fn ($_, $row) => $row->getRoleNames()->transform(function ($name) {
                    return ucfirst($name);
                })->join(', ')),
        ];
    }
}
