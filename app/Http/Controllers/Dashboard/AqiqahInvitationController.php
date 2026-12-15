<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AqiqahInvitation;
use App\Models\InvitationTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AqiqahInvitationController extends Controller
{
    public function index()
    {
        $invitations = AqiqahInvitation::where('user_id', Auth::id())
            ->with('theme')->latest()->paginate(10);

        return view('dashboard.aqiqah.index', compact('invitations'));
    }

    public function create(Request $request)
    {
        $themes = InvitationTheme::active()->event('aqiqah')->orderBy('name')->get();

        return view('dashboard.aqiqah.create', compact('themes'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        $data['status'] = 'draft';
        $data['event_title'] = trim((string) ($data['event_title'] ?? '')) ?: 'Tasyakuran Aqiqah';

        if ($request->hasFile('cover_photo')) {
            $data['cover_photo'] = $request->file('cover_photo')->store('aqiqah/photos', 'public');
        }
        if ($request->hasFile('baby_photo')) {
            $data['baby_photo'] = $request->file('baby_photo')->store('aqiqah/photos', 'public');
        }
        if ($request->hasFile('gallery_photos')) {
            $data['gallery_photos'] = collect($request->file('gallery_photos'))
                ->map(fn ($photo) => $photo->store('aqiqah/gallery', 'public'))
                ->all();
        }

        $data = $this->applyMusic($request, $data, null);

        $invitation = AqiqahInvitation::create($data);

        return redirect()->route('dashboard.aqiqah.edit', $invitation)
            ->with('success', 'Undangan aqiqah berhasil dibuat!');
    }

    public function edit(AqiqahInvitation $aqiqah)
    {
        abort_if($aqiqah->user_id !== Auth::id(), 403);

        $themes = InvitationTheme::event('aqiqah')
            ->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $aqiqah->theme_id))
            ->orderBy('name')->get();

        return view('dashboard.aqiqah.edit', compact('aqiqah', 'themes'));
    }

    public function update(Request $request, AqiqahInvitation $aqiqah)
    {
        abort_if($aqiqah->user_id !== Auth::id(), 403);

        $data = $this->validated($request, true);
        $data['event_title'] = trim((string) ($data['event_title'] ?? '')) ?: 'Tasyakuran Aqiqah';

        $oldFiles = [];

        if ($request->hasFile('cover_photo')) {
            $oldFiles[] = $aqiqah->cover_photo;
            $data['cover_photo'] = $request->file('cover_photo')->store('aqiqah/photos', 'public');
        }
        if ($request->hasFile('baby_photo')) {
            $oldFiles[] = $aqiqah->baby_photo;
            $data['baby_photo'] = $request->file('baby_photo')->store('aqiqah/photos', 'public');
        }
        if ($request->hasFile('gallery_photos')) {
            $existing = is_array($aqiqah->gallery_photos) ? $aqiqah->gallery_photos : [];
            foreach ($request->file('gallery_photos') as $photo) {
                $existing[] = $photo->store('aqiqah/gallery', 'public');
            }
            $data['gallery_photos'] = array_slice($existing, 0, 12);
        }

        $data = $this->applyMusic($request, $data, $aqiqah);

        $oldMusic = $aqiqah->custom_music;
        $aqiqah->update($data);

        if ($oldMusic && $aqiqah->custom_music !== $oldMusic) {
            $oldFiles[] = $oldMusic;
        }

        foreach (array_filter($oldFiles) as $oldFile) {
            $this->deleteOldFile($oldFile);
        }

        return redirect()->route('dashboard.aqiqah.edit', $aqiqah)
            ->with('success', 'Undangan aqiqah berhasil diperbarui!');
    }

    public function destroy(AqiqahInvitation $aqiqah)
    {
        abort_if($aqiqah->user_id !== Auth::id(), 403);
        $aqiqah->delete();

        return redirect()->route('dashboard.aqiqah.index')
            ->with('success', 'Undangan aqiqah berhasil dihapus.');
    }

    private function validated(Request $request, bool $updating = false): array
    {
        $rules = [
            'baby_name' => 'required|string|max:100',
            'baby_nickname' => 'nullable|string|max:100',
            'baby_gender' => 'nullable|in:L,P',
            'child_order' => 'nullable|integer|min:1|max:5',
            'baby_birth_date' => 'nullable|date',
            'baby_birth_place' => 'nullable|string|max:100',
            'father_name' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:100',
            'event_title' => 'nullable|string|max:100',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string',
            'venue_map_link' => 'nullable|url|max:500',
            'opening_quote' => 'nullable|string|max:2000',
            'name_meaning' => 'nullable|string|max:2000',
            'parents_message' => 'nullable|string|max:2000',
            'event_notes' => 'nullable|string|max:3000',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:100',
            'custom_music' => $this->musicRules(),
            'music_file' => 'nullable|file|mimes:mp3,m4a|max:10240',
            'remove_music' => 'nullable|boolean',
            'theme_id' => [
                'nullable',
                Rule::exists('invitation_themes', 'id')->where(fn ($q) => $q->where('event_type', 'aqiqah')),
            ],
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'baby_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_photos' => 'nullable|array|max:8',
            'gallery_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        if ($updating) {
            $rules['status'] = 'in:draft,published';
        }

        return $request->validate($rules, [
            'baby_name.required' => 'Nama buah hati wajib diisi.',
        ]);
    }

    private function applyMusic(Request $request, array $data, ?AqiqahInvitation $invitation): array
    {
        $removeMusic = $request->boolean('remove_music');
        unset($data['music_file'], $data['remove_music']);

        if ($removeMusic) {
            $data['custom_music'] = null;
        } elseif ($request->hasFile('music_file')) {
            $data['custom_music'] = $request->file('music_file')->store('aqiqah/music', 'public');
        } elseif (array_key_exists('custom_music', $data) && $data['custom_music'] === '') {
            $data['custom_music'] = null;
        }

        return $data;
    }

    private function musicRules(): array
    {
        return [
            'nullable', 'string', 'max:500',
            function (string $attribute, $value, \Closure $fail) {
                if ($value
                    && ! str_starts_with($value, 'http')
                    && ! str_starts_with($value, 'aqiqah/music/')
                    && ! str_starts_with($value, 'invitations/music/')
                    && ! str_starts_with($value, 'music/')
                    && ! str_starts_with($value, 'storage/')) {
                    $fail('Isi URL audio lengkap (http/https) atau upload file musik.');
                }
            },
        ];
    }

    private function deleteOldFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'aqiqah/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
