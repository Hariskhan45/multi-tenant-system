<?php

namespace App\Http\Controllers;

use App\Models\Registration\Submission;
use App\Models\Registration\SubmissionVersion;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class SubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Submission::class);

        return view('submissions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Submission $submission)
    {
        $this->authorize('viewAny', Submission::class);

        return view('submissions.details', [
            'submission' => $submission,
        ]);
    }

    /**
     * Display the specified resource version.
     */
    public function version(string $version)
    {
        $validator = \Validator::make(['version' => $version], [
            'version' => 'required|uuid',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }
        $this->authorize('viewAny', Submission::class);
        $version = SubmissionVersion::findOrFail($version);
        $submission = $version->submission;

        $qrCode = QrCode::create($version->id);
        $writer = new PngWriter();
        $qr = base64_encode($writer->write($qrCode)->getString());

        return view('submissions.details', [
            'submission' => $submission,
            'version' => $version,
            'qr' => $qr
        ]);
    }
}
