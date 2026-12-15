<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showForm(Request $request)
    {
        if ($request->filled('theme_id')) {
            $request->session()->put('theme_id', $request->integer('theme_id'));
        }
        if ($request->get('event') === 'aqiqah') {
            $request->session()->put('event_type', 'aqiqah');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(6)],
            'phone' => 'nullable|string|max:20',
            'theme_id' => 'nullable|integer|exists:invitation_themes,id',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $customerRole = Role::where('name', 'customer')->first();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role_id' => $customerRole?->id,
        ]);

        ActivityLog::record($user->id, 'register', 'User registered successfully');

        auth()->login($user);

        if ($request->filled('theme_id')) {
            $request->session()->put('theme_id', $request->integer('theme_id'));
        }

        try {
            $user->sendVerificationCode();
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim kode verifikasi: '.$e->getMessage());

            return redirect()->route('verification.notice')
                ->with('error', 'Akun berhasil dibuat, tetapi kode verifikasi gagal dikirim. Klik "Kirim Ulang Kode".');
        }

        return redirect()->route('verification.notice')
            ->with('success', 'Akun berhasil dibuat. Kode verifikasi sudah dikirim ke '.$user->email.'.');
    }
}
