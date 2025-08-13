<?php

namespace App\Http\Controllers\Learning;

use App\Enums\TranscodeStatus;
use App\Http\Controllers\Controller;
use App\Models\Learning\Course;
use App\Models\Learning\Unit;
use Illuminate\Http\Request;
use Filament\Notifications\Notification;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Events\VideoNeedsTranscoding;


class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Course::class);
        return view('learning.courses.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Course::class);
        return view('learning.courses.create');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $this->authorize('update', $course);

        return view('learning.courses.edit', [
            'course' => $course,
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function unit(Unit $unit)
    {
        $course = $unit->section->course;
        $this->authorize('update', $course);

        return view('learning.courses.unit-edit', [
            'course' => $course,
            'unit' => $unit,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        $course->delete();

        Notification::make()
                    ->title(__('entity.course.messages.deleted'))
                    ->success()
                    ->duration(5000)
                    ->send();

        return redirect()->route('courses.index');
    }

    /**
     * Display a listing of the deleted resource.
     */
    public function trash()
    {
        $this->authorize('delete', new Course());

        return view('learning.courses.trash');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $course = Course::withTrashed()->findOrFail($id);

        $this->authorize('delete', $course);

        // Check if the item is soft deleted
        if ($course->trashed()) {
            $course->restore();

            Notification::make()
                        ->title(__('entity.course.messages.updated'))
                        ->success()
                        ->duration(5000)
                        ->send();
        }

        return redirect()->back();
    }

    public function transcoderCallback(Request $request)
    {
        // Validate the request
        $request->validate([
            'video_id' => 'required|string',
            'duration' => 'required|numeric',
            'm3u8' => 'required|string',
            'encoded_urls' => 'required|array',
        ]);

        // Update the CourseUnit model
        $unit = Unit::where('video_id', $request->video_id)->where('transcode_status', TranscodeStatus::Transcoding)->first();

        if ($unit) {
            $unit->transcode_status = TranscodeStatus::Completed;
            $unit->duration = $request->duration;
            $unit->m3u8_url = $request->m3u8;
            $unit->encoded_urls = json_encode($request->encoded_urls);
            $unit->save();
        }

        return response()->json(['message' => 'Success'], 200);
    }

    public function index_video_upload(Course $course, Unit $unit)
    {
        $hasVideo = $unit->video_path ? true : false;
        return view('learning.courses.videoUpload', compact('course', 'unit', 'hasVideo'));
    }

    public function storeChunk(Request $request, Course $course, Unit $unit)
    {
        $receiver = new FileReceiver("file", $request, HandlerFactory::classFromRequest($request));

        if ($receiver->isUploaded()) {
            $file = $receiver->receive();

            if ($file->isFinished()) {
                $fileName = $this->createFilename($file);
                $savePath = 'courses/' . $course->id . '/units/' . $unit->id . '/video';

                $disk = Storage::disk('learning');
                try {
                    $oldVideoPath = $unit->video_path;
                    if ($oldVideoPath) {
                        $disk->delete($oldVideoPath);
                    }

                    $disk->putFileAs($savePath, $file->getFile(), $fileName);
                    $unit->video_path = $savePath . '/' . $fileName;
                    event(new VideoNeedsTranscoding($unit));
                    $unit->save();


                } catch (\Exception $e) {
                    Log::error("Error storing file: " . $e->getMessage());
                }

                $mime = $file->getFile()->getMimeType();

                unlink($file->getPathname());
                return response()->json([
                    // 'path' => $disk->url($savePath . '/' . $fileName),
                    'path' => $disk->temporaryUrl($savePath . '/' . $fileName, now()->addMinutes(30)),
                    'name' => $fileName,
                    'mime' => $mime,
                ], 200);
            } else {
                return response()->json(['done' => $file->isFinished()], 200);
            }
        } else {
            return response()->json(['error' => 'File not uploaded'], 400);
        }
    }

    protected function createFilename($file)
    {

        if ($file instanceof \Pion\Laravel\ChunkUpload\Save\ParallelSave) {
            $file = $file->getFile();
        }

        $extension = $file->getClientOriginalExtension();
        $filename = str_replace("." . $extension, "", $file->getClientOriginalName()); // Filename without extension

        // Add timestamp hash to name of the file
        $filename .= "_" . md5(time()) . "." . $extension;

        return $filename;
    }

    public function delete(Request $request) {
        $unitId = $request->input('unitId');
        $unit = Unit::find($unitId);

        if (!$unit) {
            return response()->json(['success' => false, 'message' => 'Unit not found.']);
        }
        $videoPath = $unit->video_path;
        if ($videoPath) {

            if (Storage::disk('learning')->delete($videoPath)) {
                $unit->transcode_status = TranscodeStatus::None;
                $unit->video_id = null;
                $unit->video_path = null;
                $unit->save();
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to delete the video.']);
            }
        }
        return response()->json(['success' => false]);
    }
}
