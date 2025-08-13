<?php

namespace App\Enums;


enum Gender: int
{
    case NotSet = 0;
    case Male = 1;
    case Female = 2;


    public function getLabel($value = null): string
    {
        return match ($this) {
            self::NotSet  => __('enum.gender.notset', [], $value),
            self::Male  => __('enum.gender.male', [], $value),
            self::Female    => __('enum.gender.female', [], $value),
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }

}
