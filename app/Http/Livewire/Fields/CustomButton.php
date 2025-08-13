<?php

namespace App\Http\Livewire\Fields;

use Filament\Forms\Components\Component;
use Illuminate\Contracts\View\View;

class CustomButton extends Component
{
    public $route;
    public $openInNewTab = false;  // New property to store whether the link should open in a new tab

    // Static factory method to create an instance of CustomButton
    public static function make($name)
    {
        return new static($name);
    }

    // New method to set $openInNewTab to true
    public function openUrlInNewTab()
    {
        $this->openInNewTab = true;
        return $this;
    }

    public function route($route)
    {
        $this->route = $route;
        return $this;
    }

    public function render(): View
    {
        return view('learning.courses.custom-button', [
            'route' => $this->route,
            'openInNewTab' => $this->openInNewTab  // Pass the property to the view
        ]);
    }
}

