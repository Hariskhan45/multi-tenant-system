<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Models\Learning\AnnouncementLabel;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use App\Http\Livewire\DataTables\BaseDataTableComponent;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;


class AnnouncementLabelDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = AnnouncementLabel::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('announcement_labels.id', 'asc');
        $this->setEmptyMessage(__('entity.announcements_label.no_announcementLabels'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => Gate::allows('create', AnnouncementLabel::class),
                    'createRoute' => route('announcement-labels.create'),
                ]
            ],
        ]);
        $this->setTableRowUrl(function (AnnouncementLabel $row) {
            if (Gate::allows('update', $row)) {
                return route('announcement-labels.edit', ['announcement_label' => $row->id]);
            }
        });
    }

    public function builder(): Builder
    {
        return AnnouncementLabel::query();
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.announcements_label.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.announcements_label.title'), 'title')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.announcements_label.color'), 'color')
                ->searchable(),
        ];
    }

    public function filters(): array
    {
        return [
            SelectFilter::make(__('entity.announcements_label.title'), 'title')
                ->options(
                    AnnouncementLabel::query()
                        ->select('title')
                        ->distinct()
                        ->orderBy('title')
                        ->pluck('title', 'title')
                        ->prepend(__('entity.announcements_label.all_titles'), '') // Placeholder for "All Titles".
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('title', $value)),

            SelectFilter::make(__('entity.announcements_label.color'), 'color')
                ->options(
                    AnnouncementLabel::query()
                        ->select('color')
                        ->distinct()
                        ->orderBy('color')
                        ->pluck('color', 'color')
                        ->prepend(__('entity.announcements_label.all_colors'), '') // Placeholder for "All Colors".
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('color', $value)),
        ];
    }


}
