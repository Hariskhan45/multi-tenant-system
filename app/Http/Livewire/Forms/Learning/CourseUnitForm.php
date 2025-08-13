<?php

namespace App\Http\Livewire\Forms\Learning;

use App\Http\Livewire\Fields\ForseDeleteRepeater;
use App\Http\Livewire\Fields\UnitStatus;
use App\Models\Learning\Course;
use App\Models\Learning\Unit;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use App\Http\Livewire\Fields\CustomButton;
use App\Http\Livewire\Fields\RetryTranscode;


class CourseUnitForm extends Component implements HasForms
{
    use InteractsWithForms;
    public Unit $unit;
    public Course $course;
    public $video_path_display;

    public $title;
    public $description;
    public $video_path;
    public $transcode_status;
    public $publish_date;
    public $attachments;


    public function mount(Unit $unit, Course $course): void
    {
        $this->unit = $unit;
        $this->course = $course;
        $this->form->fill($this->unit->toArray());
        $this->video_path_display = $this->unit->video_path;
    }

    protected function getFormSchema(): array
    {
        $schema = [
            TextInput::make('title')
                ->label(__('entity.course.section.unit.title'))
                ->required(),

            Textarea::make('description')
                ->label(__('entity.course.section.unit.description'))
                ->rows(10)
                ->cols(20)
                ->nullable(),

            TextInput::make('video_path_display')
                ->label(__('entity.course.section.unit.video_path'))
                ->disabled()
                ->extraAttributes(['class' => 'ltr']),

            CustomButton::make('video_path')
                ->label(__('entity.course.pages.upload_video'))
                ->route(route('video.upload', ['course' => $this->course->id, 'unit' => $this->unit->id]))
                ->openUrlInNewTab(),

            Hidden::make('transcode_status')->reactive(),

            UnitStatus::make('status')
                ->label(__('entity.course.section.unit.status'))
                ->reactive()
                ->status(fn (callable $get) => $get('transcode_status')),

            $this->shouldShowRetryButton() ?
                RetryTranscode::make('retry_transcoding')
                ->label(__('entity.course.retry_transcoding')) : null,

            TextInput::make('duration')
                ->label(__('entity.course.section.unit.duration'))
                ->disabled()
                ->extraAttributes(['class' => 'ltr'])
                ->hidden(fn (callable $get) => $get('transcode_status') != '3'),

            TextInput::make('m3u8_url')
                ->label(__('entity.course.section.unit.m3u8_url'))
                ->disabled()
                ->extraAttributes(['class' => 'ltr'])
                ->hidden(fn (callable $get) => $get('transcode_status') != '3'),

            Textarea::make('encoded_urls')
                ->label(__('entity.course.section.unit.encoded_urls'))
                ->disabled()
                ->extraAttributes(['class' => 'ltr'])
                ->hidden(fn (callable $get) => $get('transcode_status') != '3'),

            DateTimePicker::make('publish_date')
                ->label(__('entity.course.section.unit.publish_date'))
                ->default(now())
                ->firstDayOfWeek(6)
                ->withoutSeconds()
                ->required(),

            // Unit Attachments Repeater
            ForseDeleteRepeater::make('attachments')
                ->label(__('entity.course.section.unit.attachment.attachments'))
                ->relationship()
                ->schema([
                    Hidden::make('id'),
                    TextInput::make('title')
                        ->label(__('entity.course.section.unit.attachment.title'))
                        ->required(),

                    FileUpload::make('file_path')
                        ->label(__('entity.course.section.unit.attachment.file_path'))
                        ->disk('learning')
                        ->directory('courses/' . $this->course->id . '/units/' . $this->unit->id . '/attachments')
                        ->acceptedFileTypes([
                            'image/*', 'video/*',
                            'application/pdf', 'text/*',
                            'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                            'application/zip', 'application/vnd.rar'
                        ])
                        ->visibility('private')
                        ->required(),
                ])
                ->createItemButtonLabel(__('entity.course.section.unit.attachment.add_attachment'))
                ->collapsible()
                //->collapsed()
                ->reactive()
                ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
        ];

        return array_filter($schema, function ($component) {
            return $component !== null;
        });
    }

    public function shouldShowRetryButton()
    {
        $eligibleUnits = Unit::canRetryTranscoding()->pluck('id')->toArray();
        return in_array($this->unit->id, $eligibleUnits);
    }

    public function retryTranscoding()
    {
        $this->unit->retryTranscoding();

        Notification::make()
        ->title(__('entity.course.messages.video_sent_for_transcode'))
        ->success()
        ->send();
    }


    protected function getFormModel(): Unit
    {
        return $this->unit;
    }

    public function submit()
    {
        try {
            if (!Gate::allows('update', $this->course)) {
                return;
            }

            $oldVideoPath = $this->unit->cover_path;

            $formState = $this->form->getState();
            $this->unit->update($formState);

            $newVideoPath = $formState['video_path'] ?? null;

            if ($oldVideoPath && $newVideoPath && $newVideoPath !== $oldVideoPath) {
                Storage::disk('learning')->delete($oldVideoPath);
            }

            Notification::make()
                ->title(__('entity.course.messages.updated'))
                ->success()
                ->send();

            $this->unit->refresh();
        } catch (\Exception $e) {
            Log::error('Error updating course unit: ' . $e->getMessage());
        }
    }
    public function render(): View
    {
        return view('learning.courses.unit-form');
    }
}
