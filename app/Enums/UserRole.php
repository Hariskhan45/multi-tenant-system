<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum UserRole: int
{
    case PreStudent = 1;
    case Student    = 2;
    case Teacher    = 3;

    public function getLabel(): string
    {
        return match ($this) {
            self::PreStudent    => __('enum.user_role.pre_student'),
            self::Student       => __('enum.user_role.student'),
            self::Teacher       => __('enum.user_role.teacher'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PreStudent    => 'yellow',
            self::Student       => 'sky',
            self::Teacher       => 'purple',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }
}
