<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum AllowedType: int
{
    case None           = 0;
    case HomeSchooler   = 1;
    case Retrograduate  = 2;
    case All            = 3;

    public function getLabel(): string
    {
        return match ($this) {
            self::None => __('enum.allowed_type.none'),
            self::HomeSchooler => __('enum.allowed_type.home_schooler'),
            self::Retrograduate => __('enum.allowed_type.retrograduate'),
            self::All => __('enum.allowed_type.all'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::None => 'red',
            self::HomeSchooler => 'indigo',
            self::Retrograduate => 'yellow',
            self::All => 'green',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }
}
