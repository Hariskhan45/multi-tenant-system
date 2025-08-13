<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\Book;
use App\Models\Registration\Stage;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class BooksDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Book::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('id', 'asc');
        $this->setEmptyMessage(__('entity.book.messages.empty'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => Gate::allows('create', Book::class),
                    'createRoute' => route('books.create'),
                    'trashBtn' => Gate::allows('delete', new Book()),
                    'trashRoute' => route('books.trash')
                ]
            ],
        ]);
        $this->setTableRowUrl(function ($row) {
            if(Gate::allows('update', $row))
            {
                return route('books.edit', ['book' => $row->id]);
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
            Column::make(__('entity.book.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.book.title'), 'title')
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
                ->filter(fn (Builder $builder, $value) => $builder->where('books.stage_id', $value))
        ];
    }
}
