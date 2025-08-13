<?php

namespace App\Http\Livewire\Forms\Learning;

use App\Models\Learning\Event;
use App\Models\Learning\Stage;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Notifications\Notification;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;
use Filament\Forms\Concerns\InteractsWithForms;
use Illuminate\Support\Facades\Log;

class EventForm extends Component implements HasForms
{

    use InteractsWithForms;

    public Event $event;

    public $title;
    public $description;
    public $start_date;
    public $end_date;
    public $class_id;
    public $stage_id;
    public $directorate_id;
    public $admin_id;

    public function mount(Event $event = null): void
    {
        $this->event = $event ?? new Event;
        $this->form->fill($this->event->toArray());
    }

    protected function getFormSchema(): array
    {
        $schema = [
            TextInput::make('title')
                ->label(__('entity.event.title'))
                ->required(),

            Textarea::make('description')
                ->label(__('entity.event.description'))
                ->rows(10)
                ->cols(20)
                ->required(),

            DateTimePicker::make('start_date')
                ->label(__('entity.event.start_date'))
                ->required(),

            DateTimePicker::make('end_date')
                ->label(__('entity.event.end_date'))
                ->required(),

            Select::make('directorate_id')
                ->label(__('entity.directorate.directorate'))
                ->options(Directorate::CurrentUser()->get()->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn (callable $set) => $set('class_id', null)),

            Select::make('stage_id')
                ->label(__('entity.stage.stage'))
                ->options(Stage::all()->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn (callable $set) => $set('class_id', null)),

            Select::make('class_id')
                ->label(__('entity.class.class'))
                ->options(function (callable $get) {
                    if ($get('stage_id') && $get('directorate_id')) {
                        return EClass::where('stage_id', $get('stage_id'))
                                     ->where('directorate_id', $get('directorate_id'))
                                     ->get()
                                     ->pluck('name', 'id');
                    } else {
                        if ($this->event->id) {
                            return EClass::where('stage_id', $this->event->stage_id)
                                         ->where('directorate_id', $this->event->directorate_id)
                                         ->get()
                                         ->pluck('name', 'id');
                        }
                        return [];
                    }
                }),
        ];

        return $schema;
    }

    protected function getFormModel(): Event
    {
        return $this->event;
    }

    public function submit()
    {
        try {
            $updateData = $this->form->getState();

            if ($this->event->id) {
                if (!Gate::allows('update', $this->event)) {
                    Notification::make()
                                ->title(__('entity.event.error'))
                                ->body(__('entity.event.messages.unauthorized_update'))
                                ->danger()
                                ->duration(5000)
                                ->send();
                    return;
                };

                $this->event->update($updateData);
                Notification::make()
                            ->title(__('entity.event.messages.updated'))
                            ->success()
                            ->duration(5000)
                            ->send();
                $this->event->refresh();
            } else {
                $this->event = new Event;
                $this->event->fill($updateData);
                $this->event->save();

                Notification::make()
                            ->title(__('entity.event.messages.created'))
                            ->success()
                            ->duration(5000)
                            ->send();
            }

            return redirect()->route('events.index');

        } catch (\Exception $e) {
            Log::error($e->getMessage());

            Notification::make()
                        ->title(__('entity.general.general_error'))
                        ->warning()
                        ->duration(5000)
                        ->send();

            return;
        }
    }

    public function render()
    {
        return view('learning.events.form');
    }
}
