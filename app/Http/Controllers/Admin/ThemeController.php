<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvitationTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = InvitationTheme::withCount(['invitations', 'aqiqahInvitations'])->orderBy('name')->paginate(15);

        return view('admin.themes.index', compact('themes'));
    }

    public function create()
    {
        return view('admin.themes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:invitation_themes,name',
            'description' => 'nullable|string',
            'category' => ['required', Rule::in(array_keys(InvitationTheme::CATEGORIES))],
            'event_type' => ['nullable', Rule::in(array_keys(InvitationTheme::EVENT_TYPES))],
            'template_file' => ['required', Rule::in(array_merge(InvitationTheme::availableTemplates('wedding'), InvitationTheme::availableTemplates('aqiqah')))],
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data['event_type'] = $data['event_type'] ?? 'wedding';
        $data['slug'] = Str::slug($data['name']);
        $data['price'] = $data['price'] ?? 0;
        $data['is_premium'] = $request->boolean('is_premium');
        $data['is_active'] = $request->boolean('is_active');
        $data['thumbnail'] = $this->storeThumbnail($request, $data['slug']);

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
            'name' => "required|string|max:100|unique:invitation_themes,name,{$theme->id}",
            'description' => 'nullable|string',
            'category' => ['required', Rule::in(array_keys(InvitationTheme::CATEGORIES))],
            'event_type' => ['nullable', Rule::in(array_keys(InvitationTheme::EVENT_TYPES))],
            'template_file' => ['required', Rule::in(array_merge(InvitationTheme::availableTemplates('wedding'), InvitationTheme::availableTemplates('aqiqah')))],
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data['event_type'] = $data['event_type'] ?? $theme->event_type ?? 'wedding';
        $data['price'] = $data['price'] ?? 0;
        $data['is_premium'] = $request->boolean('is_premium');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->storeThumbnail($request, $theme->slug);
        }

        $theme->update($data);

        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil diperbarui!');
    }

    public function destroy(InvitationTheme $theme)
    {
        if ($theme->invitations()->count() > 0 || $theme->aqiqahInvitations()->count() > 0) {
            return back()->with('error', 'Tema sedang digunakan, tidak dapat dihapus.');
        }
        $theme->delete();

        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil dihapus.');
    }

    private function storeThumbnail(Request $request, string $slug): ?string
    {
        if (! $request->hasFile('thumbnail')) {
            return null;
        }

        $file = $request->file('thumbnail');
        $extension = $file->extension() ?: 'jpg';
        $filename = $slug.'-'.Str::lower(Str::random(6)).'.'.$extension;
        $file->move(public_path('assets/img/themes'), $filename);

        return 'themes/'.$filename;
    }
}
