@php
    $isDemo = $isDemo ?? false;
    $gameData = app(\App\Services\WeddingGameData::class)->forInvitation(
        $invitation,
        $guestName ?? request('to', request('guest', 'Tamu Undangan')),
        request('token'),
        $isDemo
    );
    $artDefaults = \App\Services\WeddingGameData::config()['pixel_art_game'] ?? [];
    $guestValue = trim((string) ($guestName ?? ''));
    if ($guestValue === '' || $guestValue === 'Tamu Undangan') {
        $guestValue = 'Tamu Spesial';
    }
    $guestPrefill = $guestValue !== 'Tamu Spesial' ? $guestValue : '';

    $formatDate = function ($date) {
        if (! $date) {
            return null;
        }
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $ts = $date->timestamp;

        return $days[date('w', $ts)].', '.date('d', $ts).' '.$months[(int) date('m', $ts)].' '.date('Y', $ts);
    };
    $shortTime = fn ($t) => $t ? substr((string) $t, 0, 5) : null;

    $couple = $isDemo ? [
        'groom' => $artDefaults['couple']['groom'] ?? 'Dimas',
        'bride' => $artDefaults['couple']['bride'] ?? 'Elsa',
        'groom_title' => $artDefaults['couple']['groom_title'] ?? 'Dimas Pratama, S.Kom',
        'bride_title' => $artDefaults['couple']['bride_title'] ?? 'Elsa Maharani, S.Pd',
    ] : [
        'groom' => $gameData['couple']['groom'] ?? 'Dimas',
        'bride' => $gameData['couple']['bride'] ?? 'Elsa',
        'groom_title' => $gameData['couple']['groom'] ?? 'Dimas',
        'bride_title' => $gameData['couple']['bride'] ?? 'Elsa',
    ];

    $events = $isDemo ? ($artDefaults['events'] ?? []) : [
        'akad' => [
            'date' => $formatDate($invitation->akad_date) ?: $formatDate($invitation->wedding_date) ?: '-',
            'time' => $shortTime($invitation->akad_time) ? $shortTime($invitation->akad_time).' WIB' : '-',
        ],
        'resepsi' => [
            'date' => $formatDate($invitation->wedding_date) ?: '-',
            'time' => $shortTime($invitation->wedding_time) ? $shortTime($invitation->wedding_time).' WIB' : '-',
        ],
    ];

    if ($isDemo) {
        $venue = $artDefaults['venue'] ?? [];
    } else {
        $venueName = $gameData['events']['venue_name'] ?? '-';
        $venueAddress = $gameData['events']['venue_address'] ?? '-';
        $mapsUrl = $gameData['events']['maps_url'] ?? '';
        if (! $mapsUrl) {
            $mapsUrl = 'https://www.google.com/maps?q='.rawurlencode(trim($venueName.' '.$venueAddress));
        }
        $calendarUrl = $artDefaults['venue']['calendar_url'] ?? '';
        if ($invitation->wedding_date) {
            $start = $invitation->wedding_date->copy()->setTimeFromTimeString($shortTime($invitation->akad_time) ?: '08:00')->subHours(7)->format('Ymd\THis\Z');
            $end = $invitation->wedding_date->copy()->setTimeFromTimeString($shortTime($invitation->wedding_time) ?: '11:00')->subHours(7)->format('Ymd\THis\Z');
            $calendarUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text='.rawurlencode('Pernikahan '.$couple['groom'].' & '.$couple['bride']).'&dates='.$start.'/'.$end.'&location='.rawurlencode(trim($venueName.' '.$venueAddress));
        }
        $venue = [
            'name' => $venueName,
            'address' => $venueAddress,
            'maps_url' => $mapsUrl,
            'calendar_url' => $calendarUrl,
            'map_label' => (string) str($venueName)->limit(17, ''),
            'map_road' => (string) str($venueAddress)->limit(21, ''),
        ];
    }

    $banks = $isDemo ? ($artDefaults['banks'] ?? []) : collect($gameData['banks'] ?? [])->map(fn ($b) => [
        'bank' => $b['bank'] ?? 'Bank',
        'number' => $b['number'] ?? '-',
        'raw' => preg_replace('/\D+/', '', (string) ($b['number'] ?? '')),
        'holder' => $b['holder'] ?? '',
    ])->values()->all();
    $ewallet = $isDemo ? ($artDefaults['ewallet'] ?? null) : null;

    $galleryItems = $artDefaults['gallery'] ?? [];
    if (! $isDemo) {
        foreach (array_values($invitation->gallery_photos ?? []) as $i => $path) {
            if (! isset($galleryItems[$i])) {
                $galleryItems[$i] = ['title' => 'Kenangan '.($i + 1), 'date' => '', 'desc' => '', 'bg' => '#81b29a', 'scene' => $i % 5];
            }
            $galleryItems[$i]['photo'] = str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
        }
    }

    $prizes = $isDemo
        ? array_map(fn ($name) => ['id' => null, 'name' => $name, 'stock' => 1, 'description' => ''], $artDefaults['prizes'] ?? [])
        : ($gameData['prizes'] ?? []);

    $rsvpList = $isDemo ? ($artDefaults['rsvp_list'] ?? []) : collect($invitation->wishes ?? [])->map(fn ($w) => [
        'name' => $w->guest_name,
        'status' => 'Ucapan',
        'msg' => $w->message,
    ])->values()->all();

    $pixelArt = [
        'demo' => $isDemo,
        'token' => $gameData['token'],
        'state_url' => $gameData['state_url'],
        'spin_url' => $gameData['spin_url'],
        'rsvp_url' => (! $isDemo && $invitation->invitation_code) ? route('invitation.rsvp', $invitation->invitation_code) : null,
        'csrf' => csrf_token(),
        'guest_name' => $guestValue,
        'couple' => $couple,
        'events' => $events,
        'venue' => $venue,
        'banks' => $banks,
        'ewallet' => $ewallet,
        'gallery' => array_values($galleryItems),
        'prizes' => $prizes,
        'rsvp_list' => $rsvpList,
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="csrf-token" content="{{ $pixelArt['csrf'] }}" />
  <title>Undangan Pernikahan {{ $couple['groom'] }} &amp; {{ $couple['bride'] }} - Pixel Game</title>
  <!-- Google Fonts: Pixel Art Style -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-dark: #2c1e16;
      --cream: #fff8e7;
      --cream-dark: #f2e2c4;
      --gold: #f5b942;
      --gold-dark: #c98a18;
      --pink: #ff6b8b;
      --pink-dark: #d14364;
      --green: #4e8c57;
      --green-dark: #2f5e36;
      --brown: #5c3a21;
      --brown-light: #8c5a35;
      --font-pixel: 'Press Start 2P', monospace;
      --font-body: 'VT323', monospace;
    }

    * {
      box-sizing: border-box;
      user-select: none;
      -webkit-user-select: none;
      -webkit-tap-highlight-color: transparent;
    }

    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100dvh;
      overflow: hidden;
      background-color: #3f6e49;
      font-family: var(--font-body);
      color: var(--bg-dark);
      touch-action: none;
    }

    /* Pixel Box & Button Utilities */
    .pixel-box {
      background: var(--cream);
      border: 4px solid var(--brown);
      box-shadow: 0 6px 0 rgba(44, 30, 22, 0.35), inset 0 0 0 3px var(--cream-dark);
      border-radius: 8px;
    }

    .pixel-btn {
      font-family: var(--font-pixel);
      font-size: 11px;
      line-height: 1.4;
      padding: 12px 16px;
      background: var(--gold);
      color: var(--bg-dark);
      border: 3px solid var(--brown);
      border-radius: 8px;
      box-shadow: 0 4px 0 var(--brown), inset 0 3px 0 rgba(255,255,255,0.45);
      cursor: pointer;
      transition: transform 0.08s, box-shadow 0.08s, filter 0.15s;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-decoration: none;
    }

    .pixel-btn:hover {
      filter: brightness(1.06);
    }

    .pixel-btn:active {
      transform: translateY(3px);
      box-shadow: 0 1px 0 var(--brown);
    }

    .pixel-btn.pink {
      background: var(--pink);
      color: #fff;
      text-shadow: 1px 1px 0 var(--pink-dark);
    }

    .pixel-btn.green {
      background: var(--green);
      color: #fff;
      text-shadow: 1px 1px 0 var(--green-dark);
    }

    .pixel-btn.secondary {
      background: var(--cream-dark);
      color: var(--brown);
    }

    .pixel-title {
      font-family: var(--font-pixel);
      letter-spacing: 0.5px;
    }

    /* ================= LOADING SCREEN ================= */
    #loading-screen {
      position: fixed;
      inset: 0;
      z-index: 100;
      background: linear-gradient(180deg, #4b7d55 0%, #75a87a 55%, #f4d3a1 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
      text-align: center;
      transition: opacity 0.5s ease;
    }

    .loading-card {
      width: 100%;
      max-width: 440px;
      padding: 28px 20px;
      position: relative;
    }

    .pixel-heart-pulse {
      font-size: 42px;
      animation: pulse 0.9s infinite alternate;
      margin-bottom: 10px;
      display: inline-block;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      100% { transform: scale(1.18); }
    }

    .loading-subtitle {
      font-family: var(--font-pixel);
      font-size: 10px;
      color: var(--brown-light);
      margin-bottom: 10px;
      letter-spacing: 2px;
    }

    .loading-names {
      font-family: var(--font-pixel);
      font-size: clamp(18px, 5vw, 24px);
      color: var(--pink-dark);
      text-shadow: 2px 2px 0 #fff, 4px 4px 0 rgba(92,58,33,0.2);
      margin: 0 0 18px 0;
      line-height: 1.5;
    }

    .progress-outer {
      width: 100%;
      height: 24px;
      background: var(--bg-dark);
      border: 3px solid var(--brown);
      border-radius: 6px;
      padding: 3px;
      margin: 12px 0 8px 0;
      overflow: hidden;
    }

    .progress-inner {
      height: 100%;
      width: 0%;
      background: repeating-linear-gradient(
        45deg,
        var(--pink),
        var(--pink) 8px,
        #ff8fa8 8px,
        #ff8fa8 16px
      );
      transition: width 0.12s linear;
      border-radius: 3px;
    }

    #loading-status {
      font-size: 20px;
      color: var(--brown);
      margin-bottom: 14px;
    }

    /* ================= CHARACTER SELECT ================= */
    #char-select-screen {
      position: fixed;
      inset: 0;
      z-index: 90;
      background: linear-gradient(180deg, #548c60 0%, #8bc28c 60%, #e6d1a3 100%);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
      overflow-y: auto;
    }

    .select-card {
      width: 100%;
      max-width: 500px;
      padding: 20px;
      text-align: center;
      margin: auto;
    }

    .input-pixel {
      width: 100%;
      font-family: var(--font-body);
      font-size: 22px;
      padding: 8px 12px;
      border: 3px solid var(--brown);
      border-radius: 6px;
      background: #fff;
      color: var(--bg-dark);
      outline: none;
      margin-bottom: 14px;
      text-align: center;
    }

    .input-pixel:focus {
      border-color: var(--pink);
      box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.25);
    }

    .char-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 18px;
    }

    .char-option {
      background: var(--cream-dark);
      border: 4px solid var(--brown-light);
      border-radius: 10px;
      padding: 12px 8px;
      cursor: pointer;
      transition: transform 0.15s, border-color 0.15s, background 0.15s;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .char-option.selected {
      background: #fff3d1;
      border-color: var(--pink);
      box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.35), 0 5px 0 var(--brown);
      transform: translateY(-3px);
    }

    .char-preview-canvas {
      width: 84px;
      height: 96px;
      image-rendering: pixelated;
      background: rgba(255,255,255,0.65);
      border: 2px dashed var(--brown-light);
      border-radius: 8px;
      margin-bottom: 8px;
    }

    /* ================= GAME VIEWPORT & HUD ================= */
    #game-container {
      position: relative;
      width: 100%;
      height: 100dvh;
      display: none;
      overflow: hidden;
    }

    #game-canvas {
      display: block;
      width: 100%;
      height: 100%;
      image-rendering: pixelated;
    }

    /* Top HUD */
    #hud-top {
      position: absolute;
      top: 10px;
      left: 10px;
      right: 10px;
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      justify-content: space-between;
      gap: 8px;
      pointer-events: none;
      z-index: 20;
    }

    .hud-left {
      display: flex;
      align-items: center;
      gap: 8px;
      pointer-events: auto;
    }

    .hud-badge {
      background: var(--cream);
      border: 3px solid var(--brown);
      border-radius: 8px;
      padding: 5px 10px;
      box-shadow: 0 3px 0 rgba(44,30,22,0.35);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    #hud-avatar {
      width: 28px;
      height: 28px;
      image-rendering: pixelated;
      background: #e9d8b4;
      border: 2px solid var(--brown);
      border-radius: 4px;
    }

    .hud-name {
      font-family: var(--font-pixel);
      font-size: 9px;
      color: var(--bg-dark);
      max-width: 110px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .hud-couple {
      font-size: 16px;
      color: var(--pink-dark);
      font-weight: bold;
      line-height: 1;
    }

    /* Progress Bar 5 Stations */
    .hud-progress {
      display: flex;
      align-items: center;
      gap: 4px;
      background: var(--cream);
      border: 3px solid var(--brown);
      border-radius: 8px;
      padding: 5px 8px;
      box-shadow: 0 3px 0 rgba(44,30,22,0.35);
      pointer-events: auto;
    }

    .pos-dot {
      width: 24px;
      height: 24px;
      border-radius: 5px;
      border: 2px solid var(--brown);
      background: var(--cream-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      position: relative;
      cursor: pointer;
    }

    .pos-dot.done {
      background: #77d484;
      border-color: var(--green-dark);
    }

    .pos-dot.next {
      background: #ffe082;
      animation: bounceDot 0.8s infinite alternate;
    }

    @keyframes bounceDot {
      0% { transform: translateY(0); }
      100% { transform: translateY(-3px); }
    }

    .hud-right {
      display: flex;
      align-items: center;
      gap: 6px;
      pointer-events: auto;
    }

    .icon-btn {
      width: 38px;
      height: 38px;
      padding: 0;
      font-size: 16px;
      background: var(--gold);
      border: 3px solid var(--brown);
      border-radius: 8px;
      box-shadow: 0 3px 0 var(--brown);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .icon-btn:active {
      transform: translateY(2px);
      box-shadow: 0 1px 0 var(--brown);
    }

    /* Next Target Hint Banner */
    #direction-hint {
      position: absolute;
      top: 62px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(44, 30, 22, 0.82);
      color: #fff8e7;
      border: 2px solid var(--gold);
      border-radius: 20px;
      padding: 4px 14px;
      font-size: 18px;
      letter-spacing: 0.5px;
      pointer-events: none;
      z-index: 18;
      white-space: nowrap;
      box-shadow: 0 3px 8px rgba(0,0,0,0.25);
    }

    /* ================= VIRTUAL CONTROLS ================= */
    #controls-layer {
      position: absolute;
      bottom: 14px;
      left: 14px;
      right: 14px;
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      pointer-events: none;
      z-index: 25;
    }

    /* Virtual Analog Joystick */
    .analog-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      pointer-events: auto;
    }

    #analog-base {
      width: 112px;
      height: 112px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,248,231,0.35) 0%, rgba(92,58,33,0.55) 100%);
      border: 4px solid rgba(245, 185, 66, 0.85);
      box-shadow: 0 5px 12px rgba(0,0,0,0.35), inset 0 0 10px rgba(0,0,0,0.3);
      position: relative;
      touch-action: none;
      cursor: grab;
    }

    #analog-base::before, #analog-base::after {
      content: '';
      position: absolute;
      background: rgba(255, 248, 231, 0.35);
      pointer-events: none;
    }
    #analog-base::before {
      top: 50%; left: 16px; right: 16px; height: 2px; transform: translateY(-50%);
    }
    #analog-base::after {
      left: 50%; top: 16px; bottom: 16px; width: 2px; transform: translateX(-50%);
    }

    #analog-knob {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: radial-gradient(circle at 35% 35%, #ffe699, var(--gold) 65%, var(--gold-dark));
      border: 3px solid var(--brown);
      box-shadow: 0 4px 6px rgba(0,0,0,0.4);
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      pointer-events: none;
    }

    .ctrl-label {
      font-family: var(--font-pixel);
      font-size: 8px;
      color: #fff;
      text-shadow: 1px 1px 0 #000, -1px -1px 0 #000;
      margin-top: 6px;
      letter-spacing: 1px;
    }

    /* Right Action & Jump Buttons */
    .right-controls {
      display: flex;
      align-items: flex-end;
      gap: 14px;
      pointer-events: auto;
    }

    .round-btn-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .round-btn {
      width: 68px;
      height: 68px;
      border-radius: 50%;
      border: 4px solid var(--brown);
      font-family: var(--font-pixel);
      font-size: 9px;
      color: var(--bg-dark);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 3px;
      cursor: pointer;
      box-shadow: 0 5px 0 var(--brown), inset 0 4px 0 rgba(255,255,255,0.45);
      transition: transform 0.08s, box-shadow 0.08s, opacity 0.2s;
      touch-action: manipulation;
    }

    .round-btn:active {
      transform: translateY(4px);
      box-shadow: 0 1px 0 var(--brown);
    }

    #btn-jump {
      width: 74px;
      height: 74px;
      background: radial-gradient(circle at 35% 30%, #ffe699, var(--gold) 70%);
    }

    #btn-action {
      background: radial-gradient(circle at 35% 30%, #f5e6cc, #d4bc94 70%);
      opacity: 0.65;
    }

    #btn-action.active {
      opacity: 1;
      background: radial-gradient(circle at 35% 30%, #ff9eb5, var(--pink) 70%);
      color: #fff;
      text-shadow: 1px 1px 0 var(--pink-dark);
      animation: actionPulse 0.7s infinite alternate;
    }

    @keyframes actionPulse {
      0% { transform: scale(1); box-shadow: 0 5px 0 var(--brown), 0 0 0 0 rgba(255,107,139,0.7); }
      100% { transform: scale(1.07); box-shadow: 0 5px 0 var(--brown), 0 0 0 12px rgba(255,107,139,0); }
    }

    /* ================= MODALS ================= */
    #modal-backdrop {
      position: fixed;
      inset: 0;
      z-index: 60;
      background: rgba(25, 18, 14, 0.72);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 14px;
      backdrop-filter: blur(2px);
    }

    .modal-window {
      width: 100%;
      max-width: 540px;
      max-height: 88dvh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      animation: popIn 0.22s ease-out;
    }

    @keyframes popIn {
      0% { transform: scale(0.88); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    .modal-header {
      background: var(--brown);
      color: var(--cream);
      padding: 12px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 4px solid var(--bg-dark);
    }

    .modal-header h2 {
      margin: 0;
      font-family: var(--font-pixel);
      font-size: 12px;
      line-height: 1.4;
      color: var(--gold);
    }

    .modal-close {
      background: var(--pink);
      color: #fff;
      border: 2px solid #fff;
      border-radius: 6px;
      width: 30px;
      height: 30px;
      font-family: var(--font-pixel);
      font-size: 12px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-body {
      padding: 16px;
      overflow-y: auto;
      font-size: 20px;
      line-height: 1.35;
      color: var(--bg-dark);
    }

    .info-card {
      background: #fff;
      border: 3px solid var(--brown-light);
      border-radius: 8px;
      padding: 12px;
      margin-bottom: 12px;
    }

    .tab-row {
      display: flex;
      gap: 6px;
      margin-bottom: 12px;
      flex-wrap: wrap;
    }

    .tab-btn {
      flex: 1;
      min-width: 80px;
      font-family: var(--font-pixel);
      font-size: 9px;
      padding: 9px 6px;
      background: var(--cream-dark);
      border: 3px solid var(--brown);
      border-radius: 6px;
      cursor: pointer;
    }

    .tab-btn.active {
      background: var(--gold);
      box-shadow: inset 0 2px 0 rgba(255,255,255,0.5);
    }

    .nominal-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 8px;
      margin-bottom: 10px;
    }

    .nominal-btn {
      font-family: var(--font-body);
      font-size: 21px;
      font-weight: bold;
      padding: 6px;
      background: #fff;
      border: 3px solid var(--brown-light);
      border-radius: 6px;
      cursor: pointer;
    }

    .nominal-btn.active {
      background: #ffe082;
      border-color: var(--pink);
    }

    /* Gallery Canvas */
    #gallery-canvas {
      width: 100%;
      height: auto;
      aspect-ratio: 16 / 10;
      border: 4px solid var(--brown);
      border-radius: 8px;
      image-rendering: pixelated;
      background: #222;
      display: block;
    }

    .gallery-thumbs {
      display: flex;
      gap: 6px;
      justify-content: center;
      margin-top: 10px;
      flex-wrap: wrap;
    }

    .thumb-dot {
      padding: 4px 10px;
      font-family: var(--font-pixel);
      font-size: 9px;
      border: 2px solid var(--brown);
      border-radius: 6px;
      background: var(--cream-dark);
      cursor: pointer;
    }

    .thumb-dot.active {
      background: var(--pink);
      color: #fff;
    }

    /* Spin Wheel */
    .wheel-wrap {
      position: relative;
      width: 260px;
      height: 260px;
      margin: 8px auto 14px auto;
    }

    #wheel-canvas {
      width: 100%;
      height: 100%;
      display: block;
    }

    .wheel-pointer {
      position: absolute;
      top: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 0;
      border-left: 14px solid transparent;
      border-right: 14px solid transparent;
      border-top: 24px solid var(--pink-dark);
      filter: drop-shadow(0 3px 0 #fff);
      z-index: 5;
    }

    .ticket-box {
      background: linear-gradient(135deg, #fff9e6, #ffe8b3);
      border: 4px dashed var(--pink-dark);
      border-radius: 10px;
      padding: 14px;
      text-align: center;
      margin-top: 10px;
    }

    /* ================= RPG DIALOGUE BOX ================= */
    #rpg-dialogue {
      position: fixed;
      bottom: 16px;
      left: 50%;
      transform: translateX(-50%);
      width: calc(100% - 24px);
      max-width: 620px;
      z-index: 55;
      display: none;
      padding: 14px;
    }

    .rpg-row {
      display: flex;
      gap: 12px;
      align-items: flex-start;
    }

    #rpg-portrait {
      width: 64px;
      height: 64px;
      flex-shrink: 0;
      border: 3px solid var(--brown);
      border-radius: 8px;
      background: #ffe9f0;
      image-rendering: pixelated;
    }

    .rpg-content {
      flex: 1;
      min-width: 0;
    }

    .rpg-speaker {
      font-family: var(--font-pixel);
      font-size: 11px;
      color: var(--pink-dark);
      margin-bottom: 6px;
    }

    .rpg-text {
      font-size: 21px;
      line-height: 1.3;
      min-height: 54px;
      margin-bottom: 10px;
    }

    .rpg-actions {
      display: flex;
      justify-content: flex-end;
      gap: 8px;
      flex-wrap: wrap;
    }

    /* Toast Notification */
    #toast {
      position: fixed;
      top: 76px;
      left: 50%;
      transform: translateX(-50%) translateY(-20px);
      background: var(--green-dark);
      color: #fff;
      border: 3px solid #fff;
      border-radius: 8px;
      padding: 8px 16px;
      font-family: var(--font-pixel);
      font-size: 10px;
      z-index: 120;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s, transform 0.25s;
      box-shadow: 0 4px 12px rgba(0,0,0,0.35);
      text-align: center;
    }

    #toast.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    /* Guestbook List */
    .wish-item {
      background: #fff;
      border: 2px solid var(--brown-light);
      border-radius: 6px;
      padding: 8px 10px;
      margin-bottom: 8px;
    }

    /* Responsive tweaks for small phones */
    @media (max-width: 420px) {
      #analog-base { width: 98px; height: 98px; }
      #analog-knob { width: 40px; height: 40px; }
      .round-btn { width: 60px; height: 60px; font-size: 8px; }
      #btn-jump { width: 66px; height: 66px; }
      .hud-progress { padding: 4px 5px; gap: 3px; }
      .pos-dot { width: 21px; height: 21px; font-size: 11px; }
    }
  </style>
