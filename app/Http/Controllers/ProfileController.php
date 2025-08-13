<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Models\Registration\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class ProfileController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $admin = auth()->user()->fresh();
        $this->authorize('update', $admin);

        $qrCodeUrl = session('two_factor_qr_code_url') ?? null;

        return view('profile.edit', [
            'admin' => $admin,
            'qrCodeUrl' => $qrCodeUrl
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileRequest $request)
    {
        $admin = Admin::findOrFail(auth()->id());
        $admin->update($request->validated());
        return redirect()->back();
    }

    public function showMFAForm()
    {
        return view('profile.mfa');
    }

}
