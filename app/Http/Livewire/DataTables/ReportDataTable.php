<?php

namespace App\Http\Livewire\DataTables;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SubmissionStatus;
use App\Enums\SubmissionType;
use App\Exports\SubmissionsExport;
use App\Models\Registration\Directorate;
use App\Models\Registration\Stage;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Registration\Submission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class ReportDataTable extends BaseDataTableComponent
{
    protected $model = Submission::class;
    protected $statistics = [];
    protected $selectedPaymentMethod = null;
    public function configure(): void
    {
        parent::configure();

        $this->setFilterSlideDownDefaultStatusEnabled();
        $this->setDefaultSort('date_created', 'desc');
        $this->setAdditionalSelects([
            'submissions.id',
            'first_name',
            'second_name',
            'third_name',
            'last_name',
        ]);
        $this->setDefaultSort('date_created', 'asc');
        $this->setTableRowUrl(function ($row) {
            return route('submissions.show', ['submission' => $row->id]);
        });
    }

    public function postQuery(Builder $builder): Builder
    {
        // Cloning the query builder
        $clonedBuilder = clone $builder;

        $counts = $clonedBuilder->reorder()
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        //$showExportButton = ($counts->sum('count') > 0) && $this->hasAppliedFiltersWithValues();
        $showExportButton = $counts->sum('count') > 0;
        // Configuring the 'statistics' section
        $this->setConfigurableAreas([
            'toolbar-right-end' => [
                'datatable.areas.export-resource-button', [
                    'showExportButton' => $showExportButton,
                ]
            ],
            'after-toolbar' => [
                'datatable.areas.report-statistics', [
                    'statistics' => [
                        'total' => $counts->sum('count'),
                        'pending' => $counts->filter(function ($item) {
                            return $item['status'] == SubmissionStatus::PendingApproval;
                        })->sum('count'),
                        'change_request' => $counts->filter(function ($item) {
                            return ($item['status'] == SubmissionStatus::ChangeRequest);
                        })->sum('count'),
                        'approved' => $counts->filter(function ($item) {
                            return ($item['status'] == SubmissionStatus::Approved);
                        })->sum('count'),
                        'rejected' => $counts->filter(function ($item) {
                            return ($item['status'] == SubmissionStatus::Rejected);
                        })->sum('count'),
                    ],
                ]
            ],
        ]);

        // Returning the original builder
        return $builder;
    }

    public function builder(): Builder
    {
        $query = parent::builder();

        if (auth()->user()->directorate_id != null) {
            $query->where('directorate_id', auth()->user()->directorate_id);
        }

        return $this->postQuery($query);
    }

    public function columns(): array
    {
        $columns = [
            Column::make(__('entity.submission.name'), 'first_name')
                ->format(
                    function ($value, $row, Column $column) {
                        return $row->getFullName();
                    }
                )
                ->searchable(function (Builder $query, $searchTerm) {
                    //MySQL : whereRaw('CONCAT(first_name, " ", second_name, " ", third_name, " ", last_name) LIKE ?', ["%{$searchTerm}%"])
                    return $query->whereRaw('first_name || \' \' || second_name || \' \' || third_name || \' \' || last_name ILIKE ?', ["%{$searchTerm}%"]);
                })
                ->sortable(function (Builder $query, string $direction) {
                    return $query->orderBy('first_name', $direction)
                        ->orderBy('second_name', $direction)
                        ->orderBy('third_name', $direction)
                        ->orderBy('last_name', $direction)
                        ->orderBy('date_created');
                }),

            Column::make(__('entity.submission.type'), 'type')
                ->format(fn ($value) => view('datatable.formats.type')->with(['type' => $value]))
                ->sortable(),

            Column::make(__('entity.stage.stage'), 'stage.name')
                ->sortable(),

            Column::make(__('entity.submission.status'), 'status')
                ->format(fn ($value) => view('datatable.formats.status')->with(['status' => $value]))
                ->sortable(),

            Column::make(__('entity.submission.phone'), 'user.phone')
                ->searchable()
                ->sortable()
                ->format(fn ($value) => view('datatable.formats.phone')->with(['phone' => $value])),
            Column::make(__('entity.submission.date'), 'date_created')
                ->format(fn ($value) => $value->format('Y-m-d H:i'))
                ->sortable(),

            Column::make(__('entity.submission.date_updated'), 'date_updated')
                ->format(fn ($value) => $value->format('Y-m-d H:i'))
                ->sortable(),
        ];

        if (auth()->user()->directorate_id == null) {
            array_splice(
                $columns,
                2,
                0,
                [Column::make(__('entity.directorate.directorate'), 'directorate.name')->sortable()]
            );
        }

        return $columns;
    }

    public function filters(): array
    {
        $paymentOptions = PaymentMethod::getFilterableOptions();
        $paymentStatuses = PaymentStatus::getFilterableOptions();

        // Prepend the "All" option
        $paymentOptions = ['' => __('home.all')] + $paymentOptions;
        $paymentStatuses = ['' => __('home.all')] + $paymentStatuses;

        $filters = [
            MultiSelectFilter::make(__('entity.submission.type'), 'type')
                ->options(SubmissionType::getFilterableOptions())
                ->filter(fn (Builder $builder, $value) => $builder->whereIn('submissions.type', $value)),

            MultiSelectFilter::make(__('entity.submission.status'), 'status')
                ->options(SubmissionStatus::getFilterableOptions())
                ->filter(fn (Builder $builder, $value) => $builder->whereIn('submissions.status', $value)),

            SelectFilter::make(__('entity.stage.stage'), 'stage')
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
                ->filter(fn (Builder $builder, $value) => $builder->where('stage_id', $value)),
            SelectFilter::make(__('entity.payment.method'), 'method')
                ->options($paymentOptions)
                ->filter(function (Builder $builder, $value) {
                    if ($value) {
                        $this->selectedPaymentMethod = $value; // Stores the selected payment method
                        return $builder->whereHas('payments', function ($query) use ($value) {
                            $query->where('method', $value);
                        });
                    }
                }),

            SelectFilter::make(__('entity.payment.payment_status'), 'payment_status')
                ->options($paymentStatuses)
                ->filter(function (Builder $builder, $value) {
                    if ($value) {
                        return $builder->whereHas('payments', function ($query) use ($value) {
                            $query->where('status', $value);
                            if ($this->selectedPaymentMethod) {
                                $query->where('method', $this->selectedPaymentMethod);
                            }
                        });
                    }
                }),

            DateFilter::make(__('entity.submission.from_date'), 'from')
                ->filter(fn (Builder $builder, $value) => $builder->whereDate('submissions.date_created', '>=', $value)),

            DateFilter::make(__('entity.submission.to_date'), 'to')
                ->filter(fn (Builder $builder, $value) => $builder->whereDate('submissions.date_created', '<=', $value)),
        ];

        if (auth()->user()->directorate_id == null) {
            array_splice(
                $filters,
                2,
                0,
                [SelectFilter::make(__('entity.directorate.directorate'), 'dir')
                    ->options(
                        Directorate::query()
                            ->select('id', 'name')
                            ->orderBy('name')
                            ->get()
                            ->keyBy('id')
                            ->map(fn ($dir) => $dir->name)
                            ->prepend(__('entity.directorate.all'), '')
                            ->toArray()
                    )
                    ->filter(fn (Builder $builder, $value) => $builder->where('directorate_id', $value))]
            );
        }

        return $filters;
    }

    public function applyFilters(): Builder
    {
        return $this->postQuery(parent::applyFilters());
    }

    public function exportSelected()
    {
        $filters = $this->getAppliedFiltersWithValues(); // Retrieve applied filters
        $fileName = 'submissions';

        foreach ($filters as $key => $value) {
            if (is_array($value)) {
                $value = implode('-', $value);
            }
            $fileName .= '_' . $key . '(' . $value . ')';
        }

        $fileName .=  '.xlsx';
        return Excel::download(new SubmissionsExport($this->applyFilters()), $fileName);
    }
}
