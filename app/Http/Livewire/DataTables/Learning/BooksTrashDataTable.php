<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Models\Learning\Book;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BooksTrashDataTable extends BooksDataTable
{
    use AuthorizesRequests;

    public function builder(): Builder
    {
        return Book::query()->onlyTrashed();
    }

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'listBtn' => true,
                    'listRoute' => route('books.index'),
                ]
            ],
        ]);

        $this->setTableRowUrl(function ($row) {
            return false;
        });
    }

    public function columns(): array
    {
        $columns = parent::columns();
        array_push(
            $columns,
            Column::make(__('global.actions.restore'), 'id')
                ->format(fn ($id) => view('datatable.actions.restore')->with(['route' => route('books.restore', $id)]))
        );
        return $columns;
    }
}
