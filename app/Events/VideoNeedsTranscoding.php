<?php

namespace App\Events;

use App\Models\Learning\Unit;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class VideoNeedsTranscoding
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $unit;

    public function __construct(Unit $unit)
    {
        $this->unit = $unit;
    }
}

