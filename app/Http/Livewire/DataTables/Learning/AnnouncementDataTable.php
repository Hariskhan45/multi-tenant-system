<?php

namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\Announcement;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use App\Models\Learning\Stage;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class AnnouncementDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;

    protected $model = Announcement::class;
    public $selectedDirectorate = null;
    public $selectedStage = null;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('announcements.id', 'asc');
        $this->setEmptyMessage(__('entity.announcement.no_announcements'));
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.manage-resource-buttons', [
                    'createBtn' => Gate::allows('create', Announcement::class),
                    'createRoute' => route('announcements.create'),
                ]
            ],
        ]);
        $this->setTableRowUrl(function (Announcement $row) {
            if (Gate::allows('update', $row)) {
                return route('announcements.edit', ['announcement' => $row->id]);
            }
        });
    }

    public function builder(): Builder
    {
        $query = Announcement::query()
            ->with(['class', 'stage', 'directorate']);

        if (auth()->user()->directorate_id != null) {
            $query->where('announcements.directorate_id', auth()->user()->directorate_id);
        }

        return $query;
    }


    public function columns(): array
    {
        return [
            Column::make(__('entity.announcement.id'), 'id')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.announcement.title'), 'title')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.class.directorate'), 'directorate.name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.class.stage'), 'stage.name')
                ->searchable()
                ->sortable(),

            Column::make(__('entity.class.name'), 'class.name')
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
                        ->CurrentUser()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($dir) => $dir->name)
                        ->prepend(__('entity.directorate.all'), '')
                        ->toArray()
                )
                ->filter(function (Builder $builder, $value) {
                    $this->selectedDirectorate = $value;
                    return $builder->where('announcements.directorate_id', $value);
                }),

            SelectFilter::make(__('entity.stage.stage'), 'stage')
                ->options(
                    Stage::query()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($stage) => $stage->name)
                        ->prepend(__('entity.stage.all'), '')
                        ->toArray()
                )
                ->filter(function (Builder $builder, $value) {
                    $this->selectedStage = $value;
                    return $builder->where('announcements.stage_id', $value);
                }),

            SelectFilter::make(__('entity.class.class'), 'class')
                ->options(
                    EClass::query()
                        ->when($this->selectedDirectorate, function ($query) {
                            $query->where('directorate_id', $this->selectedDirectorate);
                        })
                        ->when($this->selectedStage, function ($query) {
                            $query->where('stage_id', $this->selectedStage);
                        })
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($class) => $class->name)
                        ->prepend(__('entity.class.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('announcements.class_id', $value)),
        ];
    }

}
