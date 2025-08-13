<?php

namespace App\Http\Controllers;

use App\Http\Requests\Directorate\CreateDirectorateRequest;
use App\Http\Requests\Directorate\UpdateDirectorateRequest;
use App\Models\Registration\Directorate;

class DirectorateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Directorate::class);

        return view('directorates.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Directorate $directorate)
    {
        $this->authorize('update', $directorate);

        return view('directorates.edit', [
            'directorate' => $directorate,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDirectorateRequest $request, Directorate $directorate)
    {
        $directorate->update($request->validated());

        return redirect()->route('directorates.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(Directorate $directorate)
    // {
    //     $this->authorize('delete', $directorate);

    //     $directorate->delete();

    //     return redirect()->route('directorates.index');
    // }

    /**
     * Display a listing of the deleted resource.
     */
    // public function trash()
    // {
    //     $this->authorize('viewAny', Directorate::class);

    //     return view('directorates.trash');
    // }

    /**
     * Restore the specified resource from storage.
     */
    // public function restore($id)
    // {
    //     $directorate = Directorate::withTrashed()->findOrFail($id);

    //     $this->authorize('delete', $directorate);

    //     // Check if the item is soft deleted
    //     if ($directorate->trashed()) {
    //         $directorate->restore();
    //     }

    //     return redirect()->back();
    // }
}
