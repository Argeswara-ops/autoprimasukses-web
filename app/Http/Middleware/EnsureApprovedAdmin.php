<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isApproved()) {
            $status = $user->approval_status;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $status === User::APPROVAL_REJECTED
                ? 'Maaf, permohonan akses Admin Anda ditolak oleh Admin Utama.'
                : 'Akun Google Anda sedang menunggu persetujuan Admin Utama untuk masuk sebagai Admin Biasa.';

            return redirect()->route('login')->with('error', $message);
        }

        return $next($request);
    }
}
