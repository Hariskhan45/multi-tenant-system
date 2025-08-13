<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum SchoolGender: int
{
    case Male = 1;
    case Female = 2;
    case Mix = 3;

    public static function fromArabic(string $arabic): ?self
    {
        $mapping = [
            'بنين' => self::Male,
            'بنات' => self::Female,
            'مختلطة' => self::Mix,
            // duplicates
            'بنون' => self::Male,
            'مختلط' => self::Mix,
        ];

        return $mapping[$arabic] ?? null; // Default to Pre if not found
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Male => 'Male',
            self::Female => 'Female',
            self::Mix => 'Mix',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }
}
