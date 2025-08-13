<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum SchoolType: int
{
    case Governmental   = 1;
    case Private   = 2;


    public static function fromArabic(string $arabic): ?self
    {
        $mapping = [
            'حكومي' => self::Governmental,
            'حكومية' => self::Governmental,
            'أهلي' => self::Private,
        ];

        return Arr::get($mapping, $arabic, null); // Default to Pre if not found
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Governmental => __('enum.school_type.governmental'),
            self::Private => __('enum.school_type.private'),
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }
}
