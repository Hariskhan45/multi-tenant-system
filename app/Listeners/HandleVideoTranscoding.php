<?php

namespace App\Listeners;

use App\Events\VideoNeedsTranscoding;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use App\Enums\TranscodeStatus;

class HandleVideoTranscoding
{
    public function handle(VideoNeedsTranscoding $event)
    {
        $unit = $event->unit;

        if ($unit->isDirty('video_path')) {
            if (empty($unit->video_path)) {
                $this->setPendingStatus($unit);
            } else {
                $this->handleTranscoding($unit);
            }

            $unit->duration = 0;
            $unit->m3u8_url = null;
            $unit->encoded_urls = null;
        } else {
            Log::info('Unit video path is NOT dirty for Unit ID: ' . $unit->id);
        }
    }

    private function setPendingStatus($unit)
    {
        $unit->transcode_status = TranscodeStatus::Pending;
        $unit->video_id = null;
        $unit->last_transcode_status_change = now();
    }

    private function handleTranscoding($unit)
    {
        $unit->video_id = pathinfo($unit->video_path, PATHINFO_FILENAME);
        if (empty($unit->video_id)) {
            return;
        }

        $data = $this->prepareRequestData($unit);

        try {
            $response = Http::post(config('services.transcoder.url') . '/transcode/from_bucket', $data);
            $this->handleTranscodeResponse($unit, $response);
        } catch (\Exception $e) {
            $this->handleTranscodeException($unit, $e);
        }

    }

    private function prepareRequestData($unit)
    {
        $host = env('TRANSCODER_CALLBACK_HOST');
        $url = URL::routeWithHost('transcoder.callback', [], $host);

        return [
            'bucket' => config('filesystems.disks.learning.bucket'),
            'callback_url' => $url,
            'id' => (string) $unit->video_id,
            'object_name' => $unit->video_path,
        ];
    }

    private function handleTranscodeResponse($unit, $response)
    {
        if ($response->successful()) {
            $unit->transcode_status = TranscodeStatus::Transcoding;
        } else {
            $unit->transcode_status = TranscodeStatus::Failed;
        }
        $unit->last_transcode_status_change = now();
    }

    private function handleTranscodeException($unit, \Exception $e)
    {
        $unit->transcode_status = TranscodeStatus::Failed;
        Log::error("Transcoding failed for Unit ID: {$unit->id}. Exception: {$e->getMessage()}");
        $unit->last_transcode_status_change = now();
    }
}