<?php

namespace App\Http\Livewire\DataTables;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SubmissionStatus;
use App\Enums\SubmissionType;
use App\Models\Registration\Directorate;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Registration\Submission;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class SubmissionsDataTable extends BaseDataTableComponent
{
    protected $model = Submission::class;
    protected $selectedPaymentMethod = null;
    public function configure(): void
    {
        parent::configure();

        $this->setDefaultSort('date_created', 'desc');
        $this->setAdditionalSelects([
            'submissions.id',
            'first_name',
            'second_name',
            'third_name',
            'last_name',
        ]);

        $this->setTableRowUrl(function ($row) {
            return route('submissions.show', ['submission' => $row->id]);
        });
    }

    public function builder(): Builder
    {
        $query = parent::builder();

        if (auth()->user()->directorate_id != null) {
            $query->where('directorate_id', auth()->user()->directorate_id);
        }

        return $query;
    }

    public function columns(): array
    {
        return [
            Column::make(__('entity.submission.name'), 'first_name')
                ->format(
                    function ($value, $row, Column $column) {
                        return $row->getFullName();
                    }
                )
                ->searchable(function (Builder $query, $searchTerm) {
                   return $query->searchFullName($searchTerm);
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

            Column::make(__('entity.submission.status'), 'status')
                ->format(fn ($value) => view('datatable.formats.status')->with(['status' => $value]))
                ->sortable(),

            Column::make(__('entity.directorate.directorate'), 'directorate.name')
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
}
