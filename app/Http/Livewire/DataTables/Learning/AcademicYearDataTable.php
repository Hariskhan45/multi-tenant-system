<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\AcademicYear;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AcademicYearDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = AcademicYear::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.academic_year.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => true,
                    'createRoute' => route('academicYears.create'),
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
            Column::make(__('entity.academic_year.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.academic_year.year'), 'year')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.academic_year.active'), 'active')
                ->sortable(),
        ];
    }
}
