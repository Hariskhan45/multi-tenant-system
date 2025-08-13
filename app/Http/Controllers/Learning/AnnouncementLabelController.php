<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\AnnouncementLabel;
use Illuminate\Http\Request;
use Filament\Notifications\Notification;

class AnnouncementLabelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', AnnouncementLabel::class);

        return view('learning.announcement-labels.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', AnnouncementLabel::class);

        return view('learning.announcement-labels.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AnnouncementLabel $announcementLabel)
    {
        $this->authorize('update', $announcementLabel);

        return view('learning.announcement-labels.edit', [
            'announcementLabel' => $announcementLabel,
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AnnouncementLabel $announcementLabel)
    {
        $this->authorize('delete', $announcementLabel);

        $announcementLabel->delete();

        Notification::make()
            ->title(__('entity.announcements_label.messages.deleted'))
            ->success()
            ->duration(5000)
            ->send();

        return redirect()->route('announcement-labels.index');
    }
}
