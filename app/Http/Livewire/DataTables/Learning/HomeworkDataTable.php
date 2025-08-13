<?php
namespace App\Http\Livewire\DataTables\Learning;

use App\Http\Livewire\DataTables\BaseDataTableComponent;
use App\Models\Learning\HomeWork;
use App\Models\Learning\EClass;
use App\Models\Learning\Subject;
use App\Models\Registration\Stage;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class HomeworkDataTable extends BaseDataTableComponent
{
    use AuthorizesRequests;
    protected $model = HomeWork::class;

    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('homeworks.id', 'asc');
        $this->setEmptyMessage(__('entity.homeWorks.messages.empty'));
        $this->setTableRowUrl(function ($row) {
            return route('homeWorks.show', ['homeWork' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        $query = HomeWork::query()->with(['class', 'subject', 'teacher'])
                                ->withCount('homeWorkSubmissions');

        if (auth()->user()->directorate_id != null) {
            $query->whereHas('class', function ($subQuery) {
                $subQuery->where('directorate_id', auth()->user()->directorate_id);
            });
        }

        return $query;
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.homeWorks.id'), 'id')
                ->searchable()
                ->sortable(),
            Column::make(__('entity.homeWorks.title'), 'title')
                ->sortable()
                ->searchable(),
            Column::make(__('entity.class.name'), 'class.name')
                ->sortable()
                ->searchable(),
            Column::make(__('entity.subject.name'), 'subject.name')
                ->sortable()
                ->searchable(),
            Column::make(__('entity.teacher.name'), 'teacher.name')
                ->sortable()
                ->searchable(),
            Column::make(__('entity.submission.submissions'), 'id')
                ->sortable()
                ->format(fn ($_, $row) => $row->home_work_submissions_count)
        ];
    }


    public function filters(): array
    {
        return [
            SelectFilter::make(__('entity.class.class'), 'class_id')
                ->options(
                    EClass::query()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($class) => $class->name)
                        ->prepend(__('entity.class.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('homeworks.class_id', $value)),

            SelectFilter::make(__('entity.subject.subject'), 'subject_id')
                ->options(
                    Subject::query()
                        ->select('id', 'name')
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn ($subject) => $subject->name)
                        ->prepend(__('entity.subject.all'), '')
                        ->toArray()
                )
                ->filter(fn (Builder $builder, $value) => $builder->where('homeworks.subject_id', $value)),

                SelectFilter::make(__('entity.stage.stage'), 'stage_id')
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
                ->filter(fn (Builder $builder, $value) =>
                    $builder->whereHas('subject', function ($query) use ($value) {
                        $query->where('stage_id', $value);
                    })
                ),
        ];
    }
}
