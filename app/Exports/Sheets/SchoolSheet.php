<?php

namespace App\Exports\Sheets;

use App\Models\Registration\Directorate;
use App\Models\Registration\Group;
use App\Models\Registration\School;
use App\Models\Registration\Submission;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromQuery;

class SchoolSheet extends \PhpOffice\PhpSpreadsheet\Cell\StringValueBinder implements FromQuery, WithHeadings, WithMapping, WithCustomValueBinder, ShouldAutoSize, WithEvents, WithTitle
{
    private $directorate;


    public function __construct(?Directorate $directorate)
    {
        $this->directorate = $directorate;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function query()
    {
        $result = School::query()->where('directorate_id', $this->directorate->id);
        return $result;
    }

    public function headings(): array
    {
        return [
            'اسم المدرسة',
            'رمز المدرسة',
        ];
    }

    public function map($sub): array
    {
        return [
            $sub->name,
            $sub->code,
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $cellRange = 'A1:B1';
                $event->sheet->setRightToLeft(true);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF4B183');
                $event->sheet->getStyle('A:B')->getFont()->setName('Tajawal');
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setBold(true);
            },
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->directorate->name;
    }
}
