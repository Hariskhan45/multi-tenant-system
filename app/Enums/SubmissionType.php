<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum SubmissionType: int
{
    case HomeSchooler   = 1;
    case Retrograduate  = 2;

    public function getLabel(): string
    {
        return match ($this) {
            self::HomeSchooler => __('enum.submission_type.home_schooler'),
            self::Retrograduate => __('enum.submission_type.retrograduate'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::HomeSchooler => 'indigo',
            self::Retrograduate => 'yellow',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }
}
