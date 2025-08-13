<?php

namespace App\Exports;

use App\Exports\Sheets\SchoolSheet;
use App\Models\Registration\Directorate;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SchoolExport implements WithMultipleSheets
{
    use Exportable;
    private Directorate $directorate;
    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct(Directorate $directorate)
    {
        $this->directorate = $directorate;
    }

    public function sheets(): array
    {
        $sheets[] = new SchoolSheet($this->directorate);
        return $sheets;
    }
}
