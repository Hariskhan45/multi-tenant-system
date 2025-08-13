<?php

namespace App\Http\Livewire\Forms\Learning;

use App\Models\Learning\Announcement;
use App\Models\Learning\Stage;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Concerns\InteractsWithForms;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

class AnnouncementForm extends Component implements HasForms
{

    use InteractsWithForms;

    public Announcement $announcement;

    public $title;
    public $description;
    public $cover_path;
    public $attachment_path;
    public $class_id;
    public $stage_id;
    public $directorate_id;
    public $teacher_only;
    public $admin_only;
    public $admin_id;
    public $date_created;
    public $date_updated;


    public function mount(Announcement $announcement = null): void
    {
        $this->announcement = $announcement ?? new Announcement;
        $this->form->fill($this->announcement->toArray());
    }


    protected function getFormSchema(): array
    {
        $schema = [
            TextInput::make('title')
                ->label(__('entity.announcement.title'))
                ->required(),

            Textarea::make('description')
                ->label(__('entity.announcement.description'))
                ->rows(10)
                ->cols(20)
                ->required(),

            FileUpload::make('cover_path')
                ->label(__('entity.announcement.cover_photo'))
                ->disk('learning')
                ->directory('announcements/' . $this->announcement->id)
                ->image()
                ->nullable()
                ->hidden(fn () => $this->announcement->id == null),

            FileUpload::make('attachment_path')
                ->label(__('entity.announcement.attachment'))
                ->disk('learning')
                ->directory('announcements/' . $this->announcement->id)
                ->nullable()
                ->hidden(fn () => $this->announcement->id == null),

            Select::make('directorate_id')
                ->label(__('entity.directorate.directorate'))
                ->options(Directorate::CurrentUser()->get()->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn (callable $set) => $set('class_id', null))
                ->hidden(fn () => $this->admin_only),

            Select::make('stage_id')
                ->label(__('entity.stage.stage'))
                ->options(Stage::all()->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn (callable $set) => $set('class_id', null))
                ->hidden(fn () => $this->admin_only),

            Select::make('class_id')
                ->label(__('entity.class.class'))
                ->options(function (callable $get) {
                    if ($get('stage_id') && $get('directorate_id')) {
                        return EClass::where('stage_id', $get('stage_id'))
                                     ->where('directorate_id', $get('directorate_id'))
                                     ->get()
                                     ->pluck('name', 'id');
                    } else {
                        if ($this->announcement->id) {
                            return EClass::where('stage_id', $this->announcement->stage_id)
                                         ->where('directorate_id', $this->announcement->directorate_id)
                                         ->get()
                                         ->pluck('name', 'id');
                        }
                        return [];
                    }
                })
                ->hidden(fn () => $this->admin_only),

            Toggle::make('teacher_only')
                ->label(__('entity.announcement.teacher_only')),

            Toggle::make('admin_only')
                ->label(__('entity.announcement.admin_only')),
        ];

        return $schema;
    }

    protected function getFormModel(): Announcement
    {
        return $this->announcement;
    }


    public function submit()
    {
        try {
            $updateData = $this->form->getState();

            if ($this->announcement->id) {

                if (!Gate::allows('update', $this->announcement)) return;

                if (!$this->admin_only) {
                    if (empty($this->directorate_id)) $updateData['directorate_id'] = null;
                    if (empty($this->stage_id)) $updateData['stage_id'] = null;
                    if (empty($this->class_id)) $updateData['class_id'] = null;
                }

                $oldCoverPath       = $this->announcement->cover_path;
                $oldAttachmentPath  = $this->announcement->attachment_path;

                $newCoverPath       = $updateData['cover_path'] ?? null;
                $newAttachmentPath  = $updateData['attachment_path'] ?? null;

                if ($oldCoverPath && $newCoverPath !== $oldCoverPath) {
                    Storage::disk('learning')->delete($oldCoverPath);
                }

                if ($oldAttachmentPath && $newAttachmentPath !== $oldAttachmentPath) {
                    Storage::disk('learning')->delete($oldAttachmentPath);
                }

                $this->announcement->update($updateData);
                Notification::make()
                    ->title(__('entity.announcement.messages.updated'))
                    ->success()
                    ->send();
                $this->announcement->refresh();
            } else {
                $this->announcement = new Announcement;
                $this->announcement->fill($updateData);
                $this->announcement->save();

                Notification::make()
                    ->title(__('entity.announcement.messages.created'))
                    ->success()
                    ->send();
            }

            return redirect()->route('announcements.index');

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            Notification::make()
                ->title(__('entity.general.general_error'))
                ->warning()
                ->send();

            return;
        }
    }

    public function render()
    {
        return view('learning.announcements.form');
    }
}
