<?php

namespace App\Listeners;

use App\Models\Admin;
use Illuminate\Auth\Events\Login;

/**
 * Mencatat waktu login admin untuk "Login Terakhir" di halaman Profil Admin.
 *
 * Didaftarkan otomatis oleh Laravel (event discovery di folder app/Listeners),
 * jadi controller login admin tidak perlu diubah.
 */
class CatatLoginAdmin
{
    public function handle(Login $event): void
    {
        if ($event->guard !== 'admin' || ! $event->user instanceof Admin) {
            return;
        }

        $admin = $event->user;
        $admin->timestamps = false;
        $admin->forceFill(['login_terakhir' => now()])->save();
        $admin->timestamps = true;
    }
}
