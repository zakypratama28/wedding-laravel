<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    public function notice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard.index'));
        }

        return view('auth.verify-email');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ], [
            'code.required' => 'Kode verifikasi wajib diisi.',
            'code.digits' => 'Kode verifikasi terdiri dari 6 angka.',
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard.index'));
        }

        if (! $user->verification_code || $user->verification_expires_at?->isPast()) {
            return back()->withErrors(['code' => 'Kode sudah kedaluwarsa. Silakan kirim kode baru.']);
        }

        if ($user->verification_attempts >= 5) {
            return back()->withErrors(['code' => 'Terlalu banyak percobaan. Silakan kirim kode baru.']);
        }

        if (! Hash::check((string) $request->input('code'), $user->verification_code)) {
            $user->increment('verification_attempts');

            return back()->withErrors(['code' => 'Kode verifikasi salah. Periksa kembali email Anda.']);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_expires_at' => null,
            'verification_attempts' => 0,
            'verification_sent_at' => null,
        ])->save();

        $request->session()->regenerate();

        ActivityLog::record($user->id, 'email_verified', 'Email verified');

        return redirect()->intended($this->afterVerificationUrl())
            ->with('success', 'Email berhasil diverifikasi. Selamat datang di Weddintation!');
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard.index');
        }

        if ($user->verification_sent_at && $user->verification_sent_at->gt(now()->subMinute())) {
            $wait = max(1, 60 - (int) $user->verification_sent_at->diffInSeconds(now()));

            return back()->withErrors(['code' => "Tunggu {$wait} detik sebelum mengirim kode baru."]);
        }

        try {
            $user->sendVerificationCode();
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim kode verifikasi: '.$e->getMessage());

            return back()->withErrors(['code' => 'Kode gagal dikirim. Coba lagi beberapa saat.']);
        }

        return back()->with('success', 'Kode verifikasi baru sudah dikirim ke '.$user->email.'.');
    }

    private function afterVerificationUrl(): string
    {
        // Bawa pilihan tema / jenis acara melewati proses verifikasi.
        $themeId = session()->pull('theme_id');
        $eventType = session()->pull('event_type');

        if ($themeId) {
            $theme = \App\Models\InvitationTheme::find($themeId);

            if ($theme?->event_type === 'aqiqah') {
                return route('dashboard.aqiqah.create', ['theme_id' => $themeId]);
            }

            return route('dashboard.invitations.create', ['theme_id' => $themeId]);
        }

        return $eventType === 'aqiqah'
            ? route('dashboard.aqiqah.create')
            : route('dashboard.index');
    }
}
