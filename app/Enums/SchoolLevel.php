<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum SchoolLevel: int
{
    case Pre = 1;
    case Primary = 2;
    case Intermediate = 3;
    case High = 4;
    case Secondary = 5;
    case Accelerated = 6;
    case Vocational = 7;
    case Art = 8;
    case Islamic = 9;

    public static function fromArabic(string $arabic): ?self
    {
        $mapping = [
            'رياض اطفال' => self::Pre,
            'ابتدائية' => self::Primary,
            'متوسطة' => self::Intermediate,
            'اعدادية' => self::High,
            'ثانوية' => self::Secondary,
            'مسرع' => self::Accelerated,
            'مهني' => self::Vocational,
            'فنون' => self::Art,
            'إسلامي' => self::Islamic,
            // duplicates
            'رياض الاطفال' => self::Pre,
            'ابتدائي' => self::Primary,
            'متوسط' => self::Intermediate,
            'اعدادي' => self::High,
            'ثانوي' => self::Secondary,
            'المسرع' => self::Accelerated,
            'تعليم مسرع' => self::Accelerated,
            'تعليم المسرع' => self::Accelerated,
            'المهني' => self::Vocational,
            'فنون' => self::Art,
            'اسلامي' => self::Islamic,
        ];

        return Arr::get($mapping, $arabic, null); // Default to Pre if not found
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Pre => 'Pre',
            self::Primary => 'Primary',
            self::Intermediate => 'Intermediate',
            self::High => 'High',
            self::Secondary => 'Secondary',
            self::Accelerated => 'Accelerated',
            self::Vocational => 'Vocational',
            self::Art => 'Art',
            self::Islamic => 'Islamic',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }
}
