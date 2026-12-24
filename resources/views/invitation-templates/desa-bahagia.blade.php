@php
    $isDemo = $isDemo ?? false;
    $cfg = \App\Services\WeddingGameData::config()['desa_bahagia'] ?? [];
    $guestValue = trim((string) ($guestName ?? request('to', request('guest', ''))));
    if (in_array($guestValue, ['Tamu Undangan', 'Tamu Spesial'], true)) {
        $guestValue = '';
    }

    $formatTanggal = function ($date) {
        if (! $date) {
            return null;
        }
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $ts = $date->timestamp;

        return $days[date('w', $ts)].', '.date('d', $ts).' '.$months[(int) date('m', $ts)].' '.date('Y', $ts);
    };

    $shortTime = fn ($t) => $t ? substr((string) $t, 0, 5) : null;

    if ($isDemo) {
        $couple = [
            'groom' => [
                'name' => $cfg['couple']['groom'] ?? 'Dimas',
                'full_name' => $cfg['couple']['groom_full'] ?? 'Dimas Pratama',
                'description' => $cfg['couple']['groom_desc'] ?? '',
                'photo' => null,
                'instagram' => '',
            ],
            'bride' => [
                'name' => $cfg['couple']['bride'] ?? 'Rani',
                'full_name' => $cfg['couple']['bride_full'] ?? 'Rani Anggraini',
                'description' => $cfg['couple']['bride_desc'] ?? '',
                'photo' => null,
                'instagram' => '',
            ],
            'title' => ($cfg['couple']['groom'] ?? 'Dimas').' & '.($cfg['couple']['bride'] ?? 'Rani'),
        ];
        $coverDate = $cfg['cover_date'] ?? '07 . 02 . 27';
        $events = $cfg['events'] ?? [];
        $donations = $cfg['donations'] ?? [];
        $story = $cfg['story'] ?? [];
        $gallery = [];
        $wishes = collect($cfg['wishes'] ?? [])->map(fn ($w) => [
            'id' => $w['id'] ?? uniqid(),
            'name' => $w['name'] ?? 'Tamu',
            'confirmation' => $w['confirmation'] ?? 'Hadir',
            'message' => $w['message'] ?? '',
            'created_at' => $w['created_at'] ?? null,
        ])->all();
        $welcome = $cfg['welcome'] ?? 'Selamat datang! Terima kasih sudah datang ke undangan pernikahan kami.';
        $huntMessage = $cfg['hunt_message'] ?? "Selamat! Kamu menemukan semua bunga tersembunyi.\nTerima kasih sudah menjelajahi Desa Bahagia kami.";
        $rsvpUrl = null;
        $defaultMusic = ! empty($cfg['music_url'])
            ? asset($cfg['music_url'])
            : asset('music/Christina-Perri-A-Thousand-Years-The-Piano-Guys.m4a');
        $musicUrl = $defaultMusic;
    } else {
        $parentDesc = function ($father, $mother, $childWord) {
            $formatParent = function ($role, $name) {
                $name = trim((string) $name);
                if ($name === '') {
                    return '';
                }

                return preg_match('/^(Bapak|Ibu)\b/i', $name) ? $name : $role.' '.$name;
            };
            $parts = array_values(array_filter([
                $formatParent('Bapak', $father),
                $formatParent('Ibu', $mother),
            ]));
            if (! $parts) {
                return '';
            }

            return $childWord.' dari '.implode(' & ', $parts);
        };
        $photoUrl = fn ($path) => $path ? (str_starts_with($path, 'http') ? $path : asset('storage/'.$path)) : null;

        $groomName = $invitation->groom_name ?: 'Mempelai';
        $brideName = $invitation->bride_name ?: 'Mempelai';
        $couple = [
            'groom' => [
                'name' => $groomName,
                'full_name' => $groomName,
                'description' => $parentDesc($invitation->groom_father, $invitation->groom_mother, 'Putra'),
                'photo' => $photoUrl($invitation->groom_photo),
                'instagram' => ltrim((string) $invitation->groom_instagram, '@'),
            ],
            'bride' => [
                'name' => $brideName,
                'full_name' => $brideName,
                'description' => $parentDesc($invitation->bride_father, $invitation->bride_mother, 'Putri'),
                'photo' => $photoUrl($invitation->bride_photo),
                'instagram' => ltrim((string) $invitation->bride_instagram, '@'),
            ],
            'title' => $groomName.' & '.$brideName,
        ];

        $dateForCover = $invitation->wedding_date ?: $invitation->akad_date;
        $coverDate = $dateForCover
            ? $dateForCover->format('d').' . '.$dateForCover->format('m').' . '.$dateForCover->format('y')
            : ($cfg['cover_date'] ?? '');

        $mapUrl = $invitation->venue_map_link ?: null;
        if (! $mapUrl && $invitation->venue_name) {
            $mapUrl = 'https://www.google.com/maps?q='.rawurlencode(trim($invitation->venue_name.' '.$invitation->venue_address));
        }
        $fullVenueAddress = fn ($address = null) => trim(
            ($invitation->venue_name ?: '').
            (($invitation->venue_name && ($address ?: $invitation->venue_address)) ? ', ' : '').
            ($address ?: $invitation->venue_address ?: '')
        );
        $events = [];
        if ($invitation->akad_date || $invitation->akad_time) {
            $events[] = [
                'name' => 'Akad Nikah',
                'date' => $formatTanggal($invitation->akad_date ?: $invitation->wedding_date) ?: '',
                'start_time' => $shortTime($invitation->akad_time) ?: '',
                'end_time' => '',
                'timezone' => 'WIB',
                'address' => $fullVenueAddress(),
                'map_url' => $mapUrl,
            ];
        }
        if ($invitation->wedding_date || $invitation->wedding_time) {
            $events[] = [
                'name' => 'Resepsi',
                'date' => $formatTanggal($invitation->wedding_date) ?: '',
                'start_time' => $shortTime($invitation->wedding_time) ?: '',
                'end_time' => '',
                'timezone' => 'WIB',
                'address' => $fullVenueAddress($invitation->reception_address),
                'map_url' => $mapUrl,
            ];
        }

        $donations = [];
        foreach ([
            [$invitation->bank_name, $invitation->bank_account_number, $invitation->bank_account_name],
            [$invitation->bank_name_2, $invitation->bank_account_number_2, $invitation->bank_account_name_2],
        ] as [$bank, $number, $holder]) {
            if ($bank || $number) {
                $donations[] = [
                    'name' => $holder ?: $brideName,
                    'bank' => $bank ?: 'Bank',
                    'number' => trim((string) $number) ?: '-',
                    'holder' => $holder ?: $brideName,
                ];
            }
        }

        $story = collect($invitation->love_story_milestones ?? [])->map(fn ($m) => [
            'date' => $m['date'] ?? '',
            'title' => $m['title'] ?? '',
            'text' => $m['description'] ?? ($m['text'] ?? ''),
        ])->filter(fn ($m) => $m['title'] !== '')->values()->all();
        if (! $story && trim((string) $invitation->love_story) !== '') {
            $story[] = ['date' => '', 'title' => 'Cerita Kami', 'text' => $invitation->love_story];
        }

        $gallery = collect($invitation->gallery_photos ?? [])->map(fn ($path) => [
            'image' => str_starts_with($path, 'http') ? $path : asset('storage/'.$path),
        ])->values()->all();

        $wishes = collect($invitation->wishes ?? [])->filter(fn ($w) => trim((string) $w->message) !== '')->map(fn ($w) => [
            'id' => $w->id,
            'name' => $w->guest_name ?: 'Tamu',
            'confirmation' => 'Hadir',
            'message' => $w->message,
            'created_at' => $w->created_at?->toIso8601String(),
        ])->values()->all();

        $welcome = $cfg['welcome'] ?? 'Selamat datang! Terima kasih sudah datang ke undangan pernikahan kami.';
        $huntMessage = $cfg['hunt_message'] ?? "Selamat! Kamu menemukan semua bunga tersembunyi.\nTerima kasih sudah menjelajahi Desa Bahagia kami.";
        $rsvpUrl = $invitation->invitation_code ? route('invitation.rsvp', $invitation->invitation_code) : null;
        $musicUrl = $invitation->background_music_url ?: (! empty($cfg['music_url']) ? asset($cfg['music_url']) : null);
    }

    $desaData = [
        'demo' => $isDemo,
        'order_id' => $isDemo ? 'game-demo' : ($invitation->invitation_code ?: (string) $invitation->id),
        'guest_name' => $guestValue,
        'couple' => $couple,
        'cover_date' => $coverDate,
        'events' => array_values($events),
        'donations' => array_values($donations),
        'qris_url' => $cfg['qris_url'] ?? null,
        'story' => array_values($story),
        'gallery' => array_values($gallery),
        'wishes' => array_values($wishes),
        'welcome' => $welcome,
        'hunt_message' => $huntMessage,
        'rsvp_url' => $rsvpUrl,
        'csrf' => csrf_token(),
        'music_url' => $musicUrl,
        'img_base' => asset('assets/themes/desa-bahagia/img'),
    ];
