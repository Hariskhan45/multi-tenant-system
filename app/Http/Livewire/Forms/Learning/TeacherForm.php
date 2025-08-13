<?php

namespace App\Http\Livewire\Forms\Learning;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Http\Livewire\Fields\ForseDeleteRepeater;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use App\Models\Learning\Stage;
use App\Models\Learning\Subject;
use Filament\Forms\Components\Select;
use App\Models\Learning\Teacher;
use App\Models\Registration\User;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;


class TeacherForm extends Component implements HasForms
{
    use InteractsWithForms;

    public Teacher $teacher;

    public $name;

    protected function getFormModel(): Teacher
    {
        return $this->teacher;
    }

    public function mount(Teacher $teacher = null): void
    {
        $this->teacher = $teacher;
        if($this->teacher) $this->form->fill([...$this->teacher->toArray(), 'user' => ['phone' => $this->teacher->user?->phone]]);
    }

    protected function getFormSchema(): array
    {
        $subjects = Subject::all()->pluck('name', 'id');
        $directorates = Directorate::CurrentUser()->get()->pluck('name', 'id');
        $stages = Stage::all()->pluck('name', 'id');
        $schema = [
            TextInput::make('name')
                ->label(__('entity.teacher.name'))
                ->required(),
            TextInput::make('user.phone')
                ->tel()
                ->label(__('entity.submission.phone'))
                ->telRegex('/^\+9647\d{9}$/')
                ->unique(table:'users', ignorable: $this->teacher->user, column: 'phone')
                ->mask(fn (TextInput\Mask $mask) => $mask->pattern('{+9647}00000000000'))
                ->helperText("ex: +9647712345678")
                ->required(),
            Select::make('gender')
                ->options(array_filter(Gender::getFilterableOptions(), fn($key) => $key != 0, ARRAY_FILTER_USE_KEY))
                ->label(__('enum.gender.gender'))->required()
        ];
        if(auth()->user()->directorate_id){
            $this->teacher->directorate_id = auth()->user()->directorate_id;
            $schema[]= Hidden::make('directorate_id');
        } else {
            $schema[]=  Select::make('directorate_id')
                ->options($directorates)
                ->reactive()
                ->label(__('entity.directorate.directorate'))
                ->required();
        }
        if($this->teacher->user_id){
            $schema[] = ForseDeleteRepeater::make('classTeachers')
                ->relationship()
                ->label(__('entity.class.classes'))
                ->schema([
                    Hidden::make('id'),
                    Select::make('stage_id')
                        ->options($stages)
                        ->label(__('entity.stage.stage'))
                        ->afterStateUpdated(fn (callable $set) => $set('class_id', null))
                        ->reactive()
                        ->required(),
                    Select::make('class_id')
                        ->options(function (callable $get) {
                            return EClass::where('directorate_id', $get('../../directorate_id'))->where('stage_id', $get('stage_id'))->get()->pluck('name', 'id','stage_id');
                        })
                        ->afterStateHydrated(function(callable $set, callable $get) {
                            $selectedClassId = $get('class_id');
                            if ($selectedClassId && !$get('stage_id')) {
                                $stageId = EClass::where('id', $selectedClassId)->value('stage_id');
                                $set('stage_id', $stageId);
                            }
                        })
                        ->label(__('entity.class.class'))
                        ->reactive()
                        ->required(),
                    Select::make('subject_id')
                        ->options($subjects)
                        ->options(function (callable $get) {
                            $sub = Subject::where('stage_id', $get('stage_id'))->get()->pluck('name', 'id');
                            return  $sub;
                        })
                        ->label(__('entity.subject.subject'))
                        ->required(),
            ])
            ->columns(3);
        }
        return $schema;
    }

    public function submit()
    {
        try {
            $form = $this->form->getState();

            // 1. Authorization
            if (!$this->hasAuthorization($form)) {
                return $this->unauthorizedResponse();
            }

            // 2. Database Operations
            $this->performDatabaseOperations($form);

            // 3. Notification
            return $this->successResponse();

        } catch (\Illuminate\Database\QueryException $e) {
            return $this->handleDatabaseError($e);
        }
    }

    private function hasAuthorization($form)
    {
        if (!$this->teacher->user_id) {
            return Gate::allows('store', [Teacher::class, $form['directorate_id']]);
        } else {
            return Gate::allows('update', $this->teacher);
        }
    }

    private function unauthorizedResponse()
    {
        Notification::make()
            ->title(__('entity.teacher.unauthorized'))
            ->body($this->teacher->user_id ? __('entity.teacher.messages.unauthorized_update') : __('entity.teacher.messages.unauthorized_create'))
            ->danger()
            ->duration(5000)
            ->send();
        return redirect()->back();
    }

    private function performDatabaseOperations($form)
    {
        if (!$this->teacher->user_id) {
            DB::transaction(function () use($form) {
                $user = User::create([
                    'phone' => $form['user']['phone'],
                    'password_hash'=>'-',
                    'role' => UserRole::Teacher
                ]);
                $this->teacher = Teacher::create([...$form, 'user_id' => $user->id]);
            });
        } else {
            DB::transaction(function () use($form) {
                $this->teacher->update($form);
                $this->teacher->user->update($form['user']);
            });
        }
    }

    private function successResponse()
    {
        Notification::make()
            ->title($this->teacher->user_id ? __('entity.teacher.messages.updated') : __('entity.teacher.messages.created'))
            ->success()
            ->duration(5000)
            ->send();
        return redirect()->route('teachers.index');
    }

    private function handleDatabaseError($e)
    {
        $errorCode = $e->errorInfo[0];
        $errorMessage = $errorCode == '23505'
            ? __('validation.teacher_duplicate')
            : __('validation.unexpected');
        Notification::make()
            ->title($errorMessage)
            ->warning()
            ->duration(5000)
            ->send();
        return redirect()->back();
    }

    public function render(): View
    {
        return view('learning.teachers.form');
    }
}
