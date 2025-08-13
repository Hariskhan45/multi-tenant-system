<?php

namespace App\Exports\Sheets;

use App\Enums\SubmissionStatus;
use App\Enums\SubmissionType;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromQuery;

class SubmissionsSheet extends \PhpOffice\PhpSpreadsheet\Cell\StringValueBinder implements FromQuery, WithHeadings, WithMapping, WithCustomValueBinder, ShouldAutoSize, WithEvents, WithTitle
{
    protected $directorateId;
    protected $query;
    protected $name;

    public function __construct($query, $directorateId, $name)
    {
        $this->query = $query;
        $this->directorateId = $directorateId;
        $this->name = $name;
    }

    public function query()
    {
        return $this->query
            ->where('directorate_id', $this->directorateId)
            ->leftJoin('stages', 'submissions.stage_id', '=', 'stages.id')
            ->leftJoin('users', 'submissions.user_id', '=', 'users.id')
            ->reorder()
            ->select('submissions.id as submission_id', 'users.phone as phone', 'submissions.first_name', 'submissions.second_name', 'submissions.third_name', 'submissions.last_name', 'submissions.date_created', 'submissions.type', 'submissions.status', 'stages.name as stage_name')
            ->orderBy('submissions.id');
    }

    public function headings(): array
    {
        return [
            __('entity.submission.name'),
            __('entity.submission.student_type'),
            __('entity.stage.stage'),
            __('entity.submission.sub_status'),
            __('entity.submission.phone'),
            __('entity.submission.sub_date'),
        ];
    }

    public function map($sub): array
    {
        return [
            $sub->first_name . ' ' . $sub->second_name . ' ' . $sub->third_name . ' ' . $sub->last_name,
            $sub->type->getLabel(),
            $sub->stage_name,
            $sub->status->getLabel(),
            $sub->phone,
            \Carbon\Carbon::parse($sub->date_created)->format('Y-m-d'),
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $cellRange = 'A1:F1'; // All headers
                $event->sheet->setRightToLeft(true);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF4B183');
                $event->sheet->getStyle('A:F')->getFont()->setName('Tajawal');
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setBold(true);
            },
        ];
    }

    public function title(): string
    {
        return $this->name;
    }
}
