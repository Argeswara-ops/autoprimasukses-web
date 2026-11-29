<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $clientId = (string) config('services.google.client_id');
        $clientSecret = (string) config('services.google.client_secret');

        if ($clientId === '' || $clientSecret === '' || str_contains($clientId, '1234567890-xxxxxxxx') || str_contains($clientSecret, 'GOCSPX-xxxx')) {
            return redirect()->route('login')
                ->with('error', 'GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET di file .env masih kosong atau masih berisi contoh. Ganti dengan Client ID & Secret asli dari Google Cloud Console.');
        }

        return Socialite::driver('google')
            ->redirectUrl(url('/auth/google/callback'))
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(url('/auth/google/callback'))
                ->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal memverifikasi akun Google. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $user->google_id ?: $googleUser->getId(),
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
            ]);

            if (! $user->isApproved()) {
                $message = $user->approval_status === User::APPROVAL_REJECTED
                    ? 'Maaf, permohonan akses Admin untuk akun '.$email.' ditolak oleh Admin Utama.'
                    : 'Akun Google '.$email.' masih menunggu persetujuan Admin Utama untuk menjadi Admin Biasa.';

                return redirect()->route('login')->with('error', $message);
            }

            Auth::login($user, true);
            request()->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        User::create([
            'name' => $googleUser->getName() ?: explode('@', (string) $email)[0],
            'email' => $email,
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'role' => User::ROLE_ADMIN,
            'approval_status' => User::APPROVAL_PENDING,
            'password' => Hash::make(Str::random(32)),
        ]);

        return redirect()->route('login')
            ->with('status', 'Akun Google '.$email.' berhasil didaftarkan. Mohon tunggu persetujuan Admin Utama untuk masuk sebagai Admin Biasa.');
    }
}
