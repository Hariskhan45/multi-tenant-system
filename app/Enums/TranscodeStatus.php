<?php

namespace App\Enums;

enum TranscodeStatus: int
{
    case None           = 0;
    case Pending        = 1;
    case Transcoding    = 2;
    case Completed      = 3;
    case Failed         = 4;


    public function getLabel(): string
    {
        return match ($this) {
            self::None          => __('enum.transcode_status.none'),
            self::Pending       => __('enum.transcode_status.pending'),
            self::Transcoding   => __('enum.transcode_status.transcoding'),
            self::Completed     => __('enum.transcode_status.completed'),
            self::Failed        => __('enum.transcode_status.failed'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::None          => 'orange',
            self::Pending       => 'yellow',
            self::Transcoding   => 'blue',
            self::Completed     => 'green',
            self::Failed        => 'red',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($status) => [$status->value => $status->getLabel()])->toArray();
    }
}
