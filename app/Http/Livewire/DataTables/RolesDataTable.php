<?php

namespace App\Http\Livewire\DataTables;

use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;
use Spatie\Permission\Models\Role;

class RolesDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Role::class;

    protected function createRoute(): string
    {
        return route('roles.create');
    }

    public function configure(): void
    {
        parent::configure();

        $this->setEmptyMessage(__('entity.role.messages.empty'));
        $this->setAdditionalSelects([
            'roles.id as id',
        ]);
        $this->setConfigurableAreas([
            'toolbar-right-end' => 'datatable.areas.create-resource-button',
        ]);
        $this->setTableRowUrl(function ($row) {
            return route('roles.edit', ['role' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        return parent::builder()->whereNot('name', 'superadmin')->withCount('users');
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.role.name'), 'name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.admin.count'), 'id')
                ->sortable()
                ->format(fn ($_, $row) => $row->users_count),
        ];
    }
}
