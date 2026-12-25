(function () {
    'use strict';

    const DATA = window.__DESA_BAHAGIA__ || {};
    const IMG = (DATA.img_base || '/assets/themes/desa-bahagia/img').replace(/\/$/, '');
    const stage = document.getElementById('vbStage');
    const viewport = document.getElementById('vbViewport');
    if (!stage || !viewport) return;

    const esc = (v) => String(v == null ? '' : v).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const $ = (sel, root) => (root || document).querySelector(sel);

    const overlay = document.createElement('div');
    overlay.id = 'vbOverlay';
    overlay.style.cssText = 'position:absolute;inset:0;z-index:20;pointer-events:none;';
    stage.appendChild(overlay);

    const SPRITE_DIRS = { down: 0, up: 1, left: 2, right: 2 };
    const GUESTS = [
        { id: 'g1', name: 'Batik Cokelat', file: 'guest_1.png' },
        { id: 'g2', name: 'Kebaya Pink', file: 'guest_2.png' },
        { id: 'g3', name: 'Kemeja Putih', file: 'guest_3.png' },
        { id: 'g4', name: 'Kebaya Hijab', file: 'guest_4.png' },
        { id: 'g5', name: 'Jas Biru', file: 'guest_5.png' },
        { id: 'g6', name: 'Kebaya Biru', file: 'guest_6.png' },
        { id: 'g7', name: 'Batik Hijau', file: 'guest_7.png' },
        { id: 'g8', name: 'Kebaya Ungu', file: 'guest_8.png' },
    ];
    const NODES = {
        spawn: { x: 120, y: 374 }, gate: { x: 120, y: 340 }, lower: { x: 120, y: 260 },
        info: { x: 60, y: 260 }, lowerW: { x: 32, y: 260 }, rsvp: { x: 180, y: 260 }, lowerE: { x: 208, y: 260 },
        bridgeS: { x: 120, y: 212 }, bridgeN: { x: 120, y: 166 }, upper: { x: 120, y: 120 },
        mail: { x: 66, y: 120 }, upperW: { x: 40, y: 120 }, gift: { x: 176, y: 120 }, upperE: { x: 200, y: 120 },
        stage: { x: 120, y: 62 }, stageW: { x: 86, y: 60 }, stageE: { x: 154, y: 60 },
    };
    const EDGES = [
        ['spawn', 'gate'], ['gate', 'lower'], ['lower', 'info'], ['info', 'lowerW'], ['lower', 'rsvp'], ['rsvp', 'lowerE'],
        ['lower', 'bridgeS'], ['bridgeS', 'bridgeN'], ['bridgeN', 'upper'], ['upper', 'mail'], ['mail', 'upperW'],
        ['upper', 'gift'], ['gift', 'upperE'], ['upper', 'stage'], ['stage', 'stageW'], ['stage', 'stageE'],
    ];
    const HOTSPOTS = [
        { key: 'undangan', node: 'info', label: 'Undangan', labelAt: { x: 60, y: 219 }, hit: [40, 220, 80, 252], face: 'up' },
        { key: 'profil', node: 'stage', label: 'Profil & Cerita', labelAt: { x: 120, y: 6 }, hit: [86, 0, 154, 44], face: 'up' },
        { key: 'rsvp', node: 'rsvp', label: 'RSVP', labelAt: { x: 181, y: 219 }, hit: [162, 220, 200, 252], face: 'up' },
        { key: 'ucapan', node: 'mail', label: 'Kirim Ucapan', labelAt: { x: 66, y: 84 }, hit: [52, 84, 84, 114], face: 'up' },
        { key: 'gift', node: 'gift', label: 'Hadiah', labelAt: { x: 178, y: 78 }, hit: [162, 78, 196, 114], face: 'up' },
        { key: 'galeri', node: 'upperE', label: 'Galeri', labelAt: { x: 192, y: 139 }, hit: [156, 134, 230, 172], face: 'down' },
    ];
    const NAV_ITEMS = [
        { key: 'undangan', label: 'Undangan', node: 'info' },
        { key: 'profil', label: 'Profil', node: 'stage' },
        { key: 'rsvp', label: 'RSVP', node: 'rsvp' },
        { key: 'ucapan', label: 'Ucapan', node: 'mail' },
        { key: 'gift', label: 'Hadiah', node: 'gift' },
        { key: 'galeri', label: 'Galeri', node: 'upperE' },
    ];
    const PANEL_TITLES = {
        undangan: 'Undangan', profil: 'Profil Mempelai', rsvp: 'Buku Tamu & RSVP',
        ucapan: 'Kotak Ucapan', gift: 'Tanda Kasih', galeri: 'Galeri Foto',
    };
    const STATION_DIALOGS = {
        undangan: { who: 'Papan Pengumuman', lines: ['Ini papan pengumuman undangan pernikahan kami. Ketuk Lihat untuk membaca detail acaranya, ya!'] },
        profil: { who: DATA.couple ? DATA.couple.title : '', lines: ['Halo! Ini profil singkat kami berdua. Ketuk Lihat untuk mengenal kami lebih dekat.'] },
        rsvp: { who: 'Buku Tamu', lines: ['Silakan tulis kehadiran dan doa terbaikmu di Buku Tamu kami.'] },
        ucapan: { who: 'Kotak Pos', lines: ['Ada banyak ucapan manis dari tamu di Kotak Pos ini. Ketuk Lihat untuk membacanya!'] },
        gift: { who: 'Tumpukan Kado', lines: ['Kalau ingin memberi tanda kasih, amplop digitalnya ada di sini.'] },
        galeri: { who: 'Galeri Foto', lines: ['Ini galeri kenangan kami. Ketuk Lihat untuk melihat foto-fotonya.'] },
    };
    const CRITTERS = {
        chicken: { file: 'chicken.png', w: 36, h: 32, sheet: 72, frame: -36, unitW: 9, unitH: 8 },
        duck: { file: 'duck.png', w: 40, h: 32, sheet: 80, frame: -40, unitW: 10, unitH: 8 },
    };
    const DESA_CRITTERS = [
        { kind: 'chicken', at: { x: 52, y: 336 }, roam: 26, duration: 9, delay: 0 },
        { kind: 'chicken', at: { x: 170, y: 334 }, roam: 20, duration: 7, delay: 2 },
        { kind: 'chicken', at: { x: 150, y: 86 }, roam: 14, duration: 6, delay: 1 },
        { kind: 'duck', at: { x: 40, y: 190 }, roam: 44, duration: 14, delay: 0 },
        { kind: 'duck', at: { x: 170, y: 186 }, roam: 36, duration: 12, delay: 3 },
    ];
    const LANTERN_POSITIONS = [
        { x: 92, y: 92 }, { x: 150, y: 92 }, { x: 88, y: 226 }, { x: 152, y: 226 }, { x: 90, y: 160 }, { x: 146, y: 158 },
        { x: 92, y: 318 }, { x: 148, y: 318 }, { x: 28, y: 94 }, { x: 212, y: 94 }, { x: 28, y: 226 }, { x: 214, y: 226 },
        { x: 76, y: 348 }, { x: 164, y: 348 },
    ];
    const HUNT_POINTS = [
        { x: 32, y: 260 }, { x: 208, y: 260 }, { x: 40, y: 120 }, { x: 86, y: 60 }, { x: 154, y: 60 },
        { x: 94, y: 260 }, { x: 146, y: 260 }, { x: 96, y: 120 }, { x: 146, y: 120 }, { x: 120, y: 190 },
    ];
    const ICONS = {
        undangan: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scroll-text size-5"><path d="M15 12h-5"></path><path d="M15 8h-5"></path><path d="M19 17V5a2 2 0 0 0-2-2H4"></path><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"></path></svg>',
        profil: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart size-5"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>',
        rsvp: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-pen size-5"><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"></path></svg>',
        ucapan: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail size-5"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>',
        gift: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gift size-5"><rect x="3" y="8" width="18" height="4" rx="1"></rect><path d="M12 8v13"></path><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"></path><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"></path></svg>',
        galeri: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image size-5"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path></svg>',
        close: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x size-4"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>',
        marker: '<svg viewBox="0 0 7 7" class="game-village_labelMarker__hEeqi game-village_pixel__Tx9AM" aria-hidden="true"><title>Penanda</title><path d="M0 0h7v3H5v2H4v1H3V5H2V3H0z" fill="#f3c845" stroke="#4a2c16" stroke-width=".6"></path></svg>',
    };

    const state = {
        screen: 'cover',
        guestName: DATA.guest_name || '',
        guestChar: GUESTS[0],
        player: { x: NODES.spawn.x, y: NODES.spawn.y, facing: 'up', anim: 0, animTime: 0, route: [] },
        cam: { x: 0, y: 0 },
        pendingHotspot: null,
        dialogue: null,
        dialogueTimer: null,
        panel: null,
        centerModal: null,
        sheet: null,
        toastTimer: null,
        hunt: { spots: [], found: [], key: '' },
        lastTs: 0,
        rsvp: null,
        musicOn: false,
        audio: null,
        chooseName: '',
        joystick: { active: false, x: 0, y: 0 },
        keys: new Set(),
        joyMoving: false,
        hintShown: false,
        hintTimer: null,
    };

    function toast(msg) {
        let t = document.getElementById('vbToast');
        if (!t) {
            t = document.createElement('div');
            t.id = 'vbToast';
            t.style.cssText = 'position:absolute;left:50%;top:16px;transform:translateX(-50%);z-index:70;max-width:calc(100% - 32px);padding:8px 14px;border-radius:10px;border:2px solid #4a2c16;background:#fffaf0;color:#3b2a1c;font-size:12px;font-weight:600;text-align:center;box-shadow:0 3px 0 #4a2c16;pointer-events:none;opacity:0;transition:opacity .2s;';
            stage.appendChild(t);
        }
        t.textContent = msg;
        t.style.opacity = '1';
        clearTimeout(state.toastTimer);
        state.toastTimer = setTimeout(() => { t.style.opacity = '0'; }, 2600);
    }

    function closeAllOverlays() {
        closeCenterModal();
        closeSheet();
        closeDialogue();
    }

    function initMusic() {
        if (!DATA.music_url || state.audio) return;
        state.audio = new Audio(DATA.music_url);
        state.audio.loop = true;
        state.audio.preload = 'auto';
        state.audio.volume = 0.65;
    }

    function playMusic() {
        initMusic();
        if (!state.audio || state.musicOn) return;
        state.audio.play().then(() => {
            state.musicOn = true;
            updateMusicButton();
        }).catch(() => {});
    }

    function updateMusicButton() {
        const mb = $('#vbMusicBtn');
        if (mb) mb.textContent = state.musicOn ? '🎵' : '🔇';
    }

    /* ============================== COVER ============================== */
    function renderCover() {
        state.screen = 'cover';
        viewport.innerHTML = '';
        overlay.style.pointerEvents = 'auto';
        const guestCard = state.guestName
            ? `<div class="game-village_panelBox__gyy3f mt-6 px-5 py-2.5"><p class="text-xs text-[color:var(--ink-soft)]">Kepada Yth.</p><p class="game-village_fontPixel__fN5Hc text-lg">${esc(state.guestName)}</p></div>`
            : '';
        overlay.innerHTML = `
            <div class="absolute inset-0 z-50 overflow-hidden" id="vbCover">
                <div class="game-village_coverBg__jgyHh game-village_pixel__Tx9AM" style="background-image:url(${IMG}/map.png);"></div>
                <div class="relative flex h-full flex-col items-center justify-center px-6 text-center">
                    <p class="game-village_fontPixel__fN5Hc text-sm tracking-[0.3em] text-[color:var(--cream)]">THE WEDDING OF</p>
                    <h1 class="game-village_coverTitle__UsVwZ game-village_fontPixel__fN5Hc mt-3 break-words text-5xl leading-none">${esc(DATA.couple.groom.name)}</h1>
                    <p class="game-village_fontPixel__fN5Hc my-2 text-3xl text-[#f3c845]">&amp;</p>
                    <h1 class="game-village_coverTitle__UsVwZ game-village_fontPixel__fN5Hc break-words text-5xl leading-none">${esc(DATA.couple.bride.name)}</h1>
                    ${DATA.cover_date ? `<p class="mt-4 text-xl font-bold tracking-[0.25em] text-[color:var(--cream)] [text-shadow:0_2px_0_#5b3b1d]">${esc(DATA.cover_date)}</p>` : ''}
                    ${guestCard}
                    <button type="button" id="vbOpenBtn" class="game-village_btn__LdIjs game-village_fontPixel__fN5Hc mt-7">Buka Undangan</button>
                </div>
            </div>`;
        const btn = $('#vbOpenBtn');
        if (btn) btn.addEventListener('click', () => { playMusic(); showChoose(); });
    }

    /* ============================ CHOOSE ============================ */
    function showChoose() {
        state.screen = 'choose';
        closeAllOverlays();
        overlay.style.pointerEvents = 'auto';
        let saved = '';
        try { saved = localStorage.getItem('weddintation-desa-nick') || ''; } catch (e) {}
        state.chooseName = saved || state.guestName || '';
        const charsHtml = GUESTS.map((g, i) => `
            <button type="button" data-char="${g.id}" class="flex min-w-0 flex-col items-center rounded-xl border-[3px] border-[color:var(--wood-dark)] bg-[color:var(--paper-3)] px-1 pb-2 pt-2 shadow-[0_3px_0_var(--wood-dark)] active:translate-y-[2px] active:shadow-[0_1px_0_var(--wood-dark)]">
                <div class="game-village_sprite__da11o game-village_pixel__Tx9AM !relative" style="width:48px;height:78px;background-image:url(${IMG}/${g.file});background-size:144px 234px;background-position:0px 0px;"></div>
                <span class="mt-1 line-clamp-2 break-words text-[11px] font-semibold leading-tight">${esc(g.name)}</span>
            </button>`).join('');
        overlay.innerHTML = `
            <div class="absolute inset-0 z-40 flex items-center justify-center bg-black/35 p-5">
                <div class="game-village_panelBox__gyy3f game-village_fadeIn__3z86_ flex max-h-full w-full max-w-md flex-col p-4 text-center">
                    <p class="game-village_fontPixel__fN5Hc mb-3 text-xl">Pilih karaktermu:</p>
                    <div class="mb-3 text-left">
                        <label for="game-nick" class="mb-1 block text-xs font-semibold text-[color:var(--ink-soft)]">Namamu (terlihat oleh tamu lain yang sedang online)</label>
                        <input id="game-nick" maxlength="14" placeholder="mis. Budi" class="w-full rounded-lg border-2 border-[color:var(--wood-dark)] bg-[color:var(--paper-3)] px-3 py-2 text-sm outline-none" value="${esc(state.chooseName)}">
                    </div>
                    <div class="grid min-h-0 grid-cols-4 gap-2 overflow-y-auto overscroll-contain pb-1">${charsHtml}</div>
                    <p class="mt-2 text-[11px] leading-snug text-[color:var(--ink-soft)]">🕹️ Geser analog kiri bawah untuk berjalan, atau ketuk jalan / papan nama untuk langsung menuju pos.</p>
                </div>
            </div>`;
        const input = $('#game-nick');
        if (input) input.addEventListener('input', (e) => { state.chooseName = e.target.value.slice(0, 14); });
        overlay.querySelectorAll('[data-char]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const guest = GUESTS.find((g) => g.id === btn.getAttribute('data-char')) || GUESTS[0];
                const name = (state.chooseName || '').trim().slice(0, 14);
                try { if (name) localStorage.setItem('weddintation-desa-nick', name); } catch (e) {}
                playMusic();
                enterWorld(guest, name || state.guestName || 'Tamu Undangan');
            });
        });
    }

    /* ============================ WORLD ============================ */
    function renderNav() {
        const items = NAV_ITEMS.filter((n) => n.key !== 'galeri' || (DATA.gallery && DATA.gallery.length > 0));
        return items.map((item) => `
            <button type="button" data-nav="${item.key}" class="game-village_navBtn__0UXeY game-village_fontPixel__fN5Hc">${ICONS[item.key]}${esc(item.label)}</button>`).join('');
    }

    function enterWorld(guestChar, guestName) {
        closeAllOverlays();
        state.screen = 'play';
        state.guestChar = guestChar;
        state.guestName = guestName;
        state.player = { x: NODES.spawn.x, y: NODES.spawn.y, facing: 'up', anim: 0, animTime: 0, route: [] };
        state.cam = { x: 0, y: 0 };
        state.pendingHotspot = null;
        overlay.style.pointerEvents = 'none';

        const hotspots = HOTSPOTS.filter((h) => h.key !== 'galeri' || (DATA.gallery && DATA.gallery.length > 0));
        const labelsHtml = hotspots.map((h) => `
            <div class="game-village_label__NjfOk game-village_fontPixel__fN5Hc" data-hotspot="${h.key}" data-node="${h.node}" style="left:${4 * h.labelAt.x}px;top:${4 * h.labelAt.y}px;z-index:1000;pointer-events:auto;cursor:pointer;">${ICONS.marker}${esc(h.label)}</div>`).join('');
        const crittersHtml = DESA_CRITTERS.map((c) => {
            const cfg = CRITTERS[c.kind];
            return `<div class="game-village_critter__Akzja" style="left:${4 * c.at.x}px;top:${(c.at.y - cfg.unitH) * 4}px;z-index:${c.at.y};animation-duration:${c.duration}s;animation-delay:-${c.delay}s;--roam:${4 * c.roam}px;">
                <div class="game-village_critterBody__SOIR1 game-village_pixel__Tx9AM" style="width:${cfg.w}px;height:${cfg.h}px;background-image:url(${IMG}/${cfg.file});background-size:${cfg.sheet}px ${cfg.h}px;--frame:${cfg.frame}px;"></div>
            </div>`;
        }).join('');
        const groomPos = { x: 113, y: 37 };
        const bridePos = { x: 127, y: 37 };

        viewport.innerHTML = `
            <div class="game-village_world__4jwwO" id="vbWorld" style="width:960px;height:1600px;">
                <img src="${IMG}/map.png" alt="" width="960" height="1600" class="game-village_map__d_gAE game-village_pixel__Tx9AM" draggable="false">
                <div class="game-village_sprite__da11o game-village_pixel__Tx9AM game-village_couple__mIORp" style="width:64px;height:104px;background-image:url(${IMG}/groom_1.png);background-size:192px 312px;background-position:0px 0px;left:${4 * groomPos.x - 32}px;top:${4 * groomPos.y - 104}px;z-index:${groomPos.y};animation-delay:0s;"></div>
                <div class="game-village_sprite__da11o game-village_pixel__Tx9AM game-village_couple__mIORp" style="width:64px;height:104px;background-image:url(${IMG}/bride_1.png);background-size:192px 312px;background-position:0px 0px;left:${4 * bridePos.x - 32}px;top:${4 * bridePos.y - 104}px;z-index:${bridePos.y};animation-delay:0.4s;"></div>
                ${crittersHtml}
                <div id="vbHuntLayer" style="position:absolute;inset:0;pointer-events:none;"></div>
                <div id="vbLanternLayer" style="position:absolute;inset:0;pointer-events:none;"></div>
                <div id="vbLabels" style="position:absolute;inset:0;pointer-events:none;">${labelsHtml}</div>
                <div class="game-village_sprite__da11o" id="vbPlayer" style="left:0;top:0;width:64px;height:104px;z-index:374;">
                    <div class="game-village_shadow__C8u5j" style="left:10px;right:10px;bottom:-6px;height:14px;"></div>
                    <div id="vbPlayerSprite" class="game-village_sprite__da11o game-village_pixel__Tx9AM" style="width:64px;height:104px;background-image:url(${IMG}/${guestChar.file});background-size:192px 312px;background-position:0px 0px;left:0;top:0;"></div>
                </div>
            </div>`;

        viewport.querySelectorAll('[data-hotspot]').forEach((el) => {
            el.addEventListener('click', (e) => {
                e.stopPropagation();
                if (state.dialogue || state.panel || state.centerModal) return;
                routeToNode(el.getAttribute('data-node'), el.getAttribute('data-hotspot'));
            });
        });

        const musicBtn = DATA.music_url
            ? `<button type="button" id="vbMusicBtn" class="game-village_panelBox__gyy3f grid size-10 place-items-center rounded-full text-lg" style="pointer-events:auto;" aria-label="Musik">🔇</button>`
            : '';
        overlay.innerHTML = `
            <div class="pointer-events-none absolute left-3 top-16 z-30 flex max-w-[58%] flex-col items-start gap-2 [&>*]:pointer-events-auto">
                <button type="button" id="vbPhotoBtn" class="game-village_panelBox__gyy3f flex h-11 items-center gap-1.5 !rounded-full px-3 text-xs font-semibold">📸 Foto Bersama</button>
                <button type="button" id="vbHuntBtn" class="game-village_panelBox__gyy3f flex h-9 items-center gap-1.5 !rounded-full px-3 text-xs font-semibold">🌼 0/5</button>
            </div>
            ${musicBtn ? `<div class="absolute right-3 top-16 z-30">${musicBtn}</div>` : ''}
            <div id="vbMoveHint" class="game-village_panelBox__gyy3f game-village_fontPixel__fN5Hc" style="display:none;position:absolute;left:50%;top:12px;transform:translateX(-50%);z-index:36;padding:6px 10px;border-radius:9999px;font-size:9px;text-align:center;max-width:calc(100% - 24px);pointer-events:none;">🕹️ Geser analog kiri bawah / tombol arah / ketuk jalan</div>
            <div id="vbJoystick" class="absolute left-4 z-30" style="bottom:90px;pointer-events:auto;">
                <div id="vbJoyBase" style="width:112px;height:112px;border-radius:9999px;border:3px solid var(--wood-dark);background:rgba(255,250,240,.78);box-shadow:0 5px 0 var(--wood-dark),0 10px 22px rgba(0,0,0,.25);position:relative;touch-action:none;user-select:none;-webkit-user-select:none;cursor:grab;">
                    <div id="vbJoyKnob" style="position:absolute;left:50%;top:50%;width:48px;height:48px;border-radius:9999px;border:3px solid var(--wood-dark);background:var(--paper-2);box-shadow:0 3px 0 var(--wood-dark);transform:translate(-50%,-50%);pointer-events:none;"></div>
                </div>
                <div class="game-village_fontPixel__fN5Hc" style="margin-top:4px;text-align:center;font-size:9px;color:var(--cream);text-shadow:0 2px 0 rgba(0,0,0,.55);">GERAK</div>
            </div>
            <div id="vbDialogWrap" class="absolute inset-x-3 bottom-[84px] z-30"></div>
            <div id="vbSheetWrap"></div>
            <div id="vbCenterWrap"></div>
            <nav class="game-village_panelBox__gyy3f absolute inset-x-3 bottom-3 z-30 flex !rounded-2xl px-1 py-1" id="vbNav" style="pointer-events:auto;">${renderNav()}</nav>
        `;
        overlay.style.pointerEvents = 'none';

        const nav = $('#vbNav');
        nav.style.pointerEvents = 'auto';
        nav.querySelectorAll('[data-nav]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (state.dialogue || state.panel || state.centerModal) return;
                const item = NAV_ITEMS.find((n) => n.key === btn.getAttribute('data-nav'));
                if (item) routeToNode(item.node, item.key);
            });
        });
        const photoBtn = $('#vbPhotoBtn');
        if (photoBtn) photoBtn.addEventListener('click', () => { if (!state.dialogue) openPhotoBooth(); });
        const huntBtn = $('#vbHuntBtn');
        if (huntBtn) huntBtn.addEventListener('click', () => {
            const remaining = state.hunt.spots.length - state.hunt.found.length;
            toast(remaining > 0 ? `Cari ${remaining} bunga lagi di sekitar jalan untuk membuka hadiah.` : 'Semua bunga sudah ditemukan!');
        });
        if (musicBtn) {
            updateMusicButton();
            const mb = $('#vbMusicBtn');
            mb.addEventListener('click', () => {
                if (!state.audio) initMusic();
                if (state.musicOn) {
                    state.audio.pause(); state.musicOn = false; updateMusicButton();
                } else {
                    playMusic();
                }
            });
        }

        initJoystick();
        initKeyboard();
        initHunt();
        renderHuntItems();
        renderLanterns();
        updatePlayerDom(true);
        updateCamera(0, true);
        updateJoystickVisibility();
        startLoop();
        showDialogue({ who: DATA.couple.title, lines: [DATA.welcome || 'Selamat datang! Terima kasih sudah datang ke undangan pernikahan kami.'], hotspot: null });
    }

    /* ============================ HUNT ============================ */
    function initHunt() {
        let hash = 2166136261;
        const orderId = String(DATA.order_id || 'game-demo');
        for (let i = 0; i < orderId.length; i++) {
            hash = Math.imul(hash ^ orderId.charCodeAt(i), 16777619);
        }
        const pool = HUNT_POINTS.map((p, i) => ({ p, i }));
        const spots = [];
        while (spots.length < 5 && pool.length) {
            hash = Math.imul(hash ^ (hash >>> 13), 1274126177);
            spots.push(pool.splice((hash >>> 0) % pool.length, 1)[0].p);
        }
        const key = 'weddintation-desa-hunt:' + orderId;
        let found = [];
        try {
            const stored = JSON.parse(localStorage.getItem(key) || '[]');
            if (Array.isArray(stored)) found = stored.filter((n) => Number.isInteger(n) && n >= 0 && n < spots.length);
        } catch (e) {}
        state.hunt = { spots, found, key };
    }

    function renderHuntItems() {
        const layer = $('#vbHuntLayer');
        if (!layer) return;
        layer.innerHTML = state.hunt.spots.map((spot, index) => state.hunt.found.includes(index) ? '' : `
            <button type="button" data-hunt="${index}" aria-label="Ambil benda tersembunyi" class="game-village_huntItem__togf3" style="left:${4 * spot.x}px;top:${4 * spot.y}px;z-index:${spot.y - 1};animation-delay:-${(0.3 * index).toFixed(1)}s;pointer-events:auto;">🌼</button>`).join('');
        layer.querySelectorAll('[data-hunt]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                pickHunt(parseInt(btn.getAttribute('data-hunt'), 10));
            });
        });
        updateHuntBtn();
    }

    function pickHunt(index) {
        if (state.hunt.found.includes(index)) return;
        state.hunt.found.push(index);
        try { localStorage.setItem(state.hunt.key, JSON.stringify(state.hunt.found)); } catch (e) {}
        renderHuntItems();
        const remaining = state.hunt.spots.length - state.hunt.found.length;
        if (remaining > 0) {
            toast(`Cari ${remaining} bunga lagi di sekitar jalan untuk membuka hadiah.`);
        } else {
            toast('Semua ditemukan! Hadiahnya terbuka.');
            setTimeout(showHuntReward, 700);
        }
    }

    function updateHuntBtn() {
        const btn = $('#vbHuntBtn');
        if (!btn) return;
        btn.textContent = `🌼 ${state.hunt.found.length}/${state.hunt.spots.length}`;
    }

    function showHuntReward() {
        if (state.panel || state.dialogue) return;
        closeDialogue();
        let html = `<p class="whitespace-pre-line text-center text-sm">${esc(DATA.hunt_message || 'Selamat! Kamu menemukan semua bunga tersembunyi.')}</p>`;
        if (DATA.gallery && DATA.gallery.length) {
            html += `<img src="${esc(DATA.gallery[0].image)}" alt="Foto prewedding" class="mx-auto mt-3 max-h-[46vh] w-full rounded-xl border-[3px] border-[color:var(--wood-dark)] object-contain">`;
        }
        if (DATA.story && DATA.story.length) {
            html += `<ol class="mt-3 space-y-2">${DATA.story.map((s) => `
                <li class="rounded-xl border-2 border-[color:var(--paper-line)] bg-[color:var(--paper-3)] px-3 py-2">
                    <p class="text-sm font-bold">${s.date ? esc(s.date) + ' · ' : ''}${esc(s.title)}</p>
                    ${s.text ? `<p class="mt-0.5 text-sm">${esc(s.text)}</p>` : ''}
                </li>`).join('')}</ol>`;
        }
        openCenterModal('🌸 Hadiah terbuka!', html);
    }

    /* =========================== LANTERNS =========================== */
    function renderLanterns() {
        const layer = $('#vbLanternLayer');
        if (!layer) return;
        const wishes = (DATA.wishes || []).filter((w) => w && String(w.message || '').trim()).slice(0, LANTERN_POSITIONS.length);
        layer.innerHTML = wishes.map((w, idx) => {
            const pos = LANTERN_POSITIONS[idx];
            const shortName = String(w.name || 'Tamu').split(' ')[0].slice(0, 10);
            return `<button type="button" data-wish="${idx}" aria-label="Baca ucapan dari ${esc(w.name)}" class="game-village_lantern__1fLSg" style="left:${4 * pos.x}px;top:${4 * pos.y}px;z-index:${pos.y};animation-delay:-${(idx % 7 * 0.45).toFixed(2)}s;pointer-events:auto;">
                <span class="game-village_lanternIcon__sjRAa">🏮</span>
                <span class="game-village_lanternName__Xtnac game-village_fontPixel__fN5Hc">${esc(shortName)}</span>
            </button>`;
        }).join('');
        layer.querySelectorAll('[data-wish]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (state.dialogue) return;
                const wish = wishes[parseInt(btn.getAttribute('data-wish'), 10)];
                if (wish) openWishModal(wish);
            });
        });
    }

    function formatDate(value) {
        if (!value) return '';
        const d = new Date(value);
        if (isNaN(d.getTime())) return String(value);
        try { return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }); } catch (e) { return value; }
    }

    function openWishModal(wish) {
        const html = `
            <p class="whitespace-pre-line break-words text-[15px] leading-relaxed">${esc(wish.message)}</p>
            <p class="mt-2 text-[11px] text-[color:var(--ink-soft)]">${esc(formatDate(wish.created_at))}</p>
            <button type="button" id="vbAllWishes" class="game-village_btn__LdIjs game-village_fontPixel__fN5Hc mt-3 w-full !py-2 !text-base">Lihat semua ucapan</button>`;
        openCenterModal('Ucapan ' + wish.name, html, (wrap) => {
            const btn = $('#vbAllWishes', wrap);
            if (btn) btn.addEventListener('click', () => { closeCenterModal(); openPanel('ucapan'); });
        });
    }

    /* =========================== MOVEMENT =========================== */
    function buildAdj() {
        const adj = {};
        Object.keys(NODES).forEach((k) => { adj[k] = []; });
        EDGES.forEach(([a, b]) => { adj[a].push(b); adj[b].push(a); });
        return adj;
    }
    const ADJ = buildAdj();

    function nearestNode(x, y) {
        let best = 'spawn', bestDist = Infinity;
        Object.keys(NODES).forEach((k) => {
            const n = NODES[k];
            const d = Math.hypot(n.x - x, n.y - y);
            if (d < bestDist) { bestDist = d; best = k; }
        });
        return best;
    }

    function shortestNodePath(start, end) {
        if (start === end) return [];
        const prev = { [start]: null };
        const queue = [start];
        while (queue.length) {
            const cur = queue.shift();
            for (const next of ADJ[cur] || []) {
                if (!(next in prev)) {
                    prev[next] = cur;
                    if (next === end) {
                        const path = [];
                        let node = end;
                        while (node !== start) { path.unshift(node); node = prev[node]; }
                        return path;
                    }
                    queue.push(next);
                }
            }
        }
        return [];
    }

    function routeToNode(nodeKey, hotspotKey) {
        hideMoveHint();
        resetJoystick();
        state.joyMoving = false;
        const start = nearestNode(state.player.x, state.player.y);
        const path = shortestNodePath(start, nodeKey);
        state.player.route = path.map((k) => ({ x: NODES[k].x, y: NODES[k].y }));
        state.pendingHotspot = hotspotKey || null;
        if (!state.player.route.length && state.pendingHotspot) {
            const key = state.pendingHotspot;
            state.pendingHotspot = null;
            triggerStationDialog(key);
        }
    }

    function projectOnSeg(px, py, ax, ay, bx, by) {
        const dx = bx - ax, dy = by - ay;
        const len2 = dx * dx + dy * dy || 1;
        let t = ((px - ax) * dx + (py - ay) * dy) / len2;
        t = Math.max(0, Math.min(1, t));
        return { x: ax + t * dx, y: ay + t * dy };
    }

    function routeToPoint(px, py) {
        hideMoveHint();
        resetJoystick();
        state.joyMoving = false;
        py = Math.max(0, Math.min(398, py));
        px = Math.max(0, Math.min(238, px));
        const start = nearestNode(state.player.x, state.player.y);
        let best = null;
        EDGES.forEach(([a, b]) => {
            const A = NODES[a], B = NODES[b];
            const p = projectOnSeg(px, py, A.x, A.y, B.x, B.y);
            const dist = Math.hypot(p.x - px, p.y - py);
            if (!best || dist < best.dist) best = { a, b, p, dist };
        });
        if (!best) return;
        let bestRoute = null;
        let bestCost = Infinity;
        [best.a, best.b].forEach((endNode) => {
            const path = shortestNodePath(start, endNode);
            const coords = path.map((k) => ({ x: NODES[k].x, y: NODES[k].y }));
            const last = coords.length ? coords[coords.length - 1] : NODES[endNode];
            const cost = coords.reduce((sum, c, i) => sum + Math.hypot(c.x - (i ? coords[i - 1].x : last.x), c.y - (i ? coords[i - 1].y : last.y)), 0) + Math.hypot(best.p.x - last.x, best.p.y - last.y);
            if (cost < bestCost) {
                bestCost = cost;
                bestRoute = coords.concat([{ x: best.p.x, y: best.p.y }]);
            }
        });
        state.player.route = bestRoute || [];
        state.pendingHotspot = null;
    }

    function closestGraphPoint(x, y) {
        let best = { x, y, dist: Infinity };
        EDGES.forEach(([a, b]) => {
            const A = NODES[a], B = NODES[b];
            const p = projectOnSeg(x, y, A.x, A.y, B.x, B.y);
            const dist = Math.hypot(x - p.x, y - p.y);
            if (dist < best.dist) best = { x: p.x, y: p.y, dist };
        });
        return best;
    }

    function resetJoystick() {
        state.joystick = { active: false, x: 0, y: 0 };
        const knob = $('#vbJoyKnob');
        if (knob) knob.style.transform = 'translate(-50%, -50%)';
    }

    function hideMoveHint() {
        clearTimeout(state.hintTimer);
        const hint = $('#vbMoveHint');
        if (hint) hint.style.display = 'none';
    }

    function showMoveHint() {
        if (state.hintShown || state.screen !== 'play' || state.dialogue || state.panel || state.centerModal) return;
        state.hintShown = true;
        const hint = $('#vbMoveHint');
        if (!hint) return;
        hint.style.display = 'block';
        clearTimeout(state.hintTimer);
        state.hintTimer = setTimeout(hideMoveHint, 8000);
    }

    function updateJoystickVisibility() {
        const joy = $('#vbJoystick');
        if (!joy) return;
        const hide = state.screen !== 'play' || !!state.dialogue || !!state.panel || !!state.centerModal;
        joy.style.display = hide ? 'none' : 'block';
        if (hide) {
            resetJoystick();
            state.joyMoving = false;
        }
    }

    function initJoystick() {
        const base = $('#vbJoyBase');
        const knob = $('#vbJoyKnob');
        if (!base || !knob) return;
        let pid = null;
        const maxR = 34;
        const apply = (cx, cy) => {
            const r = base.getBoundingClientRect();
            const dx = cx - (r.left + r.width / 2);
            const dy = cy - (r.top + r.height / 2);
            const d = Math.hypot(dx, dy);
            const f = d > maxR ? maxR / d : 1;
            const kx = dx * f, ky = dy * f;
            knob.style.transform = `translate(calc(-50% + ${kx}px), calc(-50% + ${ky}px))`;
            state.joystick.x = kx / maxR;
            state.joystick.y = ky / maxR;
            state.joystick.active = Math.hypot(kx / maxR, ky / maxR) > 0.18;
            if (state.joystick.active) {
                state.player.route = [];
                state.pendingHotspot = null;
                hideMoveHint();
            }
        };
        const end = (e) => {
            if (pid === null || (e && e.pointerId !== pid)) return;
            pid = null;
            resetJoystick();
        };
        base.addEventListener('pointerdown', (e) => {
            e.preventDefault();
            e.stopPropagation();
            pid = e.pointerId;
            try { base.setPointerCapture(pid); } catch (err) {}
            state.player.route = [];
            state.pendingHotspot = null;
            hideMoveHint();
            apply(e.clientX, e.clientY);
        });
        base.addEventListener('pointermove', (e) => {
            if (pid === null || e.pointerId !== pid) return;
            e.preventDefault();
            apply(e.clientX, e.clientY);
        });
        base.addEventListener('pointerup', end);
        base.addEventListener('pointercancel', end);
        base.addEventListener('lostpointercapture', end);
    }

    const KEY_VECTORS = {
        ArrowLeft: [-1, 0], KeyA: [-1, 0], ArrowRight: [1, 0], KeyD: [1, 0],
        ArrowUp: [0, -1], KeyW: [0, -1], ArrowDown: [0, 1], KeyS: [0, 1],
    };
    function initKeyboard() {
        window.addEventListener('keydown', (e) => {
            if (state.screen !== 'play' || state.dialogue || state.panel || state.centerModal) return;
            if (!KEY_VECTORS[e.code]) return;
            e.preventDefault();
            state.keys.add(e.code);
            state.player.route = [];
            state.pendingHotspot = null;
            hideMoveHint();
        });
        window.addEventListener('keyup', (e) => {
            state.keys.delete(e.code);
        });
        window.addEventListener('blur', () => {
            state.keys.clear();
            resetJoystick();
        });
    }

    function updateJoystickInput(dt) {
        let x = 0, y = 0;
        if (state.joystick.active) {
            x = state.joystick.x;
            y = state.joystick.y;
        } else if (state.keys.size) {
            state.keys.forEach((code) => {
                const v = KEY_VECTORS[code];
                if (v) { x += v[0]; y += v[1]; }
            });
            const len = Math.hypot(x, y);
            if (len > 1) { x /= len; y /= len; }
        }
        const mag = Math.hypot(x, y);
        if (mag < 0.16) {
            if (state.joyMoving) {
                state.joyMoving = false;
                updatePlayerDom();
            }
            return;
        }
        hideMoveHint();
        const p = state.player;
        p.route = [];
        state.pendingHotspot = null;
        const nx = x / mag, ny = y / mag;
        const step = 52 * Math.min(1, mag) * dt;
        const cand = {
            x: Math.max(8, Math.min(232, p.x + nx * step)),
            y: Math.max(16, Math.min(392, p.y + ny * step)),
        };
        const proj = closestGraphPoint(cand.x, cand.y);
        if (proj.dist <= 9.5) {
            const moved = Math.hypot(proj.x - p.x, proj.y - p.y);
            if (moved > 0.0005) {
                p.x = proj.x;
                p.y = proj.y;
                if (Math.abs(x) > Math.abs(y)) p.facing = x < 0 ? 'left' : 'right';
                else p.facing = y < 0 ? 'up' : 'down';
                p.animTime += dt;
                state.joyMoving = true;
                updatePlayerDom();
                return;
            }
        }
        if (state.joyMoving) {
            state.joyMoving = false;
            updatePlayerDom();
        }
    }

    function updatePlayerDom(force) {
        const p = state.player;
        const outer = $('#vbPlayer');
        const inner = $('#vbPlayerSprite');
        if (!outer || !inner) return;
        const moving = p.route.length > 0 || state.joyMoving;
        const frame = moving ? (Math.floor(p.animTime / 0.15) % 2 + 1) : 0;
        outer.style.transform = `translate3d(${4 * p.x - 32}px, ${4 * p.y - 104}px, 0)`;
        outer.style.zIndex = String(Math.round(p.y));
        const row = SPRITE_DIRS[p.facing] != null ? SPRITE_DIRS[p.facing] : 1;
        inner.style.backgroundPosition = `${-64 * frame}px ${-104 * row}px`;
        inner.style.transform = p.facing === 'left' ? 'scaleX(-1)' : 'none';
    }

    function updateMovement(dt) {
        const p = state.player;
        if (p.route.length) {
            let remaining = 52 * dt;
            while (remaining > 0 && p.route.length) {
                const target = p.route[0];
                const dx = target.x - p.x, dy = target.y - p.y;
                const dist = Math.hypot(dx, dy);
                if (dist > 0.01) {
                    p.facing = Math.abs(dx) > Math.abs(dy) ? (dx < 0 ? 'left' : 'right') : (dy < 0 ? 'up' : 'down');
                }
                if (dist <= remaining) {
                    p.x = target.x; p.y = target.y; p.route.shift(); remaining -= dist;
                } else {
                    p.x += (dx / dist) * remaining; p.y += (dy / dist) * remaining; remaining = 0;
                }
            }
            p.animTime += dt;
            updatePlayerDom();
            if (!p.route.length && state.pendingHotspot) {
                const key = state.pendingHotspot;
                state.pendingHotspot = null;
                triggerStationDialog(key);
            }
        }
    }

    function updateCamera(dt, snap) {
        const world = $('#vbWorld');
        if (!world) return;
        const w = viewport.clientWidth || 390;
        const h = viewport.clientHeight || 844;
        const p = state.player;
        const targetX = Math.max(0, Math.min(960 - w, 4 * p.x - w / 2));
        const targetY = Math.max(-56, Math.min(1600 - h + 170, 4 * p.y - 0.45 * h));
        const factor = snap ? 1 : Math.min(1, 5 * dt);
        state.cam.x += (targetX - state.cam.x) * factor;
        state.cam.y += (targetY - state.cam.y) * factor;
        world.style.transform = `translate3d(${-state.cam.x}px, ${-state.cam.y}px, 0)`;
    }

    let loopRunning = false;
    function startLoop() {
        if (loopRunning) return;
        loopRunning = true;
        state.lastTs = performance.now();
        requestAnimationFrame(loop);
    }
    function loop(ts) {
        if (state.screen !== 'play') { loopRunning = false; return; }
        const dt = Math.min(0.1, (ts - state.lastTs) / 1000);
        state.lastTs = ts;
        if (!state.dialogue && !state.panel && !state.centerModal) {
            updateJoystickInput(dt);
            updateMovement(dt);
        }
        updateCamera(dt);
        requestAnimationFrame(loop);
    }

    viewport.addEventListener('click', (e) => {
        if (state.screen !== 'play') return;
        if (state.dialogue) { advanceDialogue(); return; }
        if (state.panel || state.centerModal) return;
        const rect = viewport.getBoundingClientRect();
        const ux = (e.clientX - rect.left + state.cam.x) / 4;
        const uy = (e.clientY - rect.top + state.cam.y) / 4;
        const hotspot = HOTSPOTS.find((h) => (h.key !== 'galeri' || (DATA.gallery && DATA.gallery.length > 0)) &&
            ux >= h.hit[0] && ux <= h.hit[2] && uy >= h.hit[1] && uy <= h.hit[3]);
        if (hotspot) {
            routeToNode(hotspot.node, hotspot.key);
        } else {
            routeToPoint(ux, uy);
        }
    });

    /* ============================ DIALOGUE ============================ */
    function triggerStationDialog(key) {
        const dialog = STATION_DIALOGS[key];
        if (!dialog) { openPanel(key); return; }
        showDialogue({ who: dialog.who, lines: dialog.lines.slice(), hotspot: key });
    }

    function showDialogue(opts) {
        clearInterval(state.dialogueTimer);
        state.dialogue = { who: opts.who, lines: opts.lines, hotspot: opts.hotspot || null, idx: 0, chars: 0, done: false };
        const wrap = $('#vbDialogWrap');
        if (!wrap) return;
        wrap.innerHTML = `
            <div class="game-village_panelBox__gyy3f game-village_fadeIn__3z86_ relative min-h-[132px] p-4 pt-5 text-left" id="vbDialogBox" style="cursor:pointer;pointer-events:auto;">
                <div class="game-village_dialogWho__eKPN0 game-village_fontPixel__fN5Hc">${esc(state.dialogue.who)}</div>
                <p class="whitespace-pre-line break-words pr-2 text-[15px] leading-relaxed" id="vbDialogText"></p>
                <div class="mt-2 text-right text-[11px] text-[color:var(--ink-mute)]" id="vbDialogHint"></div>
                <div class="mt-3 flex gap-2" id="vbDialogActions"></div>
            </div>`;
        $('#vbDialogBox').addEventListener('click', (e) => {
            if (e.target.closest('button')) return;
            advanceDialogue();
        });
        renderDialogue();
    }

    function currentLine() {
        if (!state.dialogue) return '';
        return state.dialogue.lines[state.dialogue.idx] || '';
    }

    function renderDialogue() {
        const d = state.dialogue;
        if (!d) return;
        const textEl = $('#vbDialogText');
        const hintEl = $('#vbDialogHint');
        const actionsEl = $('#vbDialogActions');
        if (!textEl) return;
        const full = currentLine();
        const shown = full.slice(0, d.chars);
        textEl.innerHTML = esc(shown) + '<span class="game-village_caret__bGBvw"></span>';
        const lineDone = d.chars >= full.length;
        const isLast = d.idx >= d.lines.length - 1;
        hintEl.textContent = !lineDone ? 'ketuk untuk melewati' : (!isLast ? 'ketuk untuk lanjut ▸' : (d.hotspot ? '' : 'ketuk untuk menutup'));
        if (lineDone && isLast && d.hotspot) {
            actionsEl.innerHTML = `
                <button type="button" id="vbDialogOpen" class="game-village_btn__LdIjs game-village_fontPixel__fN5Hc flex-1 !py-2 !text-base">Lihat</button>
                <button type="button" id="vbDialogLater" class="game-village_btnGhost__jkcdQ game-village_fontPixel__fN5Hc flex-1 !py-2 !text-base">Nanti</button>`;
            const openBtn = $('#vbDialogOpen');
            const laterBtn = $('#vbDialogLater');
            if (openBtn) openBtn.addEventListener('click', () => { const key = d.hotspot; closeDialogue(); openPanel(key); });
            if (laterBtn) laterBtn.addEventListener('click', closeDialogue);
        } else {
            actionsEl.innerHTML = '';
        }
    }

    function advanceDialogue() {
        const d = state.dialogue;
        if (!d) return;
        const full = currentLine();
        if (d.chars < full.length) {
            d.chars = full.length;
            renderDialogue();
            return;
        }
        if (d.idx < d.lines.length - 1) {
            d.idx++;
            d.chars = 0;
            renderDialogue();
            return;
        }
        if (!d.hotspot) closeDialogue();
    }

    function startDialogueTyping() {
        clearInterval(state.dialogueTimer);
        state.dialogueTimer = setInterval(() => {
            const d = state.dialogue;
            if (!d) { clearInterval(state.dialogueTimer); return; }
            const full = currentLine();
            if (d.chars < full.length) {
                d.chars = Math.min(full.length, d.chars + 1);
                renderDialogue();
            } else {
                clearInterval(state.dialogueTimer);
            }
        }, 28);
    }

    function closeDialogue() {
        clearInterval(state.dialogueTimer);
        state.dialogue = null;
        const wrap = $('#vbDialogWrap');
        if (wrap) wrap.innerHTML = '';
        updateJoystickVisibility();
        if (!state.panel && !state.centerModal) showMoveHint();
    }

    /* Override showDialogue to start typing after initial render. */
    const baseShowDialogue = showDialogue;
    showDialogue = function (opts) {
        baseShowDialogue(opts);
        updateJoystickVisibility();
        startDialogueTyping();
    };

    /* ============================ PANELS ============================ */
    function closeSheet() {
        state.panel = null;
        const wrap = $('#vbSheetWrap');
        if (wrap) wrap.innerHTML = '';
        updateJoystickVisibility();
    }

    function closeCenterModal() {
        state.centerModal = null;
        const wrap = $('#vbCenterWrap');
        if (wrap) wrap.innerHTML = '';
        updateJoystickVisibility();
    }

    function openCenterModal(title, contentHtml, onMount) {
        closeCenterModal();
        state.centerModal = title;
        updateJoystickVisibility();
        hideMoveHint();
        const wrap = $('#vbCenterWrap');
        if (!wrap) return;
        wrap.innerHTML = `
            <div class="absolute inset-0 z-40 grid place-items-center bg-black/45 p-3" id="vbCenterBackdrop" style="pointer-events:auto;">
                <div class="game-village_panelBox__gyy3f game-village_fadeIn__3z86_ flex max-h-[92%] w-full max-w-sm flex-col">
                    <div class="flex items-center justify-between gap-2 border-b-2 border-[color:var(--paper-line)] px-4 pb-2 pt-3">
                        <h2 class="game-village_fontPixel__fN5Hc min-w-0 truncate text-lg">${esc(title)}</h2>
                        <button type="button" data-close-center aria-label="Tutup" class="grid size-8 shrink-0 place-items-center rounded-lg border-2 border-[color:var(--wood-dark)] bg-[color:var(--paper-2)]">${ICONS.close}</button>
                    </div>
                    <div class="overflow-y-auto px-4 py-3">${contentHtml}</div>
                </div>
            </div>`;
        const root = wrap.firstElementChild;
        root.addEventListener('click', (e) => { if (e.target === root) closeCenterModal(); });
        root.querySelector('[data-close-center]').addEventListener('click', closeCenterModal);
        if (onMount) onMount(wrap);
    }

    function openPanel(key) {
        closeCenterModal();
        state.panel = key;
        closeDialogue();
        hideMoveHint();
        updateJoystickVisibility();
        const wrap = $('#vbSheetWrap');
        if (!wrap) return;
        let body = '';
        if (key === 'undangan') body = panelUndangan();
        else if (key === 'profil') body = panelProfil();
        else if (key === 'rsvp') body = panelRsvp();
        else if (key === 'ucapan') body = panelUcapan();
        else if (key === 'gift') body = panelGift();
        else if (key === 'galeri') body = panelGaleri();
        wrap.innerHTML = `
            <div class="absolute inset-0 z-40 flex items-end bg-black/40 p-3 sm:items-center" id="vbSheetBackdrop" style="pointer-events:auto;">
                <div class="game-village_panelBox__gyy3f game-village_fadeIn__3z86_ relative flex max-h-[82%] w-full flex-col">
                    <div class="flex items-center justify-between border-b-2 border-[color:var(--paper-line)] px-4 pb-2 pt-3">
                        <h2 class="game-village_fontPixel__fN5Hc text-lg">${esc(PANEL_TITLES[key] || '')}</h2>
                        <button type="button" data-close-sheet aria-label="Tutup" class="grid size-8 shrink-0 place-items-center rounded-lg border-2 border-[color:var(--wood-dark)] bg-[color:var(--paper-2)]">${ICONS.close}</button>
                    </div>
                    <div class="overflow-y-auto px-4 py-3">${body}</div>
                </div>
            </div>`;
        const backdrop = $('#vbSheetBackdrop', wrap);
        backdrop.addEventListener('click', (e) => { if (e.target === backdrop) closeSheet(); });
        const closeBtn = wrap.querySelector('[data-close-sheet]');
        if (closeBtn) closeBtn.addEventListener('click', closeSheet);
        bindPanelEvents(wrap, key);
    }

    function panelUndangan() {
        const events = DATA.events || [];
        const list = events.length ? events.map((ev) => `
            <div class="mb-3 rounded-xl border-2 border-[color:var(--paper-line)] bg-[color:var(--paper-3)] px-3 py-3 text-center">
                <div class="game-village_fontPixel__fN5Hc text-lg text-[color:var(--wood)]">${esc(ev.name)}</div>
                <div class="mt-1 text-sm font-bold">${esc(ev.date)}</div>
                <div class="text-sm">${esc(ev.start_time)}${ev.end_time ? ' - ' + esc(ev.end_time) : ''}${ev.timezone ? ' ' + esc(ev.timezone) : ''}</div>
                <div class="mt-2 text-xs text-[color:var(--ink-soft)]">${esc(ev.address)}</div>
                ${ev.map_url ? `<a href="${esc(ev.map_url)}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center justify-center gap-1 rounded-lg border-2 border-[color:var(--wood-dark)] bg-[color:var(--paper-2)] px-3 py-1.5 text-xs font-semibold text-[color:var(--ink)]">📍 Buka Peta</a>` : ''}
            </div>`).join('') : '<p class="text-sm text-[color:var(--ink-soft)]">Detail acara belum tersedia.</p>';
        return `
            <div class="mb-3 text-center">
                <div class="game-village_fontPixel__fN5Hc text-xl text-[color:var(--wood)]">${esc(DATA.couple.title)}</div>
                ${DATA.cover_date ? `<div class="mt-1 text-sm font-semibold">${esc(DATA.cover_date)}</div>` : ''}
            </div>
            ${list}
            <p class="mt-2 text-center text-xs text-[color:var(--ink-soft)]">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.</p>`;
    }

    function panelProfil() {
        const persons = [DATA.couple.groom, DATA.couple.bride];
        const files = ['groom_1.png', 'bride_1.png'];
        let html = '<div class="space-y-3">';
        persons.forEach((p, idx) => {
            const ig = String(p.instagram || '').replace(/^@/, '');
            const avatar = p.photo
                ? `<img src="${esc(p.photo)}" alt="${esc(p.name)}" class="size-20 shrink-0 rounded-xl border-2 border-[color:var(--wood-dark)] object-cover">`
                : `<div class="game-village_pixel__Tx9AM size-20 shrink-0 rounded-xl border-2 border-[color:var(--wood-dark)] bg-[color:var(--avatar-bg)]" style="background-image:url(${IMG}/${files[idx]});background-size:240px auto;background-position:-4px -8px;background-repeat:no-repeat;"></div>`;
            html += `${idx > 0 ? '<div class="game-village_fontPixel__fN5Hc py-1 text-center text-2xl text-[color:var(--accent-gold)]">&amp;</div>' : ''}
                <div class="rounded-xl border-2 border-[color:var(--paper-line)] bg-[color:var(--paper-3)] px-3 py-2">
                    <div class="flex items-start gap-3">
                        <div class="flex w-20 shrink-0 flex-col items-center gap-1.5">
                            ${avatar}
                            ${ig ? `<a href="https://instagram.com/${encodeURIComponent(ig)}" target="_blank" rel="noopener noreferrer" class="max-w-full truncate rounded-md border-2 border-[color:var(--wood-dark)] bg-[color:var(--paper-2)] px-1.5 py-0.5 text-[11px] font-semibold">@${esc(ig)}</a>` : ''}
                        </div>
                        <div class="min-w-0 text-left">
                            <div class="game-village_fontPixel__fN5Hc text-xl leading-tight">${esc(p.name)}</div>
                            <div class="text-sm font-semibold">${esc(p.full_name || p.name)}</div>
                            ${p.description ? `<p class="mt-1 whitespace-pre-line text-xs text-[color:var(--ink-soft)]">${esc(p.description)}</p>` : ''}
                        </div>
                    </div>
                </div>`;
        });
        html += '</div>';
        if (DATA.story && DATA.story.length) {
            html += `<div class="pt-3">
                <div class="game-village_fontPixel__fN5Hc pb-2 text-center text-xl text-[color:var(--wood)]">Cerita Kami</div>
                <ol class="relative space-y-3 border-l-4 border-[color:var(--paper-line)] pl-4">
                    ${DATA.story.map((s) => `<li class="relative">
                        <span class="absolute -left-[26px] top-3 size-3 rounded-sm border-2 border-[color:var(--wood-dark)] bg-[#f3c845]"></span>
                        <div class="rounded-xl border-2 border-[color:var(--paper-line)] bg-[color:var(--paper-3)] px-3 py-2 text-left">
                            ${s.date ? `<div class="text-[11px] font-semibold text-[color:var(--accent-gold)]">${esc(s.date)}</div>` : ''}
                            <div class="game-village_fontPixel__fN5Hc text-lg leading-tight">${esc(s.title)}</div>
                            ${s.text ? `<p class="mt-1 whitespace-pre-line break-words text-sm text-[color:var(--ink-soft)]">${esc(s.text)}</p>` : ''}
                        </div>
                    </li>`).join('')}
                </ol>
            </div>`;
        }
        return html;
    }

    function panelRsvp() {
        if (state.rsvp && !state.rsvp.editing) {
            const r = state.rsvp;
            return `
                <div class="rounded-xl border-2 border-[color:var(--paper-line)] bg-[color:var(--paper-3)] px-4 py-3 text-center">
                    <div class="game-village_fontPixel__fN5Hc text-lg text-[color:var(--leaf-dark)]">Terima kasih, ${esc(r.name)}!</div>
                    <p class="mt-1 text-sm">Kehadiran: <b>${esc(r.confirmation)}</b>${r.confirmation === 'Hadir' ? ` · ${esc(String(r.guests))} orang` : ''}</p>
                    ${r.message ? `<p class="mt-2 whitespace-pre-line text-sm">${esc(r.message)}</p>` : ''}
                </div>
                <div class="mt-3 flex flex-col gap-2">
                    <button type="button" data-action="rsvp-edit" class="game-village_btnGhost__jkcdQ game-village_fontPixel__fN5Hc w-full !py-2 !text-base">Ubah RSVP</button>
                    <button type="button" data-action="open-ucapan" class="game-village_btn__LdIjs game-village_fontPixel__fN5Hc w-full !py-2 !text-base">Lihat Semua Ucapan</button>
                </div>`;
        }
        const name = state.rsvp ? state.rsvp.name : (state.guestName || '');
        const phone = state.rsvp ? state.rsvp.phone || '' : '';
        const confirmation = state.rsvp ? state.rsvp.confirmation : 'Hadir';
        const guests = state.rsvp ? state.rsvp.guests || 1 : 1;
        const message = state.rsvp ? state.rsvp.message || '' : '';
        const inputCls = 'mt-1 w-full rounded-lg border-2 border-[color:var(--wood-dark)] bg-[color:var(--paper-3)] px-3 py-2 text-sm outline-none focus:border-[color:var(--leaf-2)]';
        const confBtn = (val) => `<button type="button" data-conf="${val}" class="rounded-lg border-2 px-1 py-2 text-xs leading-tight ${confirmation === val ? 'border-[color:var(--leaf-dark)] bg-[color:var(--btn)] text-white' : 'border-[color:var(--wood-dark)] bg-[color:var(--paper-2)]'}">${val}</button>`;
        return `
            <form id="vbRsvpForm" class="space-y-3 text-left" novalidate>
                <label class="block text-sm font-semibold">Nama
                    <input id="vbRsvpName" class="${inputCls}" maxlength="100" value="${esc(name)}" required>
                </label>
                <label class="block text-sm font-semibold">No. WhatsApp <span class="font-normal text-[color:var(--ink-soft)]">(opsional)</span>
                    <input id="vbRsvpPhone" class="${inputCls}" inputmode="tel" maxlength="20" value="${esc(phone)}">
                </label>
                <div class="text-sm font-semibold">Kehadiran
                    <div class="mt-1 grid grid-cols-3 gap-1.5" id="vbRsvpConf">
                        ${confBtn('Hadir')}${confBtn('Tidak Hadir')}${confBtn('Belum Menentukan')}
                    </div>
                </div>
                <label class="block text-sm font-semibold" id="vbRsvpGuestsWrap" style="${confirmation === 'Hadir' ? '' : 'display:none;'}">Jumlah Tamu
                    <input id="vbRsvpGuests" type="number" min="1" max="10" class="${inputCls}" value="${esc(String(guests))}">
                </label>
                <label class="block text-sm font-semibold">Ucapan &amp; Doa
                    <textarea id="vbRsvpMessage" class="${inputCls}" rows="3" maxlength="500">${esc(message)}</textarea>
                </label>
                <button type="submit" class="game-village_btn__LdIjs game-village_fontPixel__fN5Hc w-full !py-2 !text-base">Kirim RSVP</button>
            </form>`;
    }

    function panelUcapan() {
        const wishes = (DATA.wishes || []).filter((w) => w && String(w.message || '').trim());
        const items = wishes.length ? wishes.map((w) => `
            <div class="mb-2 rounded-xl border-2 border-[color:var(--paper-line)] bg-[color:var(--paper-3)] px-3 py-2 text-left">
                <div class="flex justify-between gap-2 text-sm font-bold">
                    <span>${esc(w.name)}</span>
                    <span class="text-[color:var(--leaf-dark)]">[${esc(w.confirmation || 'Hadir')}]</span>
                </div>
                <p class="mt-1 whitespace-pre-line break-words text-sm">${esc(w.message)}</p>
                <p class="mt-1 text-[11px] text-[color:var(--ink-soft)]">${esc(formatDate(w.created_at))}</p>
            </div>`).join('') : '<p class="text-center text-sm text-[color:var(--ink-soft)]">Belum ada ucapan. Jadilah yang pertama!</p>';
        return `
            <div class="mb-2 text-center text-sm font-semibold">Ucapan Tamu (${wishes.length})</div>
            <div class="max-h-[48vh] overflow-y-auto">${items}</div>
            <button type="button" data-action="rsvp-new" class="game-village_btn__LdIjs game-village_fontPixel__fN5Hc mt-3 w-full !py-2 !text-base">Tulis Ucapan</button>`;
    }

    function panelGift() {
        const donations = DATA.donations || [];
        const cards = donations.length ? donations.map((d) => `
            <div class="mb-2 flex items-center justify-between gap-2 rounded-xl border-2 border-[color:var(--paper-line)] bg-[color:var(--paper-3)] px-3 py-2 text-left">
                <div class="min-w-0">
                    <div class="font-bold">${esc(d.bank)}</div>
                    <div class="text-sm">${esc(d.number)}</div>
                    <div class="text-xs text-[color:var(--ink-soft)]">a.n. ${esc(d.holder || d.name || '')}</div>
                </div>
                <button type="button" data-copy="${esc(String(d.number || '').replace(/\s+/g, ''))}" class="game-village_btnGhost__jkcdQ game-village_fontPixel__fN5Hc shrink-0 !px-3 !py-1.5 !text-sm">Salin</button>
            </div>`).join('') : '<p class="text-center text-sm text-[color:var(--ink-soft)]">Belum ada informasi amplop digital.</p>';
        return `
            <p class="mb-3 text-center text-sm">Doa restu Anda merupakan karunia terindah bagi kami. Namun jika ingin mengirimkan tanda kasih, silakan melalui:</p>
            ${cards}
            ${DATA.qris_url ? `<div class="mt-3 text-center"><img src="${esc(DATA.qris_url)}" alt="QRIS" class="mx-auto w-44 rounded-xl border-2 border-[color:var(--wood-dark)] bg-white p-2"></div>` : ''}`;
    }

    function panelGaleri() {
        const gallery = DATA.gallery || [];
        if (!gallery.length) return '<p class="text-center text-sm text-[color:var(--ink-soft)]">Belum ada foto galeri.</p>';
        return `<div class="grid grid-cols-2 gap-2">${gallery.map((g, i) => `
            <button type="button" data-gallery="${i}" class="overflow-hidden rounded-xl border-2 border-[color:var(--wood-dark)] bg-[color:var(--paper-3)]">
                <img src="${esc(g.image)}" alt="Foto ${i + 1}" class="aspect-square w-full object-cover" loading="lazy">
            </button>`).join('')}</div>`;
    }

    function bindPanelEvents(wrap, key) {
        if (key === 'rsvp') {
            const form = $('#vbRsvpForm', wrap);
            if (form) {
                let conf = state.rsvp ? state.rsvp.confirmation : 'Hadir';
                const confBox = $('#vbRsvpConf', wrap);
                const guestsWrap = $('#vbRsvpGuestsWrap', wrap);
                const refreshConf = () => {
                    confBox.querySelectorAll('[data-conf]').forEach((b) => {
                        const active = b.getAttribute('data-conf') === conf;
                        b.className = `rounded-lg border-2 px-1 py-2 text-xs leading-tight ${active ? 'border-[color:var(--leaf-dark)] bg-[color:var(--btn)] text-white' : 'border-[color:var(--wood-dark)] bg-[color:var(--paper-2)]'}`;
                    });
                    if (guestsWrap) guestsWrap.style.display = conf === 'Hadir' ? '' : 'none';
                };
                confBox.querySelectorAll('[data-conf]').forEach((b) => b.addEventListener('click', () => {
                    conf = b.getAttribute('data-conf');
                    refreshConf();
                }));
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const nameVal = $('#vbRsvpName', wrap).value.trim();
                    if (!nameVal) { toast('Nama wajib diisi.'); return; }
                    const phoneVal = $('#vbRsvpPhone', wrap).value.trim();
                    const guestsVal = conf === 'Hadir' ? Math.max(1, parseInt($('#vbRsvpGuests', wrap).value, 10) || 1) : 1;
                    const msgVal = $('#vbRsvpMessage', wrap).value.trim();
                    submitRsvp({ name: nameVal, phone: phoneVal, confirmation: conf, guests: guestsVal, message: msgVal });
                });
            }
            wrap.querySelectorAll('[data-action]').forEach((btn) => btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                if (action === 'rsvp-edit') { state.rsvp = Object.assign({}, state.rsvp, { editing: true }); openPanel('rsvp'); }
                if (action === 'open-ucapan') openPanel('ucapan');
            }));
        }
        if (key === 'ucapan') {
            wrap.querySelectorAll('[data-action="rsvp-new"]').forEach((btn) => btn.addEventListener('click', () => {
                state.rsvp = { name: state.guestName || '', phone: '', confirmation: 'Hadir', guests: 1, message: '', editing: true };
                openPanel('rsvp');
            }));
        }
        if (key === 'gift') {
            wrap.querySelectorAll('[data-copy]').forEach((btn) => btn.addEventListener('click', async () => {
                const text = btn.getAttribute('data-copy') || '';
                try { await navigator.clipboard.writeText(text); toast('Berhasil disalin: ' + text); } catch (e) { toast('Salin manual: ' + text); }
            }));
        }
        if (key === 'galeri') {
            wrap.querySelectorAll('[data-gallery]').forEach((btn) => btn.addEventListener('click', () => {
                const g = DATA.gallery[parseInt(btn.getAttribute('data-gallery'), 10)];
                if (!g) return;
                openCenterModal('Galeri Foto', `<img src="${esc(g.image)}" alt="Foto" class="mx-auto max-h-[60vh] w-full rounded-xl border-2 border-[color:var(--wood-dark)] object-contain">`);
            }));
        }
    }

    async function submitRsvp(payload) {
        if (!DATA.demo && DATA.rsvp_url) {
            const statusMap = { 'Hadir': 'attending', 'Tidak Hadir': 'not_attending', 'Belum Menentukan': 'maybe' };
            const body = new URLSearchParams({
                _token: DATA.csrf || '',
                name: payload.name,
                rsvp_status: statusMap[payload.confirmation] || 'attending',
                attending_count: String(payload.guests || 1),
                message: payload.message || '',
            });
            if (payload.phone) body.append('phone', payload.phone);
            try {
                const res = await fetch(DATA.rsvp_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': DATA.csrf || '',
                    },
                    body,
                });
                if (!res.ok) { toast('Gagal mengirim RSVP. Coba lagi.'); return; }
            } catch (e) {
                toast('Koneksi gagal. Coba lagi.');
                return;
            }
        }
        state.rsvp = Object.assign({}, payload, { editing: false });
        if (payload.message) {
            DATA.wishes = DATA.wishes || [];
            DATA.wishes.unshift({
                id: 'local-' + Date.now(),
                name: payload.name,
                confirmation: payload.confirmation,
                message: payload.message,
                created_at: new Date().toISOString(),
            });
            renderLanterns();
        }
        toast(DATA.demo ? 'RSVP berhasil dikirim!' : 'RSVP berhasil dikirim!');
        openPanel('rsvp');
    }

    /* =========================== PHOTO BOOTH =========================== */
    function fitFont(ctx, text, startSize, font, maxWidth) {
        let size = startSize;
        do {
            ctx.font = `700 ${size}px ${font}`;
            size -= 2;
        } while (ctx.measureText(text).width > maxWidth && size > 22);
    }

    function loadImg(src) {
        return new Promise((res, rej) => {
            const img = new Image();
            img.onload = () => res(img);
            img.onerror = () => rej(new Error('Gambar gagal dimuat'));
            img.src = src;
        });
    }

    async function drawPhotoCanvas(canvas, pose) {
        const font = "'__Pixelify_Sans_54bc72', monospace";
        const [mapImg, groomImg, brideImg, guestImg] = await Promise.all([
            loadImg(IMG + '/map.png'), loadImg(IMG + '/groom_1.png'), loadImg(IMG + '/bride_1.png'), loadImg(IMG + '/' + state.guestChar.file),
        ]);
        try { await document.fonts.load(`700 48px __Pixelify_Sans_54bc72`); } catch (e) {}
        canvas.width = 1080;
        canvas.height = 1350;
        const ctx = canvas.getContext('2d');
        if (!ctx) throw new Error('Browser tidak mendukung pembuatan foto');
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(mapImg, 60, 0, 120, 150, 0, 0, 1080, 1350);

        const drawPerson = (img, x, col, row, flip, offset) => {
            flip = !!flip;
            offset = offset || 0;
            ctx.save();
            ctx.fillStyle = 'rgba(0,0,0,0.28)';
            ctx.beginPath();
            ctx.ellipse(x, 874, 89.6, 22, 0, 0, 2 * Math.PI);
            ctx.fill();
            ctx.translate(x, 516 - offset);
            if (flip) ctx.scale(-1, 1);
            ctx.drawImage(img, 16 * col, 26 * row, 16, 26, -112, 0, 224, 364);
            ctx.restore();
        };

        if (pose === 'cinta') {
            drawPerson(groomImg, 285, 0, 2);
            drawPerson(brideImg, 795, 0, 2, true);
            drawPerson(guestImg, 540, 0, 0);
        } else if (pose === 'ceria') {
            drawPerson(groomImg, 275, 1, 0, false, 18);
            drawPerson(brideImg, 805, 2, 0, false, 18);
            drawPerson(guestImg, 540, 1, 0, false, 44);
        } else {
            drawPerson(groomImg, 285, 0, 0);
            drawPerson(brideImg, 795, 0, 0);
            drawPerson(guestImg, 540, 0, 0);
        }

        if (pose !== 'senyum') {
            const emojis = pose === 'cinta'
                ? [['💖', 540, 430, 96], ['💕', 360, 480, 60], ['💕', 720, 470, 60]]
                : [['🎉', 150, 470, 90], ['🥳', 540, 400, 76], ['🎊', 930, 470, 90]];
            ctx.textAlign = 'center';
            for (const [txt, x, y, size] of emojis) {
                ctx.font = `${size}px sans-serif`;
                ctx.fillText(txt, x, y);
            }
        }
        ctx.strokeStyle = '#fff6dc';
        ctx.lineWidth = 28;
        ctx.strokeRect(14, 14, 1052, 1322);
        ctx.fillStyle = 'rgba(255,248,228,0.96)';
        ctx.fillRect(60, 970, 960, 300);
        ctx.strokeStyle = '#4a2c16';
        ctx.lineWidth = 8;
        ctx.strokeRect(60, 970, 960, 300);
        ctx.textAlign = 'center';
        ctx.fillStyle = '#3b2314';
        fitFont(ctx, DATA.couple.title, 76, font, 880);
        ctx.fillText(DATA.couple.title, 540, 1066);
        if (DATA.cover_date) {
            ctx.font = '700 36px system-ui, sans-serif';
            ctx.fillText(DATA.cover_date, 540, 1122);
        }
        const guestText = 'Bersama ' + (state.guestName || 'Tamu Undangan');
        fitFont(ctx, guestText, 40, font, 880);
        ctx.fillText(guestText, 540, 1186);
        ctx.fillStyle = '#9a6a24';
        ctx.font = `700 34px ${font}`;
        ctx.fillText('Weddintation', 540, 1244);
    }

    function openPhotoBooth() {
        const poses = [{ id: 'senyum', label: 'Senyum' }, { id: 'cinta', label: 'Penuh Cinta' }, { id: 'ceria', label: 'Ceria' }];
        let pose = 'senyum';
        const html = `
            <div id="vbPhotoArea"><p class="py-10 text-center text-sm">Menyiapkan foto.</p></div>
            <div class="mt-3 flex gap-1.5" id="vbPoses">${poses.map((p) => `<button type="button" data-pose="${p.id}" aria-pressed="${p.id === pose}" class="flex-1 rounded-lg border-2 border-[color:var(--wood-dark)] px-1 py-1.5 text-xs font-semibold ${p.id === pose ? 'bg-[color:var(--wood-dark)] text-[color:var(--cream)]' : 'bg-[color:var(--paper-3)]'}">${p.label}</button>`).join('')}</div>
            <div class="mt-2 flex gap-2">
                <button type="button" id="vbSavePhoto" class="game-village_btn__LdIjs game-village_fontPixel__fN5Hc flex-1 !py-2 !text-base">Simpan</button>
                <button type="button" id="vbSharePhoto" class="game-village_btnGhost__jkcdQ game-village_fontPixel__fN5Hc flex-1 !py-2 !text-base">Bagikan</button>
            </div>
            <p class="mt-2 text-center text-[11px] text-[color:var(--ink-soft)]">Bila tombol Simpan tidak bekerja, tekan lama foto di atas.</p>`;
        openCenterModal('📸 Foto Bersama', html, (wrap) => {
            let dataUrl = '';
            let blob = null;
            const canvas = document.createElement('canvas');
            const area = $('#vbPhotoArea', wrap);
            const render = async () => {
                area.innerHTML = '<p class="py-10 text-center text-sm">Menyiapkan foto.</p>';
                dataUrl = '';
                blob = null;
                try {
                    await drawPhotoCanvas(canvas, pose);
                    dataUrl = canvas.toDataURL('image/jpeg', 0.92);
                    canvas.toBlob((b) => { blob = b; }, 'image/jpeg', 0.92);
                    area.innerHTML = `<img src="${dataUrl}" alt="Foto bersama ${esc(DATA.couple.title)}" class="mx-auto max-h-[52vh] w-auto max-w-full rounded-lg">`;
                } catch (e) {
                    area.innerHTML = '<p class="text-center text-sm">Foto gagal dibuat. Coba lagi.</p>';
                }
            };
            render();
            wrap.querySelectorAll('[data-pose]').forEach((btn) => btn.addEventListener('click', () => {
                pose = btn.getAttribute('data-pose');
                wrap.querySelectorAll('[data-pose]').forEach((b) => {
                    const active = b.getAttribute('data-pose') === pose;
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                    b.className = `flex-1 rounded-lg border-2 border-[color:var(--wood-dark)] px-1 py-1.5 text-xs font-semibold ${active ? 'bg-[color:var(--wood-dark)] text-[color:var(--cream)]' : 'bg-[color:var(--paper-3)]'}`;
                });
                render();
            }));
            const saveBtn = $('#vbSavePhoto', wrap);
            const shareBtn = $('#vbSharePhoto', wrap);
            const fileName = 'foto-bersama-weddintation.jpg';
            if (saveBtn) saveBtn.addEventListener('click', () => {
                if (!dataUrl) return;
                const a = document.createElement('a');
                a.href = dataUrl; a.download = fileName;
                document.body.appendChild(a); a.click(); a.remove();
            });
            if (shareBtn) shareBtn.addEventListener('click', async () => {
                if (!blob) return;
                const file = new File([blob], fileName, { type: 'image/jpeg' });
                try {
                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        await navigator.share({ files: [file], text: `Foto bersama ${DATA.couple.title}` });
                        return;
                    }
                } catch (e) {
                    if (e && e.name === 'AbortError') return;
                }
                if (saveBtn) saveBtn.click();
                toast('Foto disimpan. Silakan bagikan dari galeri Anda.');
            });
        });
    }

    // Start typing when dialogue appears.
    const _renderDialogue = renderDialogue;
    renderDialogue = function () {
        _renderDialogue();
        if (state.dialogue && !state.dialogueTimer) startDialogueTyping();
    };

    // Kick off.
    initMusic();
    renderCover();
})();
