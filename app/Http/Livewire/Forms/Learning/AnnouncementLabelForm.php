<?php

namespace App\Http\Livewire\Forms\Learning;

use App\Models\Learning\AnnouncementLabel;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ColorPicker;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;
use Filament\Forms\Concerns\InteractsWithForms;
use Illuminate\Validation\ValidationException;

class AnnouncementLabelForm extends Component implements HasForms
{
    use InteractsWithForms;

    public AnnouncementLabel $announcementLabel;

    public $title;
    public $color;
    public $date_created;
    public $date_updated;
    public $date_deleted;

    public function mount(AnnouncementLabel $announcementLabel = null): void
    {
        $this->announcementLabel = $announcementLabel ?? new AnnouncementLabel;
        $this->form->fill($this->announcementLabel->toArray());
    }

    protected function getFormSchema(): array
    {
        return [
            TextInput::make('title')
                ->label(__('entity.announcements_label.title'))
                ->required(),

            ColorPicker::make('color')
                ->label(__('entity.announcements_label.color'))
                ->required(),
        ];
    }

    protected function getFormModel(): AnnouncementLabel
    {
        return $this->announcementLabel;
    }

    public function submit()
    {
        try {
        $this->validate([
            'color' => ['required', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/']
        ]);
            $updateData = $this->form->getState();

            if ($this->announcementLabel->id) {
                if (!Gate::allows('update', $this->announcementLabel)) return;
                $this->announcementLabel->update($updateData);
                Notification::make()
                    ->title(__('entity.announcements_label.messages.updated'))
                    ->success()
                    ->send();
                $this->announcementLabel->refresh();
            } else {
                $this->announcementLabel = new AnnouncementLabel;
                $this->announcementLabel->fill($updateData);
                $this->announcementLabel->save();
                Notification::make()
                    ->title(__('entity.announcements_label.messages.created'))
                    ->success()
                    ->send();
            }

            return redirect()->route('announcement-labels.index');
        } catch (ValidationException $e) {
            Notification::make()
                ->title(__('entity.announcements_label.color_error'))
                ->warning()
                ->send();
        }
    }

    public function render()
    {
        return view('learning.announcement-labels.form');
    }
}
