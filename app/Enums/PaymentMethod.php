<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum PaymentMethod: int
{
    case Tabadul   = 1;
    case Jizdanik   = 2;
    case Zaincash   = 3;
    case EVoucher = 4;

    public function getLabel(): string
    {
        return match ($this) {
            self::Tabadul => __('enum.payment_method.tabadul'),
            self::Jizdanik => __('enum.payment_method.jizdanik'),
            self::Zaincash => __('enum.payment_method.zaincash'),
            self::EVoucher => __('enum.payment_method.evoucher'),
        };
    }

    public function getLogo(): string
    {
        return match ($this) {
            self::Tabadul => 'images/payment/tabadul.png',
            self::Jizdanik => 'images/payment/jizdanik.png',
            self::Zaincash => 'images/payment/zaincash.png',
            self::EVoucher => 'images/payment/evoucher.png',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($type) => [$type->value => $type->getLabel()])->toArray();
    }
}
