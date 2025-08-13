<?php

namespace App\Http\Livewire\Fields;

use Closure;
use Filament\Forms\Components\Component;

class UnitButton extends Component
{
    public $route = '#';
    public $target = '_self';

    protected string $view = 'learning.courses.unit-details';

    public static function make($name = null): static
    {
        return new static($name);
    }

    public function route(string | Closure $route = '#'): static
    {
        $this->route = $route;

        return $this;
    }

    public function target(string $target = '_self'): static
    {
        $this->target = $target;

        return $this;
    }

    public function getRoute(): string
    {
        return $this->evaluate($this->route);
    }

    public function getTarget(): string
    {
        return $this->target;
    }
}
