<?php

namespace App\Enums;

enum StageLevel: int
{
    case Primary        = 1;
    case Intermediate   = 2;
    case Science        = 3;
    case Literature     = 4;
    case Vocational     = 5;

    public function getLabel(): string
    {
        return match ($this) {
            self::Primary        => __('enum.stage_level.primary'),
            self::Intermediate   => __('enum.stage_level.intermediate'),
            self::Science        => __('enum.stage_level.science'),
            self::Literature     => __('enum.stage_level.literature'),
            self::Vocational     => __('enum.stage_level.vocational'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Primary        => 'pink',
            self::Intermediate   => 'sky',
            self::Science        => 'orange',
            self::Literature     => 'yellow',
            self::Vocational     => 'purple',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($level) => [$level->value => $level->getLabel()])->toArray();
    }
}
