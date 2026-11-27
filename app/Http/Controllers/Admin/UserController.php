<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $customerRole = \App\Models\Role::where('name', 'customer')->first();
        \App\Models\User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'phone'             => $data['phone'] ?? null,
            'password'          => \Illuminate\Support\Facades\Hash::make($data['password']),
            'role_id'           => $customerRole?->id,
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User baru berhasil ditambahkan!');
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $users  = User::customers()->with('role')
            ->when($search, fn($q) => $q->where(fn($q2) =>
                $q2->where('name','like',"%$search%")->orWhere('email','like',"%$search%")
            ))
            ->withCount('invitations')
            ->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function show(User $user)
    {
        $user->load(['role','invitations.theme']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => "required|email|unique:users,email,{$user->id}",
            'phone'     => 'nullable|string|max:20',
            'role_id'   => 'required|exists:roles,id',
            'is_active' => 'boolean',
            'password'  => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($user->id === auth()->id() && (! $data['is_active'] || (int) $data['role_id'] !== (int) $user->role_id)) {
            return back()->with('error', 'Role dan status akun sendiri tidak dapat diubah.')->withInput();
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Admin tidak dapat dihapus.');
        }
        $user->invitations()->get()->each(fn ($invitation) => $invitation->deleteUploadedFiles());
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
