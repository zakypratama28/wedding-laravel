<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InvitationTheme;
use App\Models\WeddingInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InvitationController extends Controller
{
    public function index()
    {
        $invitations = WeddingInvitation::where('user_id', Auth::id())
            ->with('theme')->latest()->paginate(10);

        return view('dashboard.invitations.index', compact('invitations'));
    }

    public function create()
    {
        $themes = InvitationTheme::active()->orderBy('name')->get();

        return view('dashboard.invitations.create', compact('themes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bride_name' => 'required|string|max:100',
            'groom_name' => 'required|string|max:100',
            'bride_father' => 'nullable|string|max:100',
            'bride_mother' => 'nullable|string|max:100',
            'bride_instagram' => 'nullable|string|max:100',
            'groom_father' => 'nullable|string|max:100',
            'groom_mother' => 'nullable|string|max:100',
            'groom_instagram' => 'nullable|string|max:100',
            'opening_quote' => 'nullable|string|max:2000',
            'wedding_date' => 'nullable|date',
            'wedding_time' => 'nullable',
            'akad_date' => 'nullable|date',
            'akad_time' => 'nullable',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string',
            'venue_map_link' => 'nullable|url|max:500',
            'reception_venue' => 'nullable|string|max:255',
            'reception_address' => 'nullable|string',
            'love_story' => 'nullable|string',
            'adat_notes' => 'nullable|string|max:3000',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:100',
            'bank_name_2' => 'nullable|string|max:100',
            'bank_account_number_2' => 'nullable|string|max:100',
            'bank_account_name_2' => 'nullable|string|max:100',
            'custom_music' => $this->musicRules(),
            'music_file' => 'nullable|file|mimes:mp3,m4a|max:10240',
            'remove_music' => 'nullable|boolean',
            'theme_id' => 'nullable|exists:invitation_themes,id',
            'bride_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'groom_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'milestones' => 'nullable|array',
            'milestones.*.photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'love_story_milestones' => 'nullable',
            'milestone_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'bride_name.required' => 'Nama mempelai wanita wajib diisi.',
            'groom_name.required' => 'Nama mempelai pria wajib diisi.',
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'draft';

        // Process milestones (support native array milestones or JSON love_story_milestones)
        $milestones = [];
        if ($request->has('milestones') && is_array($request->milestones)) {
            foreach ($request->milestones as $idx => $m) {
                $photoPath = $m['existing_photo'] ?? null;
                if ($request->hasFile("milestones.{$idx}.photo")) {
                    $photoPath = $request->file("milestones.{$idx}.photo")->store('invitations/milestones', 'public');
                }
                if (! empty($m['title']) || ! empty($m['date']) || ! empty($m['description']) || ! empty($photoPath)) {
                    $milestones[] = [
                        'title' => $m['title'] ?? '',
                        'date' => $m['date'] ?? '',
                        'description' => $m['description'] ?? '',
                        'photo' => $photoPath,
                    ];
                }
            }
        } elseif ($request->filled('love_story_milestones')) {
            $raw = is_string($request->love_story_milestones) ? json_decode($request->love_story_milestones, true) : $request->love_story_milestones;
            if (is_array($raw)) {
                foreach ($raw as $idx => $item) {
                    $photoPath = $item['photo'] ?? null;
                    if ($request->hasFile("milestone_photos.{$idx}")) {
                        $photoPath = $request->file("milestone_photos.{$idx}")->store('invitations/milestones', 'public');
                    }
                    if (! empty($item['title']) || ! empty($item['date']) || ! empty($item['description']) || ! empty($photoPath)) {
                        $milestones[] = [
                            'title' => $item['title'] ?? '',
                            'date' => $item['date'] ?? '',
                            'description' => $item['description'] ?? '',
                            'photo' => $photoPath,
                        ];
                    }
                }
            }
        }
        $data['love_story_milestones'] = ! empty($milestones) ? $milestones : null;
        unset($data['milestones'], $data['milestone_photos']);

        if ($request->hasFile('bride_photo')) {
            $data['bride_photo'] = $request->file('bride_photo')->store('invitations/photos', 'public');
        }
        if ($request->hasFile('groom_photo')) {
            $data['groom_photo'] = $request->file('groom_photo')->store('invitations/photos', 'public');
        }
        if ($request->hasFile('cover_photo')) {
            $data['cover_photo'] = $request->file('cover_photo')->store('invitations/photos', 'public');
        }
        if ($request->hasFile('gallery_photos')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_photos') as $photo) {
                $galleryPaths[] = $photo->store('invitations/gallery', 'public');
            }
            $data['gallery_photos'] = $galleryPaths;
        }

        unset($data['music_file'], $data['remove_music']);

        if ($request->boolean('remove_music')) {
            $data['custom_music'] = null;
        } elseif ($request->hasFile('music_file')) {
            $data['custom_music'] = $request->file('music_file')->store('invitations/music', 'public');
        } elseif (($data['custom_music'] ?? null) === '') {
            $data['custom_music'] = null;
        }

        $invitation = WeddingInvitation::create($data);

        return redirect()->route('dashboard.invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil dibuat!');
    }

    public function edit(WeddingInvitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $themes = InvitationTheme::active()->orderBy('name')->get();

        return view('dashboard.invitations.edit', compact('invitation', 'themes'));
    }

    public function update(Request $request, WeddingInvitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'bride_name' => 'required|string|max:100',
            'groom_name' => 'required|string|max:100',
            'bride_father' => 'nullable|string|max:100',
            'bride_mother' => 'nullable|string|max:100',
            'bride_instagram' => 'nullable|string|max:100',
            'groom_father' => 'nullable|string|max:100',
            'groom_mother' => 'nullable|string|max:100',
            'groom_instagram' => 'nullable|string|max:100',
            'opening_quote' => 'nullable|string|max:2000',
            'wedding_date' => 'nullable|date',
            'wedding_time' => 'nullable',
            'akad_date' => 'nullable|date',
            'akad_time' => 'nullable',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string',
            'venue_map_link' => 'nullable|url|max:500',
            'reception_venue' => 'nullable|string|max:255',
            'reception_address' => 'nullable|string',
            'love_story' => 'nullable|string',
            'adat_notes' => 'nullable|string|max:3000',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:100',
            'bank_name_2' => 'nullable|string|max:100',
            'bank_account_number_2' => 'nullable|string|max:100',
            'bank_account_name_2' => 'nullable|string|max:100',
            'custom_music' => $this->musicRules(),
            'music_file' => 'nullable|file|mimes:mp3,m4a|max:10240',
            'remove_music' => 'nullable|boolean',
            'theme_id' => 'nullable|exists:invitation_themes,id',
            'status' => 'in:draft,published',
            'bride_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'groom_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'milestones' => 'nullable|array',
            'milestones.*.photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'love_story_milestones' => 'nullable',
            'milestone_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        // Process milestones (support native array milestones or JSON love_story_milestones)
        $milestones = [];
        if ($request->has('milestones') && is_array($request->milestones)) {
            foreach ($request->milestones as $idx => $m) {
                $photoPath = $m['existing_photo'] ?? null;
                if ($request->hasFile("milestones.{$idx}.photo")) {
                    $photoPath = $request->file("milestones.{$idx}.photo")->store('invitations/milestones', 'public');
                }
                if (! empty($m['title']) || ! empty($m['date']) || ! empty($m['description']) || ! empty($photoPath)) {
                    $milestones[] = [
                        'title' => $m['title'] ?? '',
                        'date' => $m['date'] ?? '',
                        'description' => $m['description'] ?? '',
                        'photo' => $photoPath,
                    ];
                }
            }
        } elseif ($request->filled('love_story_milestones')) {
            $raw = is_string($request->love_story_milestones) ? json_decode($request->love_story_milestones, true) : $request->love_story_milestones;
            if (is_array($raw)) {
                foreach ($raw as $idx => $item) {
                    $photoPath = $item['photo'] ?? null;
                    if ($request->hasFile("milestone_photos.{$idx}")) {
                        $photoPath = $request->file("milestone_photos.{$idx}")->store('invitations/milestones', 'public');
                    }
                    if (! empty($item['title']) || ! empty($item['date']) || ! empty($item['description']) || ! empty($photoPath)) {
                        $milestones[] = [
                            'title' => $item['title'] ?? '',
                            'date' => $item['date'] ?? '',
                            'description' => $item['description'] ?? '',
                            'photo' => $photoPath,
                        ];
                    }
                }
            }
        }
        $data['love_story_milestones'] = ! empty($milestones) ? $milestones : null;
        unset($data['milestones'], $data['milestone_photos']);

        $oldFiles = [];
        $oldMusic = $invitation->custom_music;

        if ($request->hasFile('bride_photo')) {
            $oldFiles[] = $invitation->bride_photo;
            $data['bride_photo'] = $request->file('bride_photo')->store('invitations/photos', 'public');
        }
        if ($request->hasFile('groom_photo')) {
            $oldFiles[] = $invitation->groom_photo;
            $data['groom_photo'] = $request->file('groom_photo')->store('invitations/photos', 'public');
        }
        if ($request->hasFile('cover_photo')) {
            $oldFiles[] = $invitation->cover_photo;
            $data['cover_photo'] = $request->file('cover_photo')->store('invitations/photos', 'public');
        }
        if ($request->hasFile('gallery_photos')) {
            $existingGallery = is_array($invitation->gallery_photos) ? $invitation->gallery_photos : [];
            foreach ($request->file('gallery_photos') as $photo) {
                $existingGallery[] = $photo->store('invitations/gallery', 'public');
            }
            $data['gallery_photos'] = $existingGallery;
        }

        unset($data['music_file'], $data['remove_music']);

        if ($request->boolean('remove_music')) {
            $data['custom_music'] = null;
        } elseif ($request->hasFile('music_file')) {
            $data['custom_music'] = $request->file('music_file')->store('invitations/music', 'public');
        } elseif (($data['custom_music'] ?? null) === '') {
            $data['custom_music'] = null;
        }

        $oldMilestonePhotos = collect($invitation->love_story_milestones ?? [])
            ->pluck('photo')
            ->filter();

        $invitation->update($data);

        $newMusic = array_key_exists('custom_music', $data) ? $data['custom_music'] : $oldMusic;

        if ($oldMusic && $newMusic !== $oldMusic && str_starts_with($oldMusic, 'invitations/music/')) {
            $this->deleteOldFile($oldMusic);
        }

        foreach (array_filter($oldFiles) as $oldFile) {
            $this->deleteOldFile($oldFile);
        }

        $oldMilestonePhotos
            ->diff(collect($milestones)->pluck('photo')->filter())
            ->each(fn ($photo) => $this->deleteOldFile($photo));

        return redirect()->route('dashboard.invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil diperbarui!');
    }

    public function destroy(WeddingInvitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $invitation->delete();

        return redirect()->route('dashboard.invitations.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }

    private function musicRules(): array
    {
        return [
            'nullable', 'string', 'max:500',
            function (string $attribute, $value, \Closure $fail) {
                if ($value
                    && ! str_starts_with($value, 'http')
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
        if ($path && str_starts_with($path, 'invitations/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