@endphp
<!DOCTYPE html>
<html lang="id" dir="ltr" class="scrollbar-none">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ $desaData['csrf'] }}">
    <meta name="theme-color" content="#241a12">
    <title>Undangan Pernikahan {{ $desaData['couple']['title'] }} - Desa Bahagia</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo-weddintation.svg') }}">
    @php
        $assetUrl = fn (string $path) => asset($path).'?v='.(@filemtime(public_path($path)) ?: '1');
    @endphp
    <link rel="stylesheet" href="{{ $assetUrl('assets/themes/desa-bahagia/css/tailwind.css') }}">
    <link rel="stylesheet" href="{{ $assetUrl('assets/themes/desa-bahagia/css/global.css') }}">
    <link rel="stylesheet" href="{{ $assetUrl('assets/themes/desa-bahagia/css/village.css') }}">
    <style>
        html, body { margin: 0; padding: 0; width: 100%; height: 100%; overflow: hidden; background: #241a12; }
        #desaBahagiaRoot { width: 100%; }
        #vbStage { height: 100vh; height: 100dvh; }
    </style>
</head>
<body class="__variable_efc60d __variable_ffcd1a font-inter">
    <div id="desaBahagiaRoot" class="game-village_backdrop__I0Fp0 __variable_54bc72">
        <div class="game-village_stage__jVdzb" id="vbStage">
            <div class="game-village_viewport__6cz9a" id="vbViewport">
                <div class="absolute inset-0 grid place-items-center text-sm text-[color:var(--cream)]">Menyiapkan undangan...</div>
            </div>
        </div>
    </div>
    <script>
        window.__DESA_BAHAGIA__ = @json($desaData);
    </script>
    <script src="{{ $assetUrl('assets/themes/desa-bahagia/js/game.js') }}" defer></script>
</body>
</html>
