<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Book;
use Filament\Notifications\Notification;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Book::class);
        return view('learning.books.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Book::class);
        return view('learning.books.create');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $this->authorize('update', $book);

        return view('learning.books.edit', [
            'book' => $book,
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $this->authorize('delete', $book);

        $book->delete();

        Notification::make()
            ->title(__('entity.book.messages.deleted'))
            ->success()
            ->duration(5000)
            ->send();

        return redirect()->route('books.index');
    }

    /**
     * Display a listing of the deleted resource.
     */
    public function trash()
    {
        $this->authorize('delete', new Book());

        return view('learning.books.trash');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $book = Book::withTrashed()->findOrFail($id);

        $this->authorize('delete', $book);

        // Check if the item is soft deleted
        if ($book->trashed()) {
            $book->restore();
            Notification::make()
                        ->title(__('entity.book.messages.updated'))
                        ->success()
                        ->duration(5000)
                        ->send();
        }

        return redirect()->back();
    }
}
