<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\ResetsUserPasswords;
use App\Models\Registration\Admin;
use Illuminate\Support\Facades\Session;

class ResetPasswordHandler implements ResetsUserPasswords
{
    /**
     * Validate and reset the user's forgotten password.
     *
     * @param  mixed  $user
     * @param  array  $input
     * @return void
     */
    public function reset($user, array $input): void
    {
        if ($user instanceof Admin) {
            app(ResetAdminPassword::class)->reset($user, $input);
        } else {
            app(ResetUserPassword::class)->reset($user, $input);
        }

        Session::flash('status', __('auth.reset_link_flash_message'));
    }
}