</head>
<body>

  <!-- ==================== 1. LOADING SCREEN ==================== -->
  <div id="loading-screen">
    <div class="pixel-box loading-card">
      <div class="pixel-heart-pulse">💍❤️</div>
      <div class="loading-subtitle">THE WEDDING OF</div>
      <h1 class="loading-names">{{ strtoupper($couple['groom']) }} &amp; {{ strtoupper($couple['bride']) }}</h1>
      <div class="progress-outer">
        <div class="progress-inner" id="loading-bar"></div>
      </div>
      <div id="loading-status">Memuat Dunia Pernikahan... 0%</div>
      <button id="btn-start-adventure" class="pixel-btn pink" style="display:none; width:100%;" onclick="goToCharSelect()">
        ▶ MULAI PETUALANGAN
      </button>
    </div>
  </div>

  <!-- ==================== 2. CHARACTER SELECT ==================== -->
  <div id="char-select-screen">
    <div class="pixel-box select-card">
      <div class="loading-subtitle" style="margin-bottom:6px;">SELAMAT DATANG TAMU UNDANGAN</div>
      <h2 class="pixel-title" style="font-size:15px; color:var(--pink-dark); margin:0 0 14px 0;">PILIH KARAKTER KAMU</h2>

      <label for="guest-name-input" style="display:block; font-size:20px; margin-bottom:4px; color:var(--brown);">
        Nama Kamu (Opsional):
      </label>
      <input type="text" id="guest-name-input" class="input-pixel" placeholder="Tamu Spesial" maxlength="22" value="{{ $guestPrefill }}" />

      <div class="char-grid">
        <div class="char-option selected" id="opt-male" onclick="selectGender('male')">
          <canvas id="preview-male" class="char-preview-canvas" width="42" height="48"></canvas>
          <div class="pixel-title" style="font-size:10px; color:var(--bg-dark);">PRIA</div>
          <div style="font-size:17px; color:var(--brown-light);">Jas Formal</div>
        </div>
        <div class="char-option" id="opt-female" onclick="selectGender('female')">
          <canvas id="preview-female" class="char-preview-canvas" width="42" height="48"></canvas>
          <div class="pixel-title" style="font-size:10px; color:var(--bg-dark);">WANITA</div>
          <div style="font-size:17px; color:var(--brown-light);">Gaun Pesta</div>
        </div>
      </div>

      <button class="pixel-btn green" style="width:100%; font-size:12px;" onclick="startGame()">
        🎮 MASUK KE GAME
      </button>
      <div style="font-size:17px; color:var(--brown-light); margin-top:10px;">
        Gunakan Analog / Panah Keyboard untuk berjalan &amp; melompat!
      </div>
    </div>
  </div>

  <!-- ==================== 3. MAIN GAME CONTAINER ==================== -->
  <div id="game-container">
    <canvas id="game-canvas"></canvas>

    <!-- Top HUD -->
    <div id="hud-top">
      <div class="hud-left">
        <div class="hud-badge">
          <canvas id="hud-avatar" width="16" height="16"></canvas>
          <div>
            <div class="hud-name" id="hud-guest-name">Tamu Spesial</div>
            <div class="hud-couple">{{ $couple['groom'] }} &amp; {{ $couple['bride'] }}</div>
          </div>
        </div>
      </div>

      <div class="hud-progress" id="hud-progress" title="Progres Pos Undangan">
        <div class="pos-dot next" id="dot-0" title="1. Papan Mading" onclick="focusHint(0)">📋</div>
        <div class="pos-dot" id="dot-1" title="2. Galeri Foto" onclick="focusHint(1)">🖼️</div>
        <div class="pos-dot" id="dot-2" title="3. Kotak Hadiah" onclick="focusHint(2)">🎁</div>
        <div class="pos-dot" id="dot-3" title="4. Putar Hadiah" onclick="focusHint(3)">🎡</div>
        <div class="pos-dot" id="dot-4" title="5. Pelaminan" onclick="focusHint(4)">💑</div>
      </div>

      <div class="hud-right">
        <button class="icon-btn" id="btn-audio" onclick="toggleAudio()" title="Musik / Suara">🔊</button>
      </div>
    </div>

    <!-- Direction Hint -->
    <div id="direction-hint">➡ Jalan ke kanan menuju Papan Mading Undangan</div>

    <!-- Bottom Controls -->
    <div id="controls-layer">
      <!-- Virtual Analog Joystick -->
      <div class="analog-wrapper">
        <div id="analog-base">
          <div id="analog-knob"></div>
        </div>
        <div class="ctrl-label">ANALOG</div>
      </div>

      <!-- Action & Jump Buttons -->
      <div class="right-controls">
        <div class="round-btn-wrap">
          <button id="btn-action" class="round-btn" onclick="triggerInteraction()">
            <span style="font-size:18px;">✨</span>
            <span>BUKA</span>
          </button>
          <div class="ctrl-label">AKSI</div>
        </div>
        <div class="round-btn-wrap">
          <button id="btn-jump" class="round-btn">
            <span style="font-size:18px;">▲</span>
            <span>LOMPAT</span>
          </button>
          <div class="ctrl-label">LOMPAT</div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== 4. MODAL BACKDROP ==================== -->
  <div id="modal-backdrop" onclick="if(event.target===this) closeModal()">
    <div class="pixel-box modal-window">
      <div class="modal-header">
        <h2 id="modal-title">JUDUL MODAL</h2>
        <button class="modal-close" onclick="closeModal()">X</button>
      </div>
      <div class="modal-body" id="modal-body"></div>
    </div>
  </div>

  <!-- ==================== 5. RPG DIALOGUE BOX ==================== -->
  <div id="rpg-dialogue" class="pixel-box">
    <div class="rpg-row">
      <canvas id="rpg-portrait" width="32" height="32"></canvas>
      <div class="rpg-content">
        <div class="rpg-speaker" id="rpg-speaker">{{ strtoupper($couple['groom']) }}</div>
        <div class="rpg-text" id="rpg-text">Halo!</div>
        <div class="rpg-actions" id="rpg-actions"></div>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div id="toast">Berhasil Disalin!</div>

  <script>
    const DATA = @json($pixelArt);
    function esc(v) {
      return String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    const COUPLE_LABEL = esc(DATA.couple.groom) + ' &amp; ' + esc(DATA.couple.bride);
    const COUPLE_TEXT = DATA.couple.groom + ' & ' + DATA.couple.bride;

    /* =========================================================================
       1. WEB AUDIO API (8-BIT CHIPTUNE BGM & SFX)
    ========================================================================= */
    const Sound = {
      ctx: null,
      enabled: true,
      bgmTimer: null,
      noteIndex: 0,
      // Romantic gentle 8-bit wedding melody (frequencies in Hz)
      melody: [
        261.63, 329.63, 392.00, 523.25, 493.88, 392.00, 329.63, 0,
        293.66, 349.23, 440.00, 587.33, 523.25, 440.00, 349.23, 0,
        329.63, 392.00, 493.88, 659.25, 587.33, 523.25, 493.88, 392.00,
        349.23, 440.00, 523.25, 493.88, 392.00, 329.63, 261.63, 0
      ],

      init() {
        try {
          if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            this.ctx = new AudioCtx();
          }
          if (this.ctx.state === 'suspended') {
            this.ctx.resume();
          }
        } catch (e) {
          console.warn('AudioContext not supported');
        }
      },

      playTone(freq, duration, type = 'triangle', vol = 0.08) {
        if (!this.enabled || !this.ctx || freq <= 0) return;
        try {
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = type;
          osc.frequency.setValueAtTime(freq, this.ctx.currentTime);
          gain.gain.setValueAtTime(vol, this.ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + duration);
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start();
          osc.stop(this.ctx.currentTime + duration);
        } catch (e) {}
      },

      startBGM() {
        if (this.bgmTimer) return;
        this.bgmTimer = setInterval(() => {
          if (!this.enabled || !this.ctx) return;
          const freq = this.melody[this.noteIndex % this.melody.length];
          if (freq > 0) {
            this.playTone(freq, 0.28, 'triangle', 0.045);
          }
          this.noteIndex++;
        }, 320);
      },

      jump() {
        if (!this.enabled || !this.ctx) return;
        try {
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = 'square';
          osc.frequency.setValueAtTime(220, this.ctx.currentTime);
          osc.frequency.exponentialRampToValueAtTime(520, this.ctx.currentTime + 0.14);
          gain.gain.setValueAtTime(0.06, this.ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + 0.15);
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start();
          osc.stop(this.ctx.currentTime + 0.15);
        } catch (e) {}
      },

      click() { this.playTone(660, 0.08, 'square', 0.05); },
      tick() { this.playTone(880, 0.03, 'square', 0.04); },
      coin() {
        this.playTone(987.77, 0.08, 'square', 0.06);
        setTimeout(() => this.playTone(1318.51, 0.22, 'square', 0.06), 80);
      },
      fanfare() {
        const notes = [523.25, 659.25, 783.99, 1046.5];
        notes.forEach((n, i) => setTimeout(() => this.playTone(n, 0.22, 'square', 0.07), i * 110));
      }
    };

    function toggleAudio() {
      Sound.init();
      Sound.enabled = !Sound.enabled;
      document.getElementById('btn-audio').textContent = Sound.enabled ? '🔊' : '🔇';
      if (Sound.enabled) Sound.click();
    }

    /* =========================================================================
       2. GLOBAL GAME STATE & CONFIG
    ========================================================================= */
    const WORLD_WIDTH = 3600;
    const STATE = {
      screen: 'loading', // loading | select | playing
      guestName: DATA.guest_name || 'Tamu Spesial',
      gender: 'male',
      visited: [false, false, false, false, false],
      giftSent: false,
      giftAmount: 0,
      spinDone: false,
      wonPrize: null,
      claimCode: null,
      modalOpen: false,
      dialogueOpen: false,
      tokenState: null,
      tokenChecked: false,
      spins: (DATA.prizes || []).slice(),
      rsvpList: (DATA.rsvp_list || []).slice()
    };

    const STATIONS = [
      { id: 0, x: 560,  label: 'PAPAN MADING',   icon: '📋', color: '#f5b942' },
      { id: 1, x: 1200, label: 'GALERI FOTO',    icon: '🖼️', color: '#ff8fa8' },
      { id: 2, x: 1840, label: 'KOTAK HADIAH',   icon: '🎁', color: '#ffd166' },
      { id: 3, x: 2480, label: 'SPIN HADIAH',    icon: '🎡', color: '#72efdd' },
      { id: 4, x: 3180, label: 'PELAMINAN',      icon: '💑', color: '#ff6b8b' }
    ];

    const PLAYER = {
      x: 140,
      y: 0, // offset above ground (0 = on ground, negative = in air)
      vx: 0,
      vy: 0,
      speed: 255,
      jumpPower: -520,
      gravity: 1380,
      facing: 1, // 1 right, -1 left
      onGround: true,
      animTime: 0
    };

    const INPUT = {
      left: false,
      right: false,
      analogX: 0
    };

    let cameraX = 0;
    let gameTime = 0;
    let lastTimestamp = 0;
    let particles = [];
    let fireworks = [];
    let nearbyStation = null;

    /* =========================================================================
       3. LOADING & CHARACTER SELECT LOGIC
    ========================================================================= */
    function runLoading() {
      let progress = 0;
      const bar = document.getElementById('loading-bar');
      const status = document.getElementById('loading-status');
      const btn = document.getElementById('btn-start-adventure');

      const timer = setInterval(() => {
        progress += Math.floor(Math.random() * 14) + 8;
        if (progress >= 100) {
          progress = 100;
          clearInterval(timer);
          bar.style.width = '100%';
          status.textContent = 'Dunia Pernikahan Siap! 100%';
          btn.style.display = 'inline-flex';
        } else {
          bar.style.width = progress + '%';
          status.textContent = `Memuat Dunia Pernikahan... ${progress}%`;
        }
      }, 140);
    }

    function goToCharSelect() {
      Sound.init();
      Sound.click();
      document.getElementById('loading-screen').style.opacity = '0';
      setTimeout(() => {
        document.getElementById('loading-screen').style.display = 'none';
        document.getElementById('char-select-screen').style.display = 'flex';
        STATE.screen = 'select';
        animateCharPreviews();
      }, 400);
    }

    function selectGender(g) {
      Sound.click();
      STATE.gender = g;
      document.getElementById('opt-male').classList.toggle('selected', g === 'male');
      document.getElementById('opt-female').classList.toggle('selected', g === 'female');
    }

    function animateCharPreviews() {
      if (STATE.screen !== 'select') return;
      const t = performance.now() / 1000;
      ['male', 'female'].forEach(g => {
        const c = document.getElementById('preview-' + g);
        if (!c) return;
        const ctx = c.getContext('2d');
        ctx.clearRect(0, 0, c.width, c.height);
        drawPixelCharacter(ctx, 21, 42, g, 1, t * 4, true, 1.5);
      });
      requestAnimationFrame(animateCharPreviews);
    }

    function startGame() {
      Sound.init();
      Sound.fanfare();
      Sound.startBGM();

      const rawName = document.getElementById('guest-name-input').value.trim();
      STATE.guestName = rawName || 'Tamu Spesial';
      document.getElementById('hud-guest-name').textContent = STATE.guestName;

      // Render mini avatar in HUD
      const av = document.getElementById('hud-avatar');
      const actx = av.getContext('2d');
      actx.clearRect(0, 0, 16, 16);
      drawPixelHead(actx, 8, 12, STATE.gender, 1.0);

      document.getElementById('char-select-screen').style.display = 'none';
      document.getElementById('game-container').style.display = 'block';
      STATE.screen = 'playing';

      resizeCanvas();
      initAmbientParticles();
      lastTimestamp = performance.now();
      requestAnimationFrame(gameLoop);
    }

    /* =========================================================================
       4. PIXEL ART CHARACTER & SPRITE RENDERERS
    ========================================================================= */
    function drawPixelHead(ctx, cx, cy, type, scale = 1) {
      const s = scale;
      ctx.save();
      ctx.translate(cx, cy);

      // Skin
      ctx.fillStyle = '#f7c9a6';
      ctx.fillRect(-4*s, -9*s, 8*s, 7*s);

      // Hair
      if (type === 'male' || type === 'groom') {
        ctx.fillStyle = '#2e1f18';
        ctx.fillRect(-5*s, -11*s, 10*s, 3*s);
        ctx.fillRect(-5*s, -9*s, 2*s, 3*s);
        ctx.fillRect(3*s, -9*s, 2*s, 2*s);
      } else {
        ctx.fillStyle = '#3b241c';
        ctx.fillRect(-5*s, -11*s, 10*s, 4*s);
        ctx.fillRect(-6*s, -9*s, 2*s, 8*s);
        ctx.fillRect(4*s, -9*s, 2*s, 8*s);
        // Flower / Tiara for bride or female
        ctx.fillStyle = type === 'bride' ? '#fff' : '#ff6b8b';
        ctx.fillRect(-2*s, -12*s, 4*s, 2*s);
      }

      // Eyes
      ctx.fillStyle = '#1a120e';
      ctx.fillRect(-2*s, -6*s, 1.5*s, 1.5*s);
      ctx.fillRect(1.5*s, -6*s, 1.5*s, 1.5*s);

      // Blush
      ctx.fillStyle = 'rgba(255,107,139,0.55)';
      ctx.fillRect(-3.5*s, -4.5*s, 1.5*s, 1*s);
      ctx.fillRect(2.5*s, -4.5*s, 1.5*s, 1*s);

      ctx.restore();
    }

    function drawPixelCharacter(ctx, x, y, type, facing = 1, walkPhase = 0, isMoving = false, scale = 2.4) {
      const s = scale;
      const legSwing = isMoving ? Math.sin(walkPhase) * 2.5 * s : 0;
      const bob = isMoving ? Math.abs(Math.cos(walkPhase)) * 1.5 * s : 0;

      ctx.save();
      ctx.translate(x, y);

      // Shadow
      ctx.fillStyle = 'rgba(0,0,0,0.25)';
      ctx.fillRect(-6*s, -1*s, 12*s, 2.5*s);

      ctx.scale(facing, 1);
      ctx.translate(0, -bob);

      // Legs
      ctx.fillStyle = (type === 'male' || type === 'groom') ? '#262936' : '#f7c9a6';
      ctx.fillRect(-3*s + legSwing*0.4, -6*s, 2.5*s, 6*s);
      ctx.fillRect(0.5*s - legSwing*0.4, -6*s, 2.5*s, 6*s);

      // Shoes
      ctx.fillStyle = '#1c1410';
      ctx.fillRect(-3.5*s + legSwing*0.4, -1.5*s, 3*s, 1.5*s);
      ctx.fillRect(0.5*s - legSwing*0.4, -1.5*s, 3*s, 1.5*s);

      // Body / Outfit
      if (type === 'male') {
        // Formal brown/navy batik suit
        ctx.fillStyle = '#5c3a21';
        ctx.fillRect(-4.5*s, -14*s, 9*s, 9*s);
        ctx.fillStyle = '#fff8e7'; // shirt
        ctx.fillRect(-1.5*s, -14*s, 3*s, 5*s);
        ctx.fillStyle = '#d14364'; // tie
        ctx.fillRect(-0.5*s, -13*s, 1*s, 4*s);
      } else if (type === 'female') {
        // Pastel pink party dress
        ctx.fillStyle = '#ff6b8b';
        ctx.fillRect(-4.5*s, -14*s, 9*s, 6*s);
        ctx.fillStyle = '#ff8fa8';
        ctx.fillRect(-6*s, -8*s, 12*s, 5*s);
        ctx.fillStyle = '#ffe082'; // ribbon waist
        ctx.fillRect(-4.5*s, -9*s, 9*s, 1.5*s);
      } else if (type === 'groom') {
        // Dimas: Black/Gold tuxedo
        ctx.fillStyle = '#222638';
        ctx.fillRect(-4.5*s, -14*s, 9*s, 9*s);
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(-1.5*s, -14*s, 3*s, 6*s);
        ctx.fillStyle = '#f5b942'; // bow tie
        ctx.fillRect(-1.5*s, -13.5*s, 3*s, 1.5*s);
      } else if (type === 'bride') {
        // Elsa: White wedding gown + veil
        ctx.fillStyle = 'rgba(255,255,255,0.75)';
        ctx.fillRect(-7*s, -22*s, 14*s, 14*s);
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(-4.5*s, -14*s, 9*s, 6*s);
        ctx.fillRect(-7*s, -8*s, 14*s, 7*s);
        ctx.fillStyle = '#f5b942';
        ctx.fillRect(-4.5*s, -9*s, 9*s, 1.2*s);
        // Bouquet
        ctx.fillStyle = '#ff6b8b';
        ctx.fillRect(2*s, -11*s, 3*s, 3*s);
        ctx.fillStyle = '#4e8c57';
        ctx.fillRect(2.5*s, -8*s, 2*s, 2*s);
      }

      // Arms
      ctx.fillStyle = '#f7c9a6';
      ctx.fillRect(-6*s, -13*s - legSwing*0.2, 2*s, 5*s);
      ctx.fillRect(4*s, -13*s + legSwing*0.2, 2*s, 5*s);

      // Head
      drawPixelHead(ctx, 0, -14*s, type, s);

      ctx.restore();
    }

    /* =========================================================================
       5. CANVAS SETUP & 60 FPS GAME LOOP
    ========================================================================= */
    const canvas = document.getElementById('game-canvas');
    const ctx = canvas.getContext('2d');
    let viewW = 800, viewH = 600, groundY = 480;

    function resizeCanvas() {
      viewW = window.innerWidth;
      viewH = window.innerHeight;
      canvas.width = viewW;
      canvas.height = viewH;
      groundY = Math.floor(viewH * 0.76);
    }
    window.addEventListener('resize', resizeCanvas);

    function initAmbientParticles() {
      particles = [];
      for (let i = 0; i < 36; i++) {
        particles.push({
          x: Math.random() * WORLD_WIDTH,
          y: Math.random() * viewH * 0.75,
          vx: -10 - Math.random() * 18,
          vy: 14 + Math.random() * 20,
          size: 4 + Math.random() * 5,
          type: Math.random() > 0.45 ? 'heart' : 'petal',
          color: ['#ff6b8b', '#ffd166', '#ffb3c6', '#fff8e7'][Math.floor(Math.random() * 4)],
          phase: Math.random() * Math.PI * 2
        });
      }
    }

    function spawnHeartBurst(wx, wy, count = 12) {
      for (let i = 0; i < count; i++) {
        fireworks.push({
          x: wx,
          y: wy,
          vx: (Math.random() - 0.5) * 180,
          vy: -80 - Math.random() * 160,
          life: 1.0 + Math.random() * 0.6,
          color: ['#ff6b8b', '#ffd166', '#ff9eb5', '#ffffff'][Math.floor(Math.random() * 4)],
          size: 6 + Math.random() * 4
        });
      }
    }

    function gameLoop(ts) {
      if (STATE.screen !== 'playing') return;
      const dt = Math.min(0.05, (ts - lastTimestamp) / 1000);
      lastTimestamp = ts;
      gameTime += dt;

      updateGame(dt);
      renderGame();
      requestAnimationFrame(gameLoop);
    }

    function updateGame(dt) {
      // Movement only when no modal/dialogue is blocking
      if (!STATE.modalOpen && !STATE.dialogueOpen) {
        let moveDir = 0;
        if (INPUT.left) moveDir -= 1;
        if (INPUT.right) moveDir += 1;
        if (Math.abs(INPUT.analogX) > 0.12) moveDir = INPUT.analogX;

        PLAYER.vx = moveDir * PLAYER.speed;
        if (Math.abs(moveDir) > 0.08) {
          PLAYER.facing = moveDir > 0 ? 1 : -1;
          PLAYER.animTime += dt * 10 * Math.abs(moveDir);
        }

        PLAYER.x += PLAYER.vx * dt;
        PLAYER.x = Math.max(40, Math.min(WORLD_WIDTH - 60, PLAYER.x));

        // Gravity & Jump
        PLAYER.vy += PLAYER.gravity * dt;
        PLAYER.y += PLAYER.vy * dt;
        if (PLAYER.y >= 0) {
          PLAYER.y = 0;
          PLAYER.vy = 0;
          PLAYER.onGround = true;
        }
      }

      // Smooth Camera Follow
      const targetCam = PLAYER.x - viewW * 0.42;
      cameraX += (Math.max(0, Math.min(WORLD_WIDTH - viewW, targetCam)) - cameraX) * Math.min(1, dt * 7);

      // Check Nearby Station
      nearbyStation = null;
      for (const st of STATIONS) {
        if (Math.abs(PLAYER.x - st.x) < 95) {
          nearbyStation = st;
          break;
        }
      }

      const actionBtn = document.getElementById('btn-action');
      if (nearbyStation) {
        actionBtn.classList.add('active');
      } else {
        actionBtn.classList.remove('active');
      }

      // Update Direction Hint
      updateDirectionHint();

      // Update Ambient Particles
      for (const p of particles) {
        p.x += p.vx * dt + Math.sin(gameTime * 2 + p.phase) * 12 * dt;
        p.y += p.vy * dt;
        if (p.y > groundY) {
          p.y = -10;
          p.x = cameraX + Math.random() * (viewW + 200);
        }
      }

      // Update Fireworks / Bursts
      for (let i = fireworks.length - 1; i >= 0; i--) {
        const f = fireworks[i];
        f.x += f.vx * dt;
        f.y += f.vy * dt;
        f.vy += 220 * dt;
        f.life -= dt;
        if (f.life <= 0) fireworks.splice(i, 1);
      }
    }

    function updateDirectionHint() {
      const hint = document.getElementById('direction-hint');
      if (nearbyStation) {
        hint.textContent = `✨ Tap BUKA untuk melihat ${nearbyStation.label}`;
        return;
      }
      const nextIdx = STATE.visited.findIndex(v => !v);
      if (nextIdx === -1) {
        hint.textContent = `🎉 Semua Pos Dikunjungi! Nikmati Taman ${DATA.couple.groom} & ${DATA.couple.bride}`;
        return;
      }
      const target = STATIONS[nextIdx];
      const arrow = target.x > PLAYER.x ? '➡' : '⬅';
      hint.textContent = `${arrow} Menuju Pos ${nextIdx + 1}: ${target.label}`;
    }

    function focusHint(idx) {
      const st = STATIONS[idx];
      showToast(`Pos ${idx + 1}: ${st.label}`);
    }

    /* =========================================================================
       6. WORLD RENDERING (16-BIT WEDDING GARDEN)
    ========================================================================= */
    function renderGame() {
      // 1. Sky Gradient (Warm Pastel Garden)
      const skyGrad = ctx.createLinearGradient(0, 0, 0, groundY);
      skyGrad.addColorStop(0, '#4a7c59');
      skyGrad.addColorStop(0.55, '#689f74');
      skyGrad.addColorStop(1, '#a7c99b');
      ctx.fillStyle = skyGrad;
      ctx.fillRect(0, 0, viewW, groundY);

      // Pixel Sun / Warm Glow
      const sunX = viewW * 0.55 - cameraX * 0.05;
      const sunY = groundY * 0.34;
      ctx.fillStyle = 'rgba(255, 245, 200, 0.16)';
      ctx.fillRect(sunX - 52, sunY - 52, 104, 104);
      ctx.fillStyle = 'rgba(255, 245, 200, 0.28)';
      ctx.fillRect(sunX - 34, sunY - 34, 68, 68);
      ctx.fillStyle = '#fff5cc';
      ctx.fillRect(sunX - 18, sunY - 18, 36, 36);

      // 2. Parallax Pixel Clouds
      ctx.fillStyle = 'rgba(255, 255, 255, 0.85)';
      for (let i = 0; i < 10; i++) {
        const cx = ((i * 420 - cameraX * 0.18 + gameTime * 10) % (WORLD_WIDTH * 0.6)) - 100;
        const cy = 70 + (i % 3) * 48;
        ctx.fillRect(cx, cy, 72, 18);
        ctx.fillRect(cx + 14, cy - 12, 44, 14);
        ctx.fillStyle = 'rgba(220, 235, 225, 0.7)';
        ctx.fillRect(cx + 6, cy + 14, 60, 6);
        ctx.fillStyle = 'rgba(255, 255, 255, 0.85)';
      }

      // 3. Distant Hills & Trees (Parallax 0.35)
      for (let i = 0; i < 18; i++) {
        const tx = i * 260 - cameraX * 0.35;
        if (tx < -160 || tx > viewW + 160) continue;
        // Hill
        ctx.fillStyle = '#4e8058';
        ctx.fillRect(tx - 40, groundY - 90, 220, 90);
        // Pixel Tree
        ctx.fillStyle = '#5c3a21';
        ctx.fillRect(tx + 50, groundY - 110, 18, 110);
        ctx.fillStyle = '#3c6e47';
        ctx.fillRect(tx + 18, groundY - 165, 82, 65);
        ctx.fillStyle = '#559460';
        ctx.fillRect(tx + 28, groundY - 180, 62, 40);
      }

      // 4. White Picket Fence & Hedges (World Space)
      const startFence = Math.floor(cameraX / 36) * 36;
      ctx.fillStyle = '#3b6e44';
      ctx.fillRect(0, groundY - 42, viewW, 42);
      for (let fx = startFence; fx < cameraX + viewW + 40; fx += 36) {
        const sx = fx - cameraX;
        ctx.fillStyle = '#fff8e7';
        ctx.fillRect(sx, groundY - 34, 12, 34);
        ctx.fillRect(sx + 2, groundY - 38, 8, 4);
      }
      ctx.fillStyle = '#f2e2c4';
      ctx.fillRect(0, groundY - 24, viewW, 5);

      // 5. Overhead String Lights (World Space)
      const poleSpacing = 320;
      for (let px = 120; px < WORLD_WIDTH; px += poleSpacing) {
        const sx = px - cameraX;
        const nextSx = px + poleSpacing - cameraX;
        if (nextSx < -50 || sx > viewW + 50) continue;

        // Lamp Pole
        ctx.fillStyle = '#4a3222';
        ctx.fillRect(sx - 4, groundY - 170, 8, 170);
        ctx.fillStyle = '#ffe082';
        ctx.fillRect(sx - 7, groundY - 182, 14, 14);

        // Wire & Bulbs
        ctx.strokeStyle = '#3b281c';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(sx, groundY - 168);
        ctx.quadraticCurveTo((sx + nextSx) / 2, groundY - 125, nextSx, groundY - 168);
        ctx.stroke();

        for (let b = 1; b <= 5; b++) {
          const t = b / 6;
          const bx = sx + (nextSx - sx) * t;
          const by = groundY - 168 + 4 * t * (1 - t) * 43;
          const glow = 0.7 + Math.sin(gameTime * 4 + b + px) * 0.3;
          ctx.fillStyle = `rgba(255, 224, 130, ${glow * 0.35})`;
          ctx.fillRect(bx - 7, by - 2, 14, 14);
          ctx.fillStyle = '#fff3b0';
          ctx.fillRect(bx - 3, by + 2, 6, 6);
        }
      }

      // 6. Brick Walkway & Grass Ground
      ctx.fillStyle = '#e6d3b3';
      ctx.fillRect(0, groundY, viewW, 38);
      ctx.fillStyle = '#cbb38c';
      const brickStart = Math.floor(cameraX / 48) * 48;
      for (let bx = brickStart; bx < cameraX + viewW + 48; bx += 48) {
        const sx = bx - cameraX;
        ctx.fillRect(sx, groundY, 44, 16);
        ctx.fillRect(sx + 24, groundY + 18, 44, 16);
      }
      // Deep grass below path
      ctx.fillStyle = '#2d4f34';
      ctx.fillRect(0, groundY + 38, viewW, viewH - groundY - 38);

      // 7. Render 5 Interactive Stations
      renderStations();

      // 8. Render Player NPC
      const isMoving = Math.abs(PLAYER.vx) > 10 && PLAYER.onGround;
      drawPixelCharacter(ctx, PLAYER.x - cameraX, groundY + 12 + PLAYER.y, STATE.gender, PLAYER.facing, PLAYER.animTime, isMoving, 2.5);

      // 9. Ambient Hearts & Petals
      for (const p of particles) {
        const sx = p.x - cameraX;
        if (sx < -20 || sx > viewW + 20) continue;
        ctx.fillStyle = p.color;
        if (p.type === 'heart') {
          drawTinyHeart(ctx, sx, p.y, p.size);
        } else {
          ctx.fillRect(sx, p.y, p.size, p.size * 0.6);
        }
      }

      // 10. Fireworks / Heart Bursts
      for (const f of fireworks) {
        const sx = f.x - cameraX;
        ctx.globalAlpha = Math.max(0, f.life);
        ctx.fillStyle = f.color;
        drawTinyHeart(ctx, sx, f.y, f.size);
        ctx.globalAlpha = 1;
      }
    }

    function drawTinyHeart(ctx, x, y, s) {
      const u = s / 4;
      ctx.fillRect(x - 2*u, y - u, u*2, u*2);
      ctx.fillRect(x + u, y - u, u*2, u*2);
      ctx.fillRect(x - 3*u, y, u*7, u*2);
      ctx.fillRect(x - 2*u, y + 2*u, u*5, u);
      ctx.fillRect(x - u, y + 3*u, u*3, u);
      ctx.fillRect(x, y + 4*u, u, u);
    }

    function renderStations() {
      STATIONS.forEach((st, idx) => {
        const sx = st.x - cameraX;
        if (sx < -220 || sx > viewW + 220) return;

        // Draw specific pixel art structure
        if (idx === 0) {
          // POS 1: Papan Mading Kayu
          ctx.fillStyle = '#5c3a21';
          ctx.fillRect(sx - 44, groundY - 96, 8, 96);
          ctx.fillRect(sx + 36, groundY - 96, 8, 96);
          ctx.fillStyle = '#8c5a35';
          ctx.fillRect(sx - 56, groundY - 122, 112, 72);
          ctx.fillStyle = '#d4a373';
          ctx.fillRect(sx - 48, groundY - 114, 96, 56);
          // Papers pinned
          ctx.fillStyle = '#fff8e7';
          ctx.fillRect(sx - 40, groundY - 106, 36, 40);
          ctx.fillRect(sx + 4, groundY - 104, 34, 24);
          ctx.fillStyle = '#ff6b8b';
          ctx.fillRect(sx - 24, groundY - 108, 6, 6);
          ctx.fillStyle = '#4e8c57';
          ctx.fillRect(sx + 18, groundY - 106, 6, 6);
          // Blue sign
          ctx.fillStyle = '#2d5a88';
          ctx.fillRect(sx - 42, groundY - 42, 84, 18);
          ctx.fillStyle = '#fff';
          ctx.font = 'bold 9px "Press Start 2P", monospace';
          ctx.textAlign = 'center';
          ctx.fillText('MADING', sx, groundY - 29);
        } else if (idx === 1) {
          // POS 2: Galeri Foto
          ctx.fillStyle = '#5c3a21';
          ctx.fillRect(sx - 66, groundY - 105, 132, 6);
          ctx.fillRect(sx - 62, groundY - 105, 8, 105);
          ctx.fillRect(sx + 54, groundY - 105, 8, 105);
          // 3 Hanging Photo Frames
          [-38, 0, 38].forEach((ox, fIdx) => {
            ctx.fillStyle = '#f5b942';
            ctx.fillRect(sx + ox - 16, groundY - 92, 32, 38);
            ctx.fillStyle = ['#8ecae6', '#ffb3c6', '#a7c957'][fIdx];
            ctx.fillRect(sx + ox - 12, groundY - 88, 24, 30);
            ctx.fillStyle = '#ff6b8b';
            drawTinyHeart(ctx, sx + ox, groundY - 76, 6);
          });
        } else if (idx === 2) {
          // POS 3: Kotak Hadiah Besar
          const bounce = Math.sin(gameTime * 4) * 3;
          ctx.fillStyle = '#d14364';
          ctx.fillRect(sx - 34, groundY - 62 + bounce, 68, 62);
          ctx.fillStyle = '#ff6b8b';
          ctx.fillRect(sx - 38, groundY - 74 + bounce, 76, 16);
          // Gold Ribbon
          ctx.fillStyle = '#f5b942';
          ctx.fillRect(sx - 8, groundY - 74 + bounce, 16, 74);
          ctx.fillRect(sx - 34, groundY - 40 + bounce, 68, 12);
          // Bow
          ctx.fillRect(sx - 20, groundY - 86 + bounce, 16, 12);
          ctx.fillRect(sx + 4, groundY - 86 + bounce, 16, 12);
        } else if (idx === 3) {
          // POS 4: Stan Spin Wheel
          ctx.fillStyle = '#5c3a21';
          ctx.fillRect(sx - 44, groundY - 44, 88, 44);
          ctx.fillStyle = '#f5b942';
          ctx.fillRect(sx - 48, groundY - 50, 96, 10);
          // Spinning Mini Wheel
          ctx.save();
          ctx.translate(sx, groundY - 94);
          ctx.rotate(gameTime * 1.4);
          const cols = ['#ff6b8b', '#ffd166', '#72efdd', '#a7c957'];
          for (let k = 0; k < 8; k++) {
            ctx.beginPath();
            ctx.moveTo(0, 0);
            ctx.arc(0, 0, 38, (k * Math.PI) / 4, ((k + 1) * Math.PI) / 4);
            ctx.fillStyle = cols[k % 4];
            ctx.fill();
          }
          ctx.restore();
          ctx.fillStyle = '#fff';
          ctx.fillRect(sx - 6, groundY - 100, 12, 12);
        } else if (idx === 4) {
          // POS 5: Pelaminan Megah Dimas & Elsa
          // Red Carpet
          ctx.fillStyle = '#c1121f';
          ctx.fillRect(sx - 130, groundY + 4, 240, 26);
          ctx.fillStyle = '#f5b942';
          ctx.fillRect(sx - 130, groundY + 4, 240, 4);
          ctx.fillRect(sx - 130, groundY + 26, 240, 4);

          // Stage Platform
          ctx.fillStyle = '#fff8e7';
          ctx.fillRect(sx - 92, groundY - 22, 184, 26);
          ctx.fillStyle = '#f5b942';
          ctx.fillRect(sx - 92, groundY - 22, 184, 6);

          // Floral Arch
          ctx.fillStyle = '#4e8c57';
          ctx.fillRect(sx - 82, groundY - 148, 16, 126);
          ctx.fillRect(sx + 66, groundY - 148, 16, 126);
          ctx.fillRect(sx - 82, groundY - 160, 164, 22);
          // Flowers on Arch
          for (let fx = -74; fx <= 74; fx += 24) {
            ctx.fillStyle = (fx % 48 === 0) ? '#ff6b8b' : '#ffe082';
            ctx.fillRect(sx + fx - 6, groundY - 158, 12, 12);
          }

          // Bride & Groom waving
          const wave = Math.sin(gameTime * 3) * 0.5;
          drawPixelCharacter(ctx, sx - 26, groundY - 18, 'groom', -1, wave, false, 2.5);
          drawPixelCharacter(ctx, sx + 26, groundY - 18, 'bride', -1, wave, false, 2.5);
        }

        // Floating Interactive Badge above Station
        const floatY = Math.sin(gameTime * 4 + idx) * 5;
        const badgeY = (idx === 4 ? groundY - 196 : groundY - 152) + floatY;
        const isNear = nearbyStation && nearbyStation.id === idx;

        ctx.fillStyle = isNear ? '#ff6b8b' : '#fff8e7';
        ctx.fillRect(sx - 54, badgeY - 18, 108, 26);
        ctx.strokeStyle = '#5c3a21';
        ctx.lineWidth = 3;
        ctx.strokeRect(sx - 54, badgeY - 18, 108, 26);

        ctx.fillStyle = isNear ? '#ffffff' : '#2c1e16';
        ctx.font = 'bold 8px "Press Start 2P", monospace';
        ctx.textAlign = 'center';
        const doneMark = STATE.visited[idx] ? '✓ ' : '! ';
        ctx.fillText(doneMark + st.label.split(' ')[0], sx, badgeY - 2);
      });
    }

    /* =========================================================================
       7. INPUT CONTROLS (ANALOG STICK, TOUCH, KEYBOARD, CANVAS TAP)
    ========================================================================= */
    // Keyboard
    window.addEventListener('keydown', (e) => {
      if (STATE.screen !== 'playing') return;
      if (e.code === 'ArrowLeft' || e.code === 'KeyA') INPUT.left = true;
      if (e.code === 'ArrowRight' || e.code === 'KeyD') INPUT.right = true;
      if (e.code === 'Space' || e.code === 'ArrowUp' || e.code === 'KeyW') {
        if (!STATE.modalOpen && !STATE.dialogueOpen) doJump();
      }
      if (e.code === 'KeyE' || e.code === 'Enter') {
        if (!STATE.modalOpen && !STATE.dialogueOpen) triggerInteraction();
      }
    });

    window.addEventListener('keyup', (e) => {
      if (e.code === 'ArrowLeft' || e.code === 'KeyA') INPUT.left = false;
      if (e.code === 'ArrowRight' || e.code === 'KeyD') INPUT.right = false;
    });

    function doJump() {
      if (PLAYER.onGround) {
        PLAYER.vy = PLAYER.jumpPower;
        PLAYER.onGround = false;
        Sound.jump();
      }
    }

    // Jump Button Touch & Click
    const btnJump = document.getElementById('btn-jump');
    btnJump.addEventListener('pointerdown', (e) => {
      e.preventDefault();
      if (!STATE.modalOpen && !STATE.dialogueOpen) doJump();
    });

    // Virtual Analog Joystick
    const analogBase = document.getElementById('analog-base');
    const analogKnob = document.getElementById('analog-knob');
    let analogActive = false;
    let analogPointerId = null;

    function updateAnalog(clientX, clientY) {
      const rect = analogBase.getBoundingClientRect();
      const cx = rect.left + rect.width / 2;
      const cy = rect.top + rect.height / 2;
      const maxR = rect.width * 0.36;
      let dx = clientX - cx;
      let dy = clientY - cy;
      const dist = Math.hypot(dx, dy);
      if (dist > maxR) {
        dx = (dx / dist) * maxR;
        dy = (dy / dist) * maxR;
      }
      analogKnob.style.transform = `translate(calc(-50% + ${dx}px), calc(-50% + ${dy}px))`;
      INPUT.analogX = dx / maxR;
    }

    function resetAnalog() {
      analogActive = false;
      analogPointerId = null;
      INPUT.analogX = 0;
      analogKnob.style.transform = 'translate(-50%, -50%)';
    }

    analogBase.addEventListener('pointerdown', (e) => {
      e.preventDefault();
      analogActive = true;
      analogPointerId = e.pointerId;
      analogBase.setPointerCapture(e.pointerId);
      updateAnalog(e.clientX, e.clientY);
    });

    analogBase.addEventListener('pointermove', (e) => {
      if (!analogActive || e.pointerId !== analogPointerId) return;
      updateAnalog(e.clientX, e.clientY);
    });

    analogBase.addEventListener('pointerup', (e) => {
      if (e.pointerId === analogPointerId) resetAnalog();
    });
    analogBase.addEventListener('pointercancel', resetAnalog);

    // Direct tap on station label on Canvas
    canvas.addEventListener('pointerdown', (e) => {
      if (STATE.modalOpen || STATE.dialogueOpen) return;
      const rect = canvas.getBoundingClientRect();
      const clickX = e.clientX - rect.left + cameraX;
      for (const st of STATIONS) {
        if (Math.abs(clickX - st.x) < 75 && Math.abs(PLAYER.x - st.x) < 160) {
          nearbyStation = st;
          triggerInteraction();
          break;
        }
      }
    });

    /* =========================================================================
       8. INTERACTION & PROGRESS TRACKER
    ========================================================================= */
    function markVisited(idx) {
      STATE.visited[idx] = true;
      for (let i = 0; i < 5; i++) {
        const dot = document.getElementById('dot-' + i);
        dot.classList.remove('done', 'next');
        if (STATE.visited[i]) dot.classList.add('done');
      }
      const nextIdx = STATE.visited.findIndex(v => !v);
      if (nextIdx !== -1) {
        document.getElementById('dot-' + nextIdx).classList.add('next');
      }
    }

    function triggerInteraction() {
      if (!nearbyStation) {
        showToast('Dekati pos terlebih dahulu!');
        return;
      }
      Sound.click();
      markVisited(nearbyStation.id);

      if (nearbyStation.id === 0) openMadingModal();
      else if (nearbyStation.id === 1) openGalleryModal();
      else if (nearbyStation.id === 2) openGiftModal();
      else if (nearbyStation.id === 3) openSpinModal();
      else if (nearbyStation.id === 4) startPelaminanDialogue();
    }

    function openModal(title, html) {
      STATE.modalOpen = true;
      document.getElementById('modal-title').textContent = title;
      document.getElementById('modal-body').innerHTML = html;
      document.getElementById('modal-backdrop').style.display = 'flex';
    }

    function closeModal() {
      Sound.click();
      STATE.modalOpen = false;
      document.getElementById('modal-backdrop').style.display = 'none';
    }

    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.add('show');
      setTimeout(() => t.classList.remove('show'), 2200);
    }

    function copyText(text) {
      try {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        Sound.coin();
        showToast('Berhasil Disalin: ' + text);
      } catch (e) {
        showToast('Salin manual: ' + text);
      }
    }

    /* =========================================================================
       9. POS 1: PAPAN MADING UNDANGAN
    ========================================================================= */
    function openMadingModal() {
      const html = `
        <div style="text-align:center; margin-bottom:12px;">
          <div style="font-size:18px; color:var(--brown-light);">Assalamu'alaikum Wr. Wb.</div>
          <div style="margin:6px 0;">Dengan memohon rahmat &amp; ridho Tuhan YME, kami mengundang <b>${esc(STATE.guestName)}</b> untuk hadir di pernikahan:</div>
          <div class="pixel-title" style="font-size:14px; color:var(--pink-dark); margin:10px 0;">
            ${esc(DATA.couple.groom_title)}<br>&amp;<br>${esc(DATA.couple.bride_title)}
          </div>
        </div>

        <div class="info-card">
          <div class="pixel-title" style="font-size:10px; color:var(--brown); margin-bottom:8px;">📅 JADWAL ACARA</div>
          <div><b>Akad Nikah:</b> ${esc(DATA.events.akad.date)} | ${esc(DATA.events.akad.time)}</div>
          <div><b>Resepsi:</b> ${esc(DATA.events.resepsi.date)} | ${esc(DATA.events.resepsi.time)}</div>
        </div>

        <div class="info-card">
          <div class="pixel-title" style="font-size:10px; color:var(--brown); margin-bottom:8px;">📍 LOKASI &amp; PETA PIXEL</div>
          <div style="margin-bottom:8px;"><b>${esc(DATA.venue.name)}</b><br>${esc(DATA.venue.address)}</div>
          <canvas id="mini-map-canvas" width="320" height="140" style="width:100%; border:3px solid var(--brown); border-radius:6px; image-rendering:pixelated; display:block; margin-bottom:10px;"></canvas>
          <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a class="pixel-btn green" style="flex:1;" href="${esc(DATA.venue.maps_url || '#')}" target="_blank" rel="noopener">🗺️ Google Maps</a>
            <button class="pixel-btn" style="flex:1;" onclick="saveCalendar()">📅 Simpan Kalender</button>
          </div>
        </div>
      `;
      openModal('📋 PAPAN MADING UNDANGAN', html);
      setTimeout(drawMiniMap, 40);
    }

    function drawMiniMap() {
      const c = document.getElementById('mini-map-canvas');
      if (!c) return;
      const m = c.getContext('2d');
      m.fillStyle = '#a7c99b';
      m.fillRect(0, 0, 320, 140);
      // Roads
      m.fillStyle = '#d4c3a3';
      m.fillRect(0, 60, 320, 24);
      m.fillRect(150, 0, 24, 140);
      // Dashed lines
      m.fillStyle = '#fff';
      for (let x = 10; x < 320; x += 26) m.fillRect(x, 70, 14, 3);
      // Trees
      m.fillStyle = '#4e8c57';
      [[40,30],[90,110],[250,105],[270,25]].forEach(([x,y]) => {
        m.fillRect(x-10, y-10, 20, 20);
      });
      // Venue Building
      m.fillStyle = '#fff8e7';
      m.fillRect(184, 16, 62, 38);
      m.fillStyle = '#d14364';
      m.fillRect(180, 12, 70, 10);
      // Pin
      m.fillStyle = '#ff2a5f';
      m.fillRect(210, 22, 10, 10);
      m.fillStyle = '#fff';
      m.fillRect(213, 25, 4, 4);
      // Label
      m.fillStyle = '#2c1e16';
      m.font = 'bold 12px monospace';
      m.fillText(DATA.venue.map_label || 'Ballroom Melati', 178, 106);
      m.fillText(DATA.venue.map_road || 'Jl. Kapten A. Rivai', 10, 54);
    }

    function saveCalendar() {
      Sound.coin();
      const url = DATA.venue.calendar_url || '#';
      if (url !== '#') window.open(url, '_blank');
      showToast('Membuka Google Calendar...');
    }

    /* =========================================================================
       10. POS 2: GALERI FOTO PIXEL ART
    ========================================================================= */
    const GALLERY_ITEMS = (DATA.gallery && DATA.gallery.length) ? DATA.gallery : [
      { title: 'Galeri', date: '', desc: '', bg: '#81b29a', scene: 2 }
    ];
    let currentPhotoIdx = 0;

    function openGalleryModal() {
      const html = `
        <canvas id="gallery-canvas" width="320" height="200"></canvas>
        <div class="info-card" style="margin-top:10px; text-align:center;">
          <div class="pixel-title" id="gal-title" style="font-size:11px; color:var(--pink-dark);"></div>
          <div id="gal-date" style="font-size:17px; color:var(--brown-light); margin:4px 0;"></div>
          <div id="gal-desc" style="font-size:20px;"></div>
        </div>
        <div style="display:flex; justify-content:space-between; gap:8px;">
          <button class="pixel-btn secondary" onclick="changePhoto(-1)">◀ SEBELUMNYA</button>
          <button class="pixel-btn pink" onclick="changePhoto(1)">SELANJUTNYA ▶</button>
        </div>
        <div class="gallery-thumbs" id="gal-thumbs"></div>
      `;
      openModal('🖼️ GALERI FOTO ' + COUPLE_TEXT.toUpperCase(), html);
      renderGalleryItem(currentPhotoIdx);
    }

    function changePhoto(delta) {
      Sound.click();
      currentPhotoIdx = (currentPhotoIdx + delta + GALLERY_ITEMS.length) % GALLERY_ITEMS.length;
      renderGalleryItem(currentPhotoIdx);
    }

    function renderGalleryItem(idx) {
      currentPhotoIdx = idx;
      const item = GALLERY_ITEMS[idx];
      document.getElementById('gal-title').textContent = `${idx + 1}. ${item.title}`;
      document.getElementById('gal-date').textContent = `📅 ${item.date}`;
      document.getElementById('gal-desc').textContent = item.desc;

      const thumbs = document.getElementById('gal-thumbs');
      thumbs.innerHTML = GALLERY_ITEMS.map((_, i) =>
        `<button class="thumb-dot ${i === idx ? 'active' : ''}" onclick="renderGalleryItem(${i})">${i + 1}</button>`
      ).join('');

      const c = document.getElementById('gallery-canvas');
      if (!c) return;
      const g = c.getContext('2d');
      const scene = item.scene ?? idx;
      const drawScene = () => {
        g.fillStyle = item.bg || '#81b29a';
        g.fillRect(0, 0, 320, 200);

        // Ground
        g.fillStyle = scene === 3 ? '#2b2d42' : '#559460';
        g.fillRect(0, 148, 320, 52);

        // Scene-specific details
        if (scene === 0) {
          // Coffee shop window & rain
          g.fillStyle = '#fff8e7';
          g.fillRect(20, 20, 90, 90);
          g.fillStyle = '#d4a373';
          g.fillRect(128, 128, 64, 24); // table
          drawPixelCharacter(g, 118, 152, 'male', 1, 0, false, 2.5);
          drawPixelCharacter(g, 202, 152, 'female', -1, 0, false, 2.5);
        } else if (scene === 1) {
          // Sunset proposal
          g.fillStyle = '#ffd166';
          g.fillRect(130, 36, 60, 60);
          drawPixelCharacter(g, 125, 154, 'groom', 1, 0, false, 2.6);
          drawPixelCharacter(g, 195, 154, 'female', -1, 0, false, 2.6);
          g.fillStyle = '#ff2a5f';
          drawTinyHeart(g, 160, 86, 14);
        } else if (scene === 2) {
          // Garden Prewed
          g.fillStyle = '#ffe082';
          for (let x = 20; x < 300; x += 36) g.fillRect(x, 140, 10, 10);
          drawPixelCharacter(g, 138, 154, 'groom', 1, 0, false, 2.6);
          drawPixelCharacter(g, 182, 154, 'bride', -1, 0, false, 2.6);
        } else if (scene === 3) {
          // Big Pixel Wedding Rings
          g.strokeStyle = '#ffd166';
          g.lineWidth = 10;
          g.strokeRect(102, 66, 56, 56);
          g.strokeRect(162, 66, 56, 56);
          g.fillStyle = '#72efdd';
          g.fillRect(182, 52, 16, 16);
          g.fillStyle = '#ff6b8b';
          drawTinyHeart(g, 160, 38, 12);
        } else {
          // Wedding Day Arch
          g.fillStyle = '#fff8e7';
          g.fillRect(85, 36, 150, 112);
          g.fillStyle = '#ff6b8b';
          g.fillRect(85, 36, 150, 16);
          drawPixelCharacter(g, 136, 154, 'groom', 1, 0, false, 2.7);
          drawPixelCharacter(g, 184, 154, 'bride', -1, 0, false, 2.7);
          g.fillStyle = '#ff2a5f';
          drawTinyHeart(g, 160, 74, 14);
        }
      };

      if (item.photo) {
        const img = new Image();
        img.onload = () => {
          const scale = Math.max(320 / img.width, 200 / img.height);
          const w = img.width * scale;
          const h = img.height * scale;
          g.fillStyle = '#2b2d42';
          g.fillRect(0, 0, 320, 200);
          g.drawImage(img, (320 - w) / 2, (200 - h) / 2, w, h);
        };
        img.onerror = drawScene;
        img.src = item.photo;
      } else {
        drawScene();
      }
    }

    /* =========================================================================
       11. POS 3: KOTAK HADIAH / AMPLOP DIGITAL
    ========================================================================= */
    let selectedGiftTab = 'bank';
    let selectedNominal = 100000;

    function openGiftModal() {
      const html = `
        <div style="text-align:center; margin-bottom:10px;">
          Doa restu Anda merupakan karunia terindah bagi kami. Namun jika ingin mengirimkan tanda kasih:
        </div>

        <div class="tab-row">
          <button class="tab-btn active" id="tab-bank" onclick="switchGiftTab('bank')">🏦 BANK</button>
          <button class="tab-btn" id="tab-ewallet" onclick="switchGiftTab('ewallet')">📱 E-WALLET</button>
          <button class="tab-btn" id="tab-qris" onclick="switchGiftTab('qris')">📷 QRIS</button>
        </div>

        <div id="gift-method-content" class="info-card"></div>

        <div class="info-card">
          <div class="pixel-title" style="font-size:10px; margin-bottom:8px; color:var(--brown);">💰 KIRIM HADIAH VIRTUAL</div>
          <div class="nominal-grid">
            <button class="nominal-btn" onclick="pickNominal(50000, this)">Rp 50.000</button>
            <button class="nominal-btn active" onclick="pickNominal(100000, this)">Rp 100.000</button>
            <button class="nominal-btn" onclick="pickNominal(250000, this)">Rp 250.000</button>
            <button class="nominal-btn" onclick="pickNominal(500000, this)">Rp 500.000</button>
          </div>
          <input type="text" id="gift-note" class="input-pixel" style="font-size:19px; margin-bottom:10px;" placeholder="Pesan singkat untuk ${esc(DATA.couple.groom)} &amp; ${esc(DATA.couple.bride)}..." />
          <button class="pixel-btn pink" style="width:100%;" onclick="sendGift()">🎁 KIRIM HADIAH SEKARANG</button>
        </div>
      `;
      openModal('🎁 KOTAK HADIAH / AMPLOP DIGITAL', html);
      switchGiftTab('bank');
    }

    function switchGiftTab(tab) {
      selectedGiftTab = tab;
      ['bank', 'ewallet', 'qris'].forEach(t => {
        const el = document.getElementById('tab-' + t);
        if (el) el.classList.toggle('active', t === tab);
      });
      const box = document.getElementById('gift-method-content');
      const banks = DATA.banks || [];
      if (tab === 'bank') {
        box.innerHTML = banks.length ? banks.map((b, i) => `
          ${i > 0 ? '<hr style="border:1px dashed var(--brown-light);">' : ''}
          <div style="display:flex; justify-content:space-between; align-items:center; ${i > 0 ? 'margin-top:8px;' : 'margin-bottom:8px;'} flex-wrap:wrap; gap:6px;">
            <div><b>${esc(b.bank)}</b> - ${esc(b.number)}<br><small>a.n ${esc(b.holder)}</small></div>
            <button class="pixel-btn" onclick="copyText('${esc(b.raw || '')}')">📋 Salin</button>
          </div>
        `).join('') : '<div style="text-align:center; color:var(--brown-light);">Belum ada rekening bank.</div>';
      } else if (tab === 'ewallet') {
        const e = DATA.ewallet;
        box.innerHTML = e ? `
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px;">
            <div><b>${esc(e.name)}</b><br>${esc(e.number)} (${esc(e.holder)})</div>
            <button class="pixel-btn" onclick="copyText('${esc(e.raw || '')}')">📋 Salin</button>
          </div>
        ` : '<div style="text-align:center; color:var(--brown-light);">Belum ada data e-wallet.</div>';
      } else {
        box.innerHTML = `
          <div style="text-align:center;">
            <div style="margin-bottom:6px;"><b>QRIS Pernikahan ${COUPLE_LABEL}</b></div>
            <canvas id="qris-canvas" width="120" height="120" style="border:4px solid var(--brown); background:#fff; image-rendering:pixelated;"></canvas>
          </div>
        `;
        setTimeout(() => {
          const qc = document.getElementById('qris-canvas');
          if (!qc) return;
          const q = qc.getContext('2d');
          q.fillStyle = '#000';
          for (let y = 8; y < 112; y += 8) {
            for (let x = 8; x < 112; x += 8) {
              if ((x * y + x + y) % 3 === 0 || (x < 32 && y < 32) || (x > 80 && y < 32) || (x < 32 && y > 80)) {
                q.fillRect(x, y, 6, 6);
              }
            }
          }
        }, 20);
      }
    }

    function pickNominal(val, btn) {
      Sound.click();
      selectedNominal = val;
      document.querySelectorAll('.nominal-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    }

    function sendGift() {
      Sound.fanfare();
      STATE.giftSent = true;
      STATE.giftAmount = selectedNominal;
      spawnHeartBurst(PLAYER.x, groundY - 40, 20);
      showToast(`Terima kasih ${STATE.guestName}! Hadiah Rp ${selectedNominal.toLocaleString('id-ID')} terkirim ❤️`);
      closeModal();
    }

    /* =========================================================================
       12. POS 4: LUCKY WHEEL MERCHANDISE
    ========================================================================= */
    const WHEEL_COLORS = ['#ff6b8b', '#ffd166', '#72efdd', '#a7c957', '#ff9f1c', '#b5838d', '#8ecae6', '#f4a261'];
    let wheelAngle = 0;
    let spinning = false;

    function prizeName(prize) {
      return typeof prize === 'string' ? prize : (prize && prize.name ? prize.name : '');
    }

    function prizeList() {
      return (STATE.spins || []).map(p => typeof p === 'string' ? { name: p } : p).filter(p => p && p.name);
    }

    function openSpinModal() {
      const liveDisabled = STATE.spinDone || !DATA.demo;
      const html = `
        <div style="text-align:center;">
          <div>Putar roda keberuntungan untuk mendapatkan <b>Merchandise Spesial</b> dari ${COUPLE_LABEL}!</div>
          <div class="wheel-wrap">
            <div class="wheel-pointer"></div>
            <canvas id="wheel-canvas" width="260" height="260"></canvas>
          </div>
          <button id="btn-spin-now" class="pixel-btn pink" style="width:100%;" onclick="startSpin()" ${liveDisabled ? 'disabled' : ''}>
            ${STATE.spinDone ? '✅ SUDAH MEMUTAR HADIAH' : (DATA.demo ? '🎡 PUTAR HADIAH!' : 'Mengecek token tamu...')}
          </button>
          <div id="ticket-area"></div>
        </div>
      `;
      openModal('🎡 PUTARAN HADIAH MERCHANDISE', html);
      drawWheel();
      if (DATA.demo) {
        if (STATE.spinDone && STATE.wonPrize) renderTicket();
      } else {
        prepareLiveWheel();
      }
    }

    async function prepareLiveWheel() {
      const btn = document.getElementById('btn-spin-now');
      const area = document.getElementById('ticket-area');
      const ts = await fetchTokenState();
      drawWheel();
      if (!btn) return;

      if (!ts || !ts.token_valid) {
        btn.textContent = 'LINK TAMU TIDAK VALID';
        if (area) area.innerHTML = '<div style="font-size:17px; color:var(--brown-light); margin-top:8px;">Roda hadiah membutuhkan link undangan resmi berisi token tamu. Minta link khusus ke admin.</div>';
        return;
      }

      if (ts.already_spun) {
        STATE.spinDone = true;
        STATE.wonPrize = ts.prize ? ts.prize.name : STATE.wonPrize;
        STATE.claimCode = ts.claim_code || STATE.claimCode;
        btn.disabled = true;
        btn.textContent = '✅ SUDAH MEMUTAR HADIAH';
        renderTicket();
        return;
      }

      if (ts.can_spin) {
        btn.disabled = false;
        btn.textContent = '🎡 PUTAR HADIAH!';
      } else {
        btn.disabled = true;
        btn.textContent = 'STOK HADIAH HABIS';
        if (area) area.innerHTML = '<div style="font-size:17px; color:var(--brown-light); margin-top:8px;">Stok hadiah sedang habis. Silakan hubungi admin.</div>';
      }
    }

    async function fetchTokenState() {
      if (STATE.tokenChecked) return STATE.tokenState;
      STATE.tokenChecked = true;
      if (!DATA.token || !DATA.state_url) {
        STATE.tokenState = { token_valid: false };
        return STATE.tokenState;
      }
      try {
        const response = await fetch(DATA.state_url + '?token=' + encodeURIComponent(DATA.token), { headers: { 'Accept': 'application/json' } });
        const json = await response.json();
        STATE.tokenState = json;
        if (Array.isArray(json.prizes) && json.prizes.length) STATE.spins = json.prizes;
        if (json.already_spun) {
          STATE.spinDone = true;
          STATE.wonPrize = json.prize ? json.prize.name : null;
          STATE.claimCode = json.claim_code || null;
        }
        return json;
      } catch (e) {
        STATE.tokenState = { token_valid: false };
        return STATE.tokenState;
      }
    }

    function drawWheel() {
      const c = document.getElementById('wheel-canvas');
      if (!c) return;
      const prizes = prizeList();
      if (!prizes.length) return;
      const w = c.getContext('2d');
      const cx = 130, cy = 130, r = 122;
      const arc = (Math.PI * 2) / prizes.length;

      w.clearRect(0, 0, 260, 260);
      for (let i = 0; i < prizes.length; i++) {
        const a = wheelAngle + i * arc;
        w.beginPath();
        w.moveTo(cx, cy);
        w.arc(cx, cy, r, a, a + arc);
        w.fillStyle = WHEEL_COLORS[i % WHEEL_COLORS.length];
        w.fill();
        w.strokeStyle = '#5c3a21';
        w.lineWidth = 3;
        w.stroke();

        // Label
        w.save();
        w.translate(cx, cy);
        w.rotate(a + arc / 2);
        w.textAlign = 'right';
        w.fillStyle = '#2c1e16';
        w.font = 'bold 12px monospace';
        w.fillText(prizeName(prizes[i]).split(' ')[0].slice(0, 9), r - 12, 4);
        w.restore();
      }
      // Center Hub
      w.beginPath();
      w.arc(cx, cy, 20, 0, Math.PI * 2);
      w.fillStyle = '#fff8e7';
      w.fill();
      w.lineWidth = 4;
      w.strokeStyle = '#5c3a21';
      w.stroke();
    }

    function animateWheelTo(targetIdx, done) {
      const prizes = prizeList();
      const arc = (Math.PI * 2) / prizes.length;
      const start = wheelAngle;
      const twoPi = Math.PI * 2;
      const startNorm = ((start % twoPi) + twoPi) % twoPi;
      const desiredNorm = ((Math.PI * 1.5 - (targetIdx + 0.5) * arc) % twoPi + twoPi) % twoPi;
      let delta = desiredNorm - startNorm;
      if (delta < 0) delta += twoPi;
      const finalAngle = start + twoPi * (5 + Math.floor(Math.random() * 3)) + delta;
      const duration = 3600;
      const t0 = performance.now();
      let lastSeg = -1;
      spinning = true;

      function frame(now) {
        const t = Math.min(1, (now - t0) / duration);
        const eased = 1 - Math.pow(1 - t, 3);
        wheelAngle = start + (finalAngle - start) * eased;
        drawWheel();
        const seg = Math.floor((((wheelAngle % twoPi) + twoPi) % twoPi) / twoPi * prizes.length);
        if (seg !== lastSeg) {
          Sound.tick();
          lastSeg = seg;
        }
        if (t < 1) {
          requestAnimationFrame(frame);
        } else {
          wheelAngle = finalAngle;
          drawWheel();
          spinning = false;
          done();
        }
      }
      requestAnimationFrame(frame);
    }

    async function startSpin() {
      if (spinning || STATE.spinDone) return;
      const prizes = prizeList();
      const btn = document.getElementById('btn-spin-now');
      if (!prizes.length) {
        showToast('Belum ada hadiah.');
        return;
      }

      if (DATA.demo) {
        if (btn) btn.disabled = true;
        const idx = Math.floor(Math.random() * prizes.length);
        animateWheelTo(idx, () => {
          STATE.spinDone = true;
          STATE.wonPrize = prizeName(prizes[idx]);
          STATE.claimCode = 'DE-2026-' + Math.floor(1000 + Math.random() * 9000);
          Sound.fanfare();
          spawnHeartBurst(PLAYER.x, groundY - 60, 26);
          if (btn) btn.textContent = '✅ HADIAH DIDAPATKAN!';
          renderTicket();
        });
        return;
      }

      if (btn) btn.disabled = true;
      try {
        const response = await fetch(DATA.spin_url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': DATA.csrf || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify({ token: DATA.token })
        });
        const json = await response.json();
        if (!response.ok) {
          showToast(json.message || 'Gagal memutar hadiah.');
          if (btn) btn.disabled = false;
          return;
        }
        if (Array.isArray(json.prizes) && json.prizes.length) STATE.spins = json.prizes;
        if (json.status === 'no_stock' || !json.prize) {
          showToast(json.message || 'Stok hadiah sedang habis.');
          if (btn) btn.textContent = 'STOK HADIAH HABIS';
          drawWheel();
          return;
        }
        STATE.tokenState = Object.assign({}, STATE.tokenState, {
          token_valid: true,
          already_spun: true,
          can_spin: false,
          prize: json.prize,
          claim_code: json.claim_code,
          claimed: !!json.claimed,
          prizes: STATE.spins
        });
        const current = prizeList();
        let idx = current.findIndex(p => String(p.id) === String(json.prize.id));
        if (idx < 0) idx = current.findIndex(p => p.name === json.prize.name);
        if (idx < 0) idx = 0;
        drawWheel();
        animateWheelTo(idx, () => {
          STATE.spinDone = true;
          STATE.wonPrize = json.prize.name;
          STATE.claimCode = json.claim_code;
          Sound.fanfare();
          spawnHeartBurst(PLAYER.x, groundY - 60, 26);
          if (btn) btn.textContent = '✅ HADIAH DIDAPATKAN!';
          renderTicket();
        });
      } catch (e) {
        showToast('Koneksi gagal. Coba lagi.');
        if (btn) btn.disabled = false;
      }
    }

    function renderTicket() {
      const area = document.getElementById('ticket-area');
      if (!area) return;
      area.innerHTML = `
        <div class="ticket-box">
          <div class="pixel-title" style="font-size:10px; color:var(--pink-dark); margin-bottom:6px;">🎉 TIKET KLAIM MERCHANDISE</div>
          <div>Selamat <b>${esc(STATE.guestName)}</b>! Kamu memenangkan:</div>
          <div class="pixel-title" style="font-size:12px; color:var(--green-dark); margin:8px 0;">${esc(STATE.wonPrize)}</div>
          <div style="background:#fff; border:2px solid var(--brown); padding:4px 10px; display:inline-block; font-family:var(--font-pixel); font-size:11px;">
            KODE: ${esc(STATE.claimCode)}
          </div>
          <div style="font-size:17px; color:var(--brown-light); margin-top:6px;">Tunjukkan kode ini di meja souvenir resepsi!</div>
        </div>
      `;
    }

    /* =========================================================================
       13. POS 5: PELAMINAN (RPG DIALOGUE & BUKU TAMU RSVP)
    ========================================================================= */
    let dialogueLines = [];
    let dialogueIdx = 0;

    function startPelaminanDialogue() {
      STATE.dialogueOpen = true;
      Sound.fanfare();
      spawnHeartBurst(STATIONS[4].x, groundY - 120, 30);

      const prizeMsg = STATE.wonPrize
        ? `Wah, selamat juga ya sudah memenangkan ${STATE.wonPrize}! Jangan lupa ditukar di meja souvenir nanti!`
        : `Jangan lupa mampir ke stan Putaran Hadiah tadi ya untuk ambil merchandise spesial dari kami!`;

      const giftMsg = STATE.giftSent
        ? `Terima kasih banyak juga atas tanda kasih yang sudah kamu kirimkan. Semoga rezekinya makin berlimpah!`
        : `Kehadiran dan doa restumu di hari bahagia kami sudah menjadi hadiah terindah bagi kami berdua.`;

      dialogueLines = [
        { speaker: DATA.couple.groom.toUpperCase(), portrait: 'groom', text: `Halo ${STATE.guestName}! Selamat datang di hari pernikahan kami! Senang sekali kamu sudah berjalan jauh sampai ke pelaminan.` },
        { speaker: DATA.couple.bride.toUpperCase(), portrait: 'bride', text: `Hai ${STATE.guestName}! Terima kasih sudah meluangkan waktu bermain dan merayakan momen spesial kami berdua ❤️` },
        { speaker: DATA.couple.groom.toUpperCase(), portrait: 'groom', text: giftMsg },
        { speaker: DATA.couple.bride.toUpperCase(), portrait: 'bride', text: prizeMsg + ' Yuk isi Buku Tamu & Doa di bawah ini!' }
      ];

      dialogueIdx = 0;
      document.getElementById('rpg-dialogue').style.display = 'block';
      renderDialogueLine();
    }

    function renderDialogueLine() {
      const line = dialogueLines[dialogueIdx];
      document.getElementById('rpg-speaker').textContent = line.speaker;
      document.getElementById('rpg-text').textContent = line.text;

      const pc = document.getElementById('rpg-portrait');
      const pctx = pc.getContext('2d');
      pctx.clearRect(0, 0, 32, 32);
      drawPixelHead(pctx, 16, 24, line.portrait, 1.9);

      const actions = document.getElementById('rpg-actions');
      if (dialogueIdx < dialogueLines.length - 1) {
        actions.innerHTML = `<button class="pixel-btn pink" onclick="nextDialogue()">LANJUT ▶</button>`;
      } else {
        actions.innerHTML = `
          <button class="pixel-btn green" onclick="openGuestbookModal()">✍️ BUKU TAMU &amp; RSVP</button>
          <button class="pixel-btn secondary" onclick="closeDialogue()">JELAJAHI LAGI</button>
        `;
      }
    }

    function nextDialogue() {
      Sound.click();
      dialogueIdx++;
      renderDialogueLine();
    }

    function closeDialogue() {
      Sound.click();
      STATE.dialogueOpen = false;
      document.getElementById('rpg-dialogue').style.display = 'none';
    }

    function openGuestbookModal() {
      closeDialogue();
      const renderList = () => STATE.rsvpList.map(r => `
        <div class="wish-item">
          <div style="display:flex; justify-content:space-between; font-weight:bold;">
            <span>${esc(r.name)}</span>
            <span style="color:var(--green-dark);">[${esc(r.status)}]</span>
          </div>
          <div style="font-size:19px;">${esc(r.msg)}</div>
        </div>
      `).join('') || '<div style="text-align:center;font-size:18px;color:var(--brown-light);">Belum ada ucapan. Jadilah yang pertama!</div>';

      const html = `
        <div class="info-card">
          <div class="pixel-title" style="font-size:10px; margin-bottom:8px; color:var(--pink-dark);">✍️ KIRIM UCAPAN &amp; KONFIRMASI HADIR</div>
          <select id="rsvp-status" class="input-pixel" style="font-size:19px; margin-bottom:8px;">
            <option value="Hadir">✅ Saya Akan Hadir</option>
            <option value="Masih Ragu">🤔 Masih Ragu</option>
            <option value="Tidak Hadir">💌 Berhalangan Hadir</option>
          </select>
          <input type="text" id="rsvp-msg" class="input-pixel" style="font-size:19px; margin-bottom:8px;" placeholder="Tulis doa terbaik untuk ${esc(DATA.couple.groom)} &amp; ${esc(DATA.couple.bride)}..." />
          <button class="pixel-btn green" style="width:100%;" onclick="submitRSVP()">💌 KIRIM UCAPAN</button>
        </div>

        <div class="pixel-title" style="font-size:10px; margin:10px 0 8px 0;">💬 UCAPAN TAMU (${STATE.rsvpList.length})</div>
        <div id="rsvp-list-box">${renderList()}</div>

        <div style="display:flex; gap:8px; margin-top:12px;">
          <button class="pixel-btn secondary" style="flex:1;" onclick="closeModal()">🚶 JELAJAHI LAGI</button>
          <button class="pixel-btn" style="flex:1;" onclick="location.reload()">🔄 MAIN ULANG</button>
        </div>
      `;
      openModal('💑 BUKU TAMU & DOA', html);
    }

    let rsvpSending = false;

    async function submitRSVP() {
      if (rsvpSending) return;
      const msg = document.getElementById('rsvp-msg').value.trim();
      const status = document.getElementById('rsvp-status').value;
      if (!msg) {
        showToast('Tulis ucapan doa terlebih dahulu ya!');
        return;
      }

      if (!DATA.demo && DATA.rsvp_url) {
        rsvpSending = true;
        const statusMap = { 'Hadir': 'attending', 'Masih Ragu': 'maybe', 'Tidak Hadir': 'not_attending' };
        try {
          const body = new URLSearchParams({
            _token: DATA.csrf,
            name: STATE.guestName === 'Tamu Spesial' ? 'Tamu Undangan' : STATE.guestName,
            rsvp_status: statusMap[status] || 'attending',
            message: msg
          });
          const response = await fetch(DATA.rsvp_url, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': DATA.csrf || ''
            },
            body
          });
          if (!response.ok) {
            showToast('Gagal mengirim ucapan. Coba lagi.');
            return;
          }
        } catch (e) {
          showToast('Koneksi gagal. Coba lagi.');
          return;
        } finally {
          rsvpSending = false;
        }
      }

      Sound.fanfare();
      STATE.rsvpList.unshift({ name: STATE.guestName, status, msg });
      showToast('Ucapan berhasil dikirim! Terima kasih ❤️');
      openGuestbookModal();
    }

    /* =========================================================================
       14. INIT ON WINDOW LOAD
    ========================================================================= */
    window.onload = function () {
      runLoading();
    };
  </script>
</body>
</html>