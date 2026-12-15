<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showForm(Request $request)
    {
        if ($request->filled('theme_id')) {
            $request->session()->put('theme_id', $request->integer('theme_id'));
        }
        if ($request->get('event') === 'aqiqah') {
            $request->session()->put('event_type', 'aqiqah');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();

                return back()->withErrors(['email' => 'Akun Anda telah dinonaktifkan.']);
            }

            ActivityLog::record($user->id, 'login', 'User logged in');

            if ($request->filled('theme_id')) {
                $request->session()->put('theme_id', $request->integer('theme_id'));
            }

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            if (! $user->hasVerifiedEmail()) {
                $sent = true;

                try {
                    if (! $user->verification_code || $user->verification_expires_at?->isPast()) {
                        $user->sendVerificationCode();
                    }
                } catch (\Throwable $e) {
                    Log::error('Gagal mengirim kode verifikasi: '.$e->getMessage());
                    $sent = false;
                }

                return redirect()->route('verification.notice')->with(
                    $sent ? 'success' : 'error',
                    $sent
                        ? 'Masukkan kode verifikasi yang dikirim ke '.$user->email.'.'
                        : 'Kode verifikasi gagal dikirim. Klik "Kirim Ulang Kode".'
                );
            }

            $themeId = $request->session()->pull('theme_id');
            $eventType = $request->session()->pull('event_type');
            $redirect = null;

            if ($themeId) {
                $theme = \App\Models\InvitationTheme::find($themeId);
                $redirect = $theme?->event_type === 'aqiqah'
                    ? route('dashboard.aqiqah.create', ['theme_id' => $themeId])
                    : route('dashboard.invitations.create', ['theme_id' => $themeId]);
            } elseif ($eventType === 'aqiqah') {
                $redirect = route('dashboard.aqiqah.create');
            }

            return $redirect
                ? redirect()->intended($redirect)
                : redirect()->intended(route('dashboard.index'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::record(Auth::id(), 'logout', 'User logged out');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar.');
    }
}
