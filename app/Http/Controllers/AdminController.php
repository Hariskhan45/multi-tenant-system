<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\CreateAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Models\Registration\Admin;
use App\Models\Registration\Directorate;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Admin::class);

        return view('admins.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Admin::class);

        return view('admins.create', [
            'directorates' => Directorate::orderBy('name')->get(),
            'roles' => Role::whereNot('name', 'superadmin')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateAdminRequest $request)
    {
        $admin = Admin::create($request->validated());
        $admin->roles()->sync($request->roles);

        return redirect()->route('admins.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        $this->authorize('update', $admin);

        return view('admins.edit', [
            'admin' => $admin,
            'directorates' => Directorate::orderBy('name')->get(),
            'roles' => Role::whereNot('name', 'superadmin')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $admin->update($request->validated());
        if ($admin->locked == false) {
            $admin->roles()->sync($request->roles);
        }

        return redirect()->route('admins.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        $this->authorize('delete', $admin);

        $admin->delete();

        return redirect()->route('admins.index');
    }

    /**
     * Display a listing of the deleted resource.
     */
    public function trash()
    {
        $this->authorize('viewAny', Admin::class);

        return view('admins.trash');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $admin = Admin::withTrashed()->findOrFail($id);

        $this->authorize('delete', $admin);

        // Check if the item is soft deleted
        if ($admin->trashed()) {
            $admin->restore();
        }

        return redirect()->back();
    }
}
