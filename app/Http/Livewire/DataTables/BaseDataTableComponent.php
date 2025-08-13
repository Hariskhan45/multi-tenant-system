<?php

namespace App\Http\Livewire\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

abstract class BaseDataTableComponent extends DataTableComponent
{
    public function configure(): void
    {
        $this->setPrimaryKey('id');

        $this->setPerPageAccepted([20, 40, 60, 80, 100]);
        $this->setPerPage(20);
        $this->setSearchDebounce(1000);
        $this->setFilterLayoutSlideDown();
        $this->setTheadAttributes([
            'default' => false,
            'class' => 'bg-gray-100',
        ]);
        $this->setTrAttributes(function ($row, $index) {
            return [
                'default' => false,
                'class' => 'hover:bg-gray-50'
            ];
        });
    }

    public function applySearch(): Builder
    {
        if ($this->searchIsEnabled() && $this->hasSearch()) {
            $searchableColumns = $this->getSearchableColumns();

            if ($searchableColumns->count()) {
                $this->setBuilder($this->getBuilder()->where(function ($query) use ($searchableColumns) {
                    foreach ($searchableColumns as $index => $column) {
                        if ($column->hasSearchCallback()) {
                            ($column->getSearchCallback())($query, $this->getSearch());
                        } else {
                            $query->{$index === 0 ? 'where' : 'orWhere'}($column->getColumn(), 'ILIKE', '%' . $this->getSearch() . '%');
                        }
                    }
                }));
            }
        }

        return $this->getBuilder();
    }
}
