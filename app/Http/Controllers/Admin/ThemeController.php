<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvitationTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = InvitationTheme::withCount('invitations')->orderBy('name')->paginate(15);
        return view('admin.themes.index', compact('themes'));
    }

    public function create()
    {
        return view('admin.themes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:invitation_themes,name',
            'description' => 'nullable|string',
            'category'    => 'required|in:elegant,minimalist,rustic,modern,traditional,floral',
            'is_premium'  => 'boolean',
            'is_active'   => 'boolean',
            'price'       => 'nullable|numeric|min:0',
        ]);

        $data['slug']       = Str::slug($data['name']);
        $data['is_premium'] = $request->boolean('is_premium');
        $data['is_active']  = $request->boolean('is_active', true);

        InvitationTheme::create($data);
        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil ditambahkan!');
    }

    public function edit(InvitationTheme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    public function update(Request $request, InvitationTheme $theme)
    {
        $data = $request->validate([
            'name'        => "required|string|max:100|unique:invitation_themes,name,{$theme->id}",
            'description' => 'nullable|string',
            'category'    => 'required|in:elegant,minimalist,rustic,modern,traditional,floral',
            'is_premium'  => 'boolean',
            'is_active'   => 'boolean',
            'price'       => 'nullable|numeric|min:0',
        ]);

        $data['is_premium'] = $request->boolean('is_premium');
        $data['is_active']  = $request->boolean('is_active');

        $theme->update($data);
        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil diperbarui!');
    }

    public function destroy(InvitationTheme $theme)
    {
        if ($theme->invitations()->count() > 0) {
            return back()->with('error', 'Tema sedang digunakan, tidak dapat dihapus.');
        }
        $theme->delete();
        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil dihapus.');
    }
}
