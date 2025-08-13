<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Announcement;
use Filament\Notifications\Notification;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Announcement::class);

        return view('learning.announcements.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Announcement::class);

        return view('learning.announcements.create');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Announcement $announcement)
    {
        $this->authorize('update', $announcement);

        return view('learning.announcements.edit', [
            'announcement' => $announcement,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Announcement $announcement)
    {
        $this->authorize('delete', $announcement);

        $announcement->delete();

        Notification::make()
            ->title(__('entity.announcement.messages.deleted'))
            ->success()
            ->duration(5000)
            ->send();

        return redirect()->route('announcements.index');
    }

    public function board()
    {
        $announcements = Announcement::adminOnly()->orderBy('date_created', 'desc')->get();

        return view('learning.announcements.board', compact('announcements'));
    }

    public function blog($id)
    {
        $announcement = Announcement::findOrFail($id);

        if (!$announcement->admin_only) {
            abort(403, __('entity.global.access_denied'));
        }

        return view('learning.announcements.blog', [
            'announcement' => $announcement,
        ]);
    }


}
