<?php

namespace App\Exports;

use App\Exports\Sheets\SubmissionsSheet;
use App\Models\Registration\Directorate;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SubmissionsExport implements WithMultipleSheets
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function sheets(): array
    {
        $sheets = [];
        // Get the unique directorate_ids from the query results
        $directoratesIds = (clone $this->query)->reorder()->select('directorate_id')->distinct()->orderBy('directorate_id')->pluck('directorate_id');

        // Fetch only those directorates that are in the directoratesIds collection
        $directorates = Directorate::whereIn('id', $directoratesIds)->get();

        foreach ($directorates as $directorate) {
            $sheets[] = new SubmissionsSheet((clone $this->query)->where('directorate_id', $directorate->id), $directorate->id, $directorate->name);
        }

        return $sheets;
    }
}
