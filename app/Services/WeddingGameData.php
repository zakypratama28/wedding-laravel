<?php

namespace App\Services;

use App\Models\GameGuestToken;
use App\Models\GamePrize;
use App\Models\WeddingInvitation;

class WeddingGameData
{
    public static function config(): array
    {
        static $config = null;

        if ($config === null) {
            $path = config_path('wedding.json');
            $decoded = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;
            $config = is_array($decoded) ? $decoded : [];
        }

        return $config;
    }

    public function ensurePrizes(WeddingInvitation $invitation)
    {
        if (! $invitation->exists) {
            return collect(self::config()['merchandise'] ?? [])->values()->map(function ($item, $index) {
                return (object) [
                    'id' => $index + 1,
                    'name' => $item['name'] ?? ('Hadiah '.($index + 1)),
                    'description' => $item['description'] ?? '',
                    'stock' => (int) ($item['stock'] ?? 0),
                ];
            });
        }

        if ($invitation->gamePrizes()->exists()) {
            return $invitation->gamePrizes()->orderBy('id')->get();
        }

        foreach (self::config()['merchandise'] ?? [] as $item) {
            $invitation->gamePrizes()->create([
                'name' => $item['name'] ?? 'Merchandise',
                'description' => $item['description'] ?? null,
                'stock' => max(0, (int) ($item['stock'] ?? 0)),
                'weight' => max(1, (int) ($item['weight'] ?? 1)),
                'is_active' => true,
            ]);
        }

        return $invitation->gamePrizes()->orderBy('id')->get();
    }

    public function forInvitation(WeddingInvitation $invitation, ?string $guestName = null, ?string $token = null, bool $demo = false): array
    {
        $config = self::config();
        $couple = $config['couple'] ?? [];
        $events = $config['events'] ?? [];

        $groom = $invitation->groom_name ?: ($couple['groom_name'] ?? 'Dimas');
        $bride = $invitation->bride_name ?: ($couple['bride_name'] ?? 'Elsa');

        $akadDate = $invitation->akad_date?->translatedFormat('l, d F Y')
            ?: ($invitation->wedding_date_formatted ?: ($events['akad_date'] ?? '[ISI] Tanggal Akad'));
        $akadTime = $invitation->akad_time ? substr((string) $invitation->akad_time, 0, 5) : ($events['akad_time'] ?? '[ISI] Jam');
        $resepsiDate = $invitation->wedding_date_formatted ?: ($events['resepsi_date'] ?? '[ISI] Tanggal Resepsi');
        $resepsiTime = $invitation->wedding_time ? substr((string) $invitation->wedding_time, 0, 5) : ($events['resepsi_time'] ?? '[ISI] Jam');

        $venueName = $invitation->venue_name ?: ($events['venue_name'] ?? '[ISI] Nama Lokasi');
        $venueAddress = $invitation->venue_address ?: ($events['venue_address'] ?? '[ISI] Alamat Lokasi');
        $mapsUrl = $invitation->venue_map_link ?: ($events['maps_url'] ?? '');
        if (! $mapsUrl && $venueName && ! str_contains($venueName, '[')) {
            $mapsUrl = 'https://www.google.com/maps?q='.rawurlencode(trim($venueName.' '.$venueAddress));
        }

        $banks = [];
        foreach ([
            [$invitation->bank_name, $invitation->bank_account_number, $invitation->bank_account_name],
            [$invitation->bank_name_2, $invitation->bank_account_number_2, $invitation->bank_account_name_2],
        ] as [$bank, $number, $holder]) {
            if ($bank || $number) {
                $banks[] = ['bank' => $bank ?: 'Bank', 'number' => $number ?: '-', 'holder' => $holder ?: $bride];
            }
        }
        if (! $banks) {
            $banks = $config['banks'] ?? [];
        }

        $qrisPath = $config['qris_image'] ?? null;
        $qrisUrl = ($qrisPath && is_file(public_path($qrisPath))) ? asset($qrisPath) : null;

        $guestName = $guestName && trim($guestName) !== '' ? trim($guestName) : 'Tamu Undangan';

        $greeting = str_replace('[Nama Tamu]', $guestName, $config['greeting_template'] ?? 'Selamat datang, [Nama Tamu]!');

        $prizes = $this->ensurePrizes($invitation)->map(fn ($prize) => [
            'id' => $prize->id,
            'name' => $prize->name,
            'description' => $prize->description,
            'stock' => (int) $prize->stock,
        ])->values()->all();

        return [
            'demo' => $demo,
            'invitation_code' => $invitation->invitation_code,
            'guest_name' => $guestName,
            'token' => $token,
            'couple' => [
                'groom' => $groom,
                'bride' => $bride,
                'title' => trim($groom.' & '.$bride),
                'groom_parents' => [
                    'father' => $invitation->groom_father ?: ($couple['groom_parents']['father'] ?? 'Bapak [ISI]'),
                    'mother' => $invitation->groom_mother ?: ($couple['groom_parents']['mother'] ?? 'Ibu [ISI]'),
                ],
                'bride_parents' => [
                    'father' => $invitation->bride_father ?: ($couple['bride_parents']['father'] ?? 'Bapak [ISI]'),
                    'mother' => $invitation->bride_mother ?: ($couple['bride_parents']['mother'] ?? 'Ibu [ISI]'),
                ],
            ],
            'events' => [
                'akad' => ['title' => 'Akad Nikah', 'date' => $akadDate, 'time' => $akadTime],
                'resepsi' => ['title' => 'Resepsi', 'date' => $resepsiDate, 'time' => $resepsiTime],
                'venue_name' => $venueName,
                'venue_address' => $venueAddress,
                'maps_url' => $mapsUrl,
            ],
            'banks' => $banks,
            'qris_url' => $qrisUrl,
            'gallery' => array_values($invitation->gallery_photo_urls ?? []),
            'greeting' => $greeting,
            'greeting_template' => $config['greeting_template'] ?? 'Selamat datang, [Nama Tamu]!',
            'music_url' => $invitation->background_music_url,
            'music_type' => $invitation->background_music_type,
            'prizes' => $prizes,
            'state_url' => $invitation->invitation_code ? route('game.state', ['code' => $invitation->invitation_code]) : null,
            'spin_url' => $invitation->invitation_code ? route('game.spin', ['code' => $invitation->invitation_code]) : null,
        ];
    }
}
