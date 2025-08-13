<?php

namespace App\Http\Livewire\Forms\Learning;

use App\Http\Livewire\Fields\ForseDeleteRepeater;
use App\Http\Livewire\Fields\UnitButton;
use App\Http\Livewire\Fields\UnitStatus;
use App\Models\Learning\Course;
use App\Models\Learning\Stage;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class CourseForm extends Component implements HasForms
{
    use InteractsWithForms;

    public Course $course;

    public $title;
    public $description;
    public $cover_path;
    public $lecturer;
    public $stage_id;
    public $subject_id;
    public $teacher_only;
    public $publish_date;

    public function mount(Course $course = null): void
    {
        $this->course = $course ?? new Course;
        if (!$this->course->publish_date) {
            $this->course->publish_date = now();
        }
        $this->form->fill($this->course->toArray());
    }

    protected function getFormSchema(): array
    {
        $schema = [
            TextInput::make('title')
                ->label(__('entity.course.title'))
                ->required(),

            Textarea::make('description')
                ->label(__('entity.course.description'))
                ->rows(10)
                ->cols(20)
                ->nullable(),

            FileUpload::make('cover_path')
                ->label(__('entity.course.cover_photo'))
                ->disk('learning')
                ->directory('courses/' . $this->course->id . '/cover')
                ->visibility('private')
                ->image()
                ->imageResizeMode('cover')
                ->imageCropAspectRatio('16:9')
                ->imageResizeTargetWidth('1280')
                ->imageResizeTargetHeight('720')
                ->hint(__('entity.course.messages.image_hint'))
                ->nullable()
                ->hidden(fn () => $this->course->id == null),

            TextInput::make('lecturer')
                ->label(__('entity.course.lecturer'))
                ->nullable(),

            Select::make('stage_id')
                ->label(__('entity.stage.stage'))
                ->options(Stage::all()->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn (callable $set) => $set('subject_id', null))
                ->required(),

            Select::make('subject_id')
                ->label(__('entity.subject.subject'))
                ->options(function (callable $get) {
                    $stage = Stage::find($get('stage_id'));

                    if($stage) {
                        return $stage->subjects->pluck('name', 'id');
                    }

                    return [];
                })
                ->required(),

            Toggle::make('teacher_only')
                ->label(__('entity.course.teacher_only')),

            DateTimePicker::make('publish_date')
                ->label(__('entity.course.publish_date'))
                ->default(now())
                ->firstDayOfWeek(6)
                ->withoutSeconds()
                ->required(),
        ];

        if($this->course->id) {
            array_push($schema,
                // Sections Repeater
                ForseDeleteRepeater::make('sections')
                    ->label(__('entity.course.section.sections'))
                    ->relationship()
                    ->schema([
                        Hidden::make('id'),
                        TextInput::make('title')
                            ->label(__('entity.course.section.title'))
                            ->required(),

                        Textarea::make('description')
                            ->label(__('entity.course.section.description'))
                            ->rows(10)
                            ->cols(20)
                            ->nullable(),

                        DateTimePicker::make('publish_date')
                            ->label(__('entity.course.section.publish_date'))
                            ->default(now())
                            ->firstDayOfWeek(6)
                            ->withoutSeconds()
                            ->required(),

                        // Units Repeater
                        ForseDeleteRepeater::make('units')
                            ->label(__('entity.course.section.unit.units'))
                            ->relationship()
                            ->schema([
                                Hidden::make('id'),
                                TextInput::make('title')
                                    ->label(__('entity.course.section.unit.title'))
                                    ->required(),

                                DateTimePicker::make('publish_date')
                                    ->label(__('entity.course.section.unit.publish_date'))
                                    ->default(now())
                                    ->firstDayOfWeek(6)
                                    ->withoutSeconds()
                                    ->required(),

                                Hidden::make('transcode_status')->default(1)->reactive(),

                                UnitStatus::make('status')
                                    ->label(__('entity.course.section.unit.status'))
                                    ->status(fn (callable $get) => $get('transcode_status'))
                                    ->reactive()
                                    ->hidden(fn (callable $get) => $get('id') == null),

                                UnitButton::make('customButton')
                                    ->label(__('entity.course.section.unit.details'))
                                    ->route(fn (callable $get) => $get('id')? route('courses.unit', ['unit' => $get('id')]) : '#')
                                    ->target('_blank')
                                    ->hidden(fn (callable $get) => $get('id') == null),
                            ])
                            ->createItemButtonLabel(__('entity.course.section.unit.add_unit'))
                            ->collapsible()
                            //->collapsed()
                            ->reactive()
                            ->orderable('order')
                            ->reorderableWithButtons()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                    ])
                    ->createItemButtonLabel(__('entity.course.section.add_section'))
                    ->collapsible()
                    //->collapsed()
                    ->reactive()
                    ->orderable('order')
                    ->reorderableWithButtons()
                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
            );
        }

        return $schema;
    }

    protected function getFormModel(): Course
    {
        return $this->course;
    }

    public function submit()
    {
        try {
        if($this->course->id) {
            if(!Gate::allows('update', $this->course)) return;
            $oldCoverPath = $this->course->cover_path;
            $this->course->update($this->form->getState());
            $newCoverPath = $this->form->getState()['cover_path'] ?? null;
            if ($oldCoverPath && $newCoverPath !== $oldCoverPath) {
                // Delete the old file using Laravel's Storage facade
                Storage::disk('learning')->delete($oldCoverPath);
            }
            Notification::make()
            ->title(__('entity.course.messages.updated'))
            ->success()
            ->duration(5000)
            ->send();
            $this->course->refresh();

        } else {
            if(!Gate::allows('create', Course::class)) return;
            $this->course = Course::create($this->form->getState());
            Notification::make()
            ->title(__('entity.course.messages.created'))
            ->success()
            ->duration(5000)
            ->send();

            if(Gate::allows('update', $this->course)) {
                return redirect()->route('courses.edit', $this->course);
            } else {
                return redirect()->route('courses.index');
            }
        }
        } catch (\Exception $e) {
            Log::error('Error while submitting course: ' . $e->getMessage());

            Notification::make()
            ->title(__('entity.course.messages.error'))
            ->danger()
            ->duration(5000)
            ->send();
        }
    }

    public function render(): View
    {
        return view('learning.courses.form');
    }
}
