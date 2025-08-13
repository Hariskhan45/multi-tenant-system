<?php

namespace App\Http\Livewire\Traits;

trait InteractsWithModal
{
    public function modalKey(): string
    {
        return class_basename(self::class);
    }

    public function closeModal(): void
    {
        $this->emit("close:{$this->modalKey()}");
    }

    public function openModal(): void
    {
        $this->emit("open:{$this->modalKey()}");
    }
}
