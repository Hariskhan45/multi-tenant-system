<?php

namespace App\Http\Livewire\Forms\Learning;

use App\Http\Livewire\Fields\ForseDeleteRepeater;
use App\Http\Livewire\Fields\UnitButton;
use App\Models\Learning\Book;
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
use App\Http\Livewire\Traits\HandlesErrors;

class BookForm extends Component implements HasForms
{
    use InteractsWithForms;

    public Book $book;

    public $title;
    public $description;
    public $cover_path;
    public $file_path;
    public $stage_id;
    public $subject_id;
    public $teacher_only;
    public $publish_date;

    public function mount(Book $book = null): void
    {
        $this->book = $book ?? new Book;
        if (!$this->book->publish_date) {
            $this->book->publish_date = now();
        }
        $this->form->fill($this->book->toArray());
    }

    protected function getFormSchema(): array
    {
        $schema = [
            TextInput::make('title')
                ->label(__('entity.book.title'))
                ->required(),

            Textarea::make('description')
                ->label(__('entity.book.description'))
                ->rows(10)
                ->cols(20)
                ->nullable(),

            FileUpload::make('cover_path')
                ->label(__('entity.book.cover_photo'))
                ->disk('learning')
                ->directory('books/' . $this->book->id)
                ->visibility('private')
                ->image()
                ->imageResizeMode('cover')
                ->imageCropAspectRatio('2:3')
                ->imageResizeTargetWidth('720')
                ->imageResizeTargetHeight('1080')
                ->hint(__('entity.book.messages.image_hint'))
                ->nullable()
                ->hidden(fn () => $this->book->id == null),


            FileUpload::make('file_path')
                ->label(__('entity.book.book_file'))
                ->disk('learning')
                ->directory('books/' . $this->book->id)
                ->acceptedFileTypes(['application/pdf'])
                ->visibility('private')
                ->nullable()
                ->hidden(fn () => $this->book->id == null),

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
                ->label(__('entity.book.teacher_only')),

            DateTimePicker::make('publish_date')
                ->label(__('entity.book.publish_date'))
                ->default(now())
                ->firstDayOfWeek(6)
                ->withoutSeconds()
                ->required(),
        ];

        return $schema;
    }

    protected function getFormModel(): Book
    {
        return $this->book;
    }

    public function submit()
    {
        try {
            if ($this->book->id) {
                $this->updateBook();
            } else {
                $this->createBook();
            }
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }

    protected function updateBook()
    {
        if (!$this->authorizeUpdate()) {
            return;
        }

        $oldCoverPath = $this->book->cover_path;
        $oldFilePath = $this->book->file_path;

        $this->book->update($this->form->getState());

        $this->deleteFileIfChanged('cover_path', $oldCoverPath);
        $this->deleteFileIfChanged('file_path', $oldFilePath);

        Notification::make()
                    ->title(__('entity.book.messages.updated'))
                    ->success()
                    ->duration(5000)
                    ->send();

        $this->book->refresh();
    }

    protected function createBook()
    {
        if (!$this->authorizeCreate()) {
            return;
        }

        $this->book = Book::create($this->form->getState());

        Notification::make()
                    ->title(__('entity.book.messages.created'))
                    ->success()
                    ->duration(5000)
                    ->send();

        if(Gate::allows('update', $this->book)) {
            return redirect()->route('books.edit', $this->book);
        } else {
            return redirect()->route('books.index');
        }
    }


    protected function authorizeUpdate(): bool
    {
        if (!Gate::allows('update', $this->book)) {
            Notification::make()
                        ->title(__('entity.book.unauthorized'))
                        ->body(__('entity.book.messages.unauthorized_update'))
                        ->danger()
                        ->duration(5000)
                        ->send();
            return false;
        }

        return true;
    }

    protected function authorizeCreate(): bool
    {
        if (!Gate::allows('create', Book::class)) {
            Notification::make()
                        ->title(__('entity.book.unauthorized'))
                        ->body(__('entity.book.messages.unauthorized_create'))
                        ->danger()
                        ->duration(5000)
                        ->send();
            return false;
        }

        return true;
    }

    protected function deleteFileIfChanged($fileKey, $oldPath)
    {
        $newPath = $this->form->getState()[$fileKey] ?? null;

        if ($oldPath && $newPath !== $oldPath) {
            // Delete the old file using Laravel's Storage facade
            Storage::disk('learning')->delete($oldPath);
        }
    }

    protected function handleException(\Exception $e)
    {
        Log::error('Error while submitting book: ' . $e->getMessage());

        Notification::make()
                    ->title(__('entity.general.general_error'))
                    ->warning()
                    ->duration(5000)
                    ->send();
    }


    public function render(): View
    {
        return view('learning.books.form');
    }
}
