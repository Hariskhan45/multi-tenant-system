<?php

namespace App\Imports;

use App\Enums\SchoolGender;
use App\Enums\SchoolLevel;
use App\Enums\SchoolType;
use App\Models\Registration\Directorate;
use App\Models\Registration\School;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithStartRow;


class SchoolImport implements ToModel, WithValidation, WithStartRow
{
    private $rows = 0;

    public function startRow(): int
    {
        return 2;
    }

    private Directorate $directorate;
    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct(Directorate $directorate)
    {
        $this->directorate = $directorate;
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $code = trim($row[0]);
        if($code === null || $code === '' || !is_numeric($code)) {
            return null;
        }

        $directorate = $this->directorate;

        $level = SchoolLevel::fromArabic(trim($row[4]));

        $gender = SchoolGender::fromArabic(trim($row[5]));
        $type = SchoolType::fromArabic(trim($row[6]));

        ++$this->rows;
        //'code'              => '1' . sprintf( "%02d", $governorate->id) . sprintf( "%03d", $directorate->id) . str_pad(rand(0, pow(10, 5)-1), 5, '0', STR_PAD_LEFT),
        //'code'              => '1' . sprintf( "%02d", $governorate->id) . sprintf( "%03d", $directorate->id) . sprintf( "%05d", ($this->lastSchool + $this->rows + 11111)),
        return new School([
            'code'              => $code,
            'name'              => trim($row[1]),
            'directorate_id'    => $directorate->id,
            'level'             => $level,
            'gender'            => $gender,
            'type'              => $type,
            'district'          => trim($row[7]),
            'subdistrict'      => trim($row[8]),
        ]);
    }

    public function rules(): array
    {
        return [
            '0' => ['required', 'numeric', 'unique:schools,code'],
            '1' => ['required', 'string', 'max:150'],
            '3' => ['required', 'string', 'max:150'],
        ];
    }

    public function customValidationAttributes()
    {
        return [
            '0' => 'الرقم الاحصائي',
            '1' => 'اسم المدرسة',
            '3' => 'المديرية العامة',
        ];
    }

}
