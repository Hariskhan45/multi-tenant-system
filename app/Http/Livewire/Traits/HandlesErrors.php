<?php

namespace App\Http\Livewire\Traits;

use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;

trait HandlesErrors
{
    protected function handleError(\Exception $e, $customMessage = null)
    {
        Log::error('Livewire Error: ' . $e->getMessage());

        $message = $customMessage ?: __('entity.general.general_error');

        // This condition checks if we are in the production environment
        if (app()->environment('production')) {
            Notification::make()
                ->title($message)
                ->warning()
                ->send();

            if (class_exists(\Livewire\Livewire::class) && \Livewire\Livewire::isLivewireRequest()) {
                return redirect()->back();
            }
        } else {
            throw $e; // rethrow the exception in non-production environments
        }
    }

    public function callMethod($method, $params = [], $captureReturnValueCallback = null)
    {
        try {
            return parent::callMethod($method, $params);
        } catch (\Exception $e) {
            $this->handleError($e);
        }
    }
}

