<?php

namespace App\Http\Livewire\Fields;

use Filament\Forms\Components\Component;
use Illuminate\Contracts\View\View;

class RetryTranscode extends Component
{
    public static function make($name)
    {
        return new static($name);
    }

    public function render(): View
    {
        return view('learning.courses.retry-transcode');
    }
}
