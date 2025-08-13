<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum PaymentStatus: int
{
    case Pending    = 1;
    case Done       = 2;
    case Failed     = 3;


    public function getLabel(): string
    {
        return match ($this) {
            self::Pending   => __('enum.payment_status.pending'),
            self::Done      => __('enum.payment_status.done'),
            self::Failed    => __('enum.payment_status.failed'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending   => 'yellow',
            self::Done      => 'green',
            self::Failed    => 'red',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($status) => [$status->value => $status->getLabel()])->toArray();
    }
}
