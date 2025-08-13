<?php

namespace App\Http\Livewire\Fields;

use App\Enums\TranscodeStatus;
use Closure;
use Filament\Forms\Components\Component;

class UnitStatus extends Component
{
    protected string | Closure | null $status = null;
    public TranscodeStatus $transStatus = TranscodeStatus::None;

    protected string $view = 'learning.courses.unit-status';

    public static function make($name = null): static
    {
        return new static($name);
    }

    public function status(string | Closure | null $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getStatus(): TranscodeStatus
    {
        $status = (int) $this->evaluate($this->status);

        if ($status && $status > 0 && $status <= 4) {
            return TranscodeStatus::from($status);
        }

        return TranscodeStatus::None;
    }
}
