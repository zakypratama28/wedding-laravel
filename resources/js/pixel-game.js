import Phaser from 'phaser';

const DATA = window.__PIXEL_GAME__ || {};
const $ = (id) => document.getElementById(id);
const esc = (value = '') => String(value).replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
}[char]));
const escAttr = esc;

const state = {
    character: null,
    token: DATA.token || new URLSearchParams(window.location.search).get('token') || '',
    guestName: DATA.guest_name || 'Tamu Undangan',
    modalOpen: false,
    classicOpen: false,
    game: null,
    worldStarted: false,
    promptKey: null,
    tokenState: null,
    demoSpun: false,
    demoPrize: null,
    demoClaim: null,
    demoPrizes: (DATA.prizes || []).map((prize) => ({ ...prize })),
    audio: null,
    musicOn: false,
    wheelSpinning: false,
    lightboxZoom: 1,
};

const inputState = {
    x: 0,
    jumpQueued: false,
    paused: true,
};

const WORLD = {
    width: 3860,
    height: 800,
    groundY: 690,
    checkpoints: [
        { key: 'mading', x: 640, label: 'Lihat Undangan', name: 'Papan Undangan', texture: 'mading', scale: 1.15 },
        { key: 'gallery', x: 1300, label: 'Lihat Galeri', name: 'Galeri Foto', texture: 'frame', scale: 1.1 },
        { key: 'gift', x: 1960, label: 'Buka Kotak Hadiah', name: 'Kotak Hadiah', texture: 'gift', scale: 1.1 },
        { key: 'wheel', x: 2620, label: 'Putar Roda Hadiah', name: 'Roda Hadiah', texture: 'wheel', scale: 0.95 },
        { key: 'pelaminan', x: 3360, label: 'Sambut Pengantin', name: 'Pelaminan', texture: 'pelaminan', scale: 1.15, radius: 200 },
    ],
};

function showToast(message) {
    const toast = $('toast');
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('is-visible');
    window.clearTimeout(showToast.timer);
    showToast.timer = window.setTimeout(() => toast.classList.remove('is-visible'), 2200);
}

function setProgress(percent, text) {
    const value = Math.max(0, Math.min(100, Math.round(percent)));
    const bar = $('loadingBar');
    const pct = $('loadingPct');
    const label = $('loadingText');
    if (bar) bar.style.width = value + '%';
    if (pct) pct.textContent = value + '%';
    if (label && text) label.textContent = text;
    const progressEl = bar?.parentElement;
    if (progressEl) progressEl.setAttribute('aria-valuenow', String(value));
}

function resetJoystickVisual() {
    const knob = $('joystickKnob');
    if (knob) knob.style.transform = 'translate(0, 0)';
}

function initJoystick() {
    const pad = $('joystick');
    const knob = $('joystickKnob');
    if (!pad || !knob) return;

    let activeId = null;

    const move = (event) => {
        if (activeId === null || event.pointerId !== activeId) return;
        const rect = pad.getBoundingClientRect();
        const max = rect.width / 2 - 16;
        let dx = event.clientX - (rect.left + rect.width / 2);
        let dy = event.clientY - (rect.top + rect.height / 2);
        const len = Math.hypot(dx, dy);
        if (len > max) {
            dx = (dx / len) * max;
            dy = (dy / len) * max;
        }
        inputState.x = Math.max(-1, Math.min(1, dx / max));
        knob.style.transform = `translate(${dx}px, ${dy}px)`;
    };

    const end = (event) => {
        if (activeId !== event.pointerId) return;
        activeId = null;
        inputState.x = 0;
        knob.style.transform = 'translate(0, 0)';
    };

    pad.addEventListener('pointerdown', (event) => {
        event.preventDefault();
        if (inputState.paused) return;
        activeId = event.pointerId;
        try { pad.setPointerCapture(event.pointerId); } catch (error) {}
        move(event);
    });
    pad.addEventListener('pointermove', move);
    pad.addEventListener('pointerup', end);
    pad.addEventListener('pointercancel', end);
    pad.addEventListener('lostpointercapture', end);
}

function initJumpButton() {
    const button = $('jumpBtn');
    if (!button) return;
    const press = (event) => {
        event.preventDefault();
        if (inputState.paused) return;
        inputState.jumpQueued = true;
        button.classList.add('is-down');
    };
    const release = () => button.classList.remove('is-down');
    button.addEventListener('pointerdown', press);
    button.addEventListener('pointerup', release);
    button.addEventListener('pointercancel', release);
    button.addEventListener('pointerleave', release);
}

function setPrompt(checkpoint) {
    const button = $('interactBtn');
    const label = $('interactLabel');
    if (!button || !label) return;
    state.promptKey = checkpoint ? checkpoint.key : null;
    if (checkpoint) {
        label.textContent = checkpoint.label;
        button.classList.add('is-visible');
    } else {
        button.classList.remove('is-visible');
    }
}

function buildGreeting() {
    const template = DATA.greeting_template || 'Selamat datang, [Nama Tamu]!';
    return template.replace('[Nama Tamu]', state.guestName || 'Tamu Undangan');
}

/* ---------- Modal content ---------- */

function madingHtml() {
    const couple = DATA.couple || {};
    const events = DATA.events || {};
    const groomParents = couple.groom_parents || {};
    const brideParents = couple.bride_parents || {};
    const akad = events.akad || {};
    const resepsi = events.resepsi || {};
    const mapsUrl = events.maps_url ? escAttr(events.maps_url) : '';

    return `
        <div class="px-couple-big">
            <div class="names">${esc(couple.groom)}</div>
            <div class="and">&amp;</div>
            <div class="names">${esc(couple.bride)}</div>
            <small style="display:block;margin-top:8px">Putra dari ${esc(groomParents.father)} &amp; ${esc(groomParents.mother)}<br>Putri dari ${esc(brideParents.father)} &amp; ${esc(brideParents.mother)}</small>
        </div>
        <div class="px-invite-panel">
            <h3>Akad Nikah</h3>
            <p>${esc(akad.date)} · ${esc(akad.time)}</p>
            <h3>Resepsi</h3>
            <p>${esc(resepsi.date)} · ${esc(resepsi.time)}</p>
            <h3>Lokasi</h3>
            <p><strong>${esc(events.venue_name)}</strong><br>${esc(events.venue_address)}</p>
        </div>
        <div class="px-modal-actions">
            ${mapsUrl ? `<a class="px-btn" href="${mapsUrl}" target="_blank" rel="noopener">Buka di Google Maps</a>` : ''}
            <button type="button" class="px-btn px-btn--ghost" data-open-classic="1">Undangan Lengkap</button>
        </div>
    `;
}

function galleryHtml() {
    const gallery = DATA.gallery || [];
    if (!gallery.length) {
        return '<p>Belum ada foto galeri. Tambahkan foto melalui dashboard undangan.</p>';
    }
    return `
        <p style="color:var(--px-muted);font-size:.78rem;margin-bottom:10px">Geser galeri lalu ketuk foto untuk memperbesar. Gunakan tombol + / − untuk zoom.</p>
        <div class="px-gallery">
            ${gallery.map((photo, index) => `
                <button type="button" data-photo="${escAttr(photo)}" aria-label="Perbesar foto ${index + 1}">
                    <img src="${escAttr(photo)}" alt="Foto ${esc(coupleTitle())} ${index + 1}" loading="lazy">
                </button>
            `).join('')}
        </div>
    `;
}

function coupleTitle() {
    return (DATA.couple && DATA.couple.title) || 'Pasangan';
}

function giftHtml() {
    const banks = DATA.banks || [];
    const bankHtml = banks.length ? banks.map((bank) => `
        <div class="px-bank">
            <div>
                <strong>${esc(bank.bank)}</strong>
                <span>${esc(bank.number)} · a.n. ${esc(bank.holder)}</span>
            </div>
            <button type="button" class="px-copy-btn" data-copy="${escAttr(bank.number)}">Salin</button>
        </div>
    `).join('') : '<p>Informasi rekening belum diisi.</p>';

    return `
        <p style="color:var(--px-muted);font-size:.8rem">Kotak hadiah ini hanya menampilkan informasi rekening/QRIS. Game tidak memproses pembayaran apa pun dan bisa dilewati.</p>
        ${bankHtml}
        ${DATA.qris_url ? `<div class="px-qris"><img src="${escAttr(DATA.qris_url)}" alt="QRIS"><small>Scan QRIS untuk mengirim hadiah</small></div>` : ''}
        <div class="px-modal-actions">
            <button type="button" class="px-btn px-btn--ghost" data-close-modal="1">Lewati / Tutup</button>
        </div>
    `;
}

function pelaminanHtml() {
    const couple = DATA.couple || {};
    return `
        <div class="px-welcome">
            <div class="px-welcome-sprites">
                <img class="px-sprite" src="${escAttr((DATA.assets || {}).dimas || '')}" alt="Dimas">
                <img class="px-sprite" src="${escAttr((DATA.assets || {}).elsa || '')}" alt="Elsa">
            </div>
            <div class="px-welcome-speech">${esc(buildGreeting())}</div>
            <p style="margin-top:10px;color:var(--px-muted);font-size:.78rem">Terima kasih sudah bermain dan menjadi bagian dari hari bahagia ${esc(couple.groom)} &amp; ${esc(couple.bride)}.</p>
            <div class="px-modal-actions">
                <button type="button" class="px-btn" data-open-classic="1">Lihat Undangan Langsung</button>
                <button type="button" class="px-btn px-btn--ghost" data-close-modal="1">Tutup</button>
            </div>
        </div>
    `;
}

function wheelMarkup(prizes, options = {}) {
    const source = prizes.length ? prizes : (DATA.prizes || []);
    const available = prizes.filter((prize) => Number(prize.stock) > 0);
    const sectors = options.locked || !available.length ? (source.length ? source : [{ name: 'Hadiah' }]) : available;
    const angle = 360 / Math.max(1, sectors.length);
    const colors = ['#5e1020', '#171721'];
    const gradient = sectors.map((_, index) => `${colors[index % 2]} ${index * angle}deg ${(index + 1) * angle}deg`).join(', ');
    const legend = (options.locked ? source : available).map((prize) => `
        <div style="display:flex;justify-content:space-between;gap:8px;padding:5px 8px;border-bottom:1px dashed rgba(212,175,55,.18);font-size:.76rem">
            <span>${esc(prize.name)}</span>
            <span style="color:${Number(prize.stock) > 0 || options.locked ? 'var(--px-gold-soft)' : '#a85a5a'}">${options.locked ? '' : 'stok ' + Number(prize.stock)}</span>
        </div>
    `).join('');

    const resultHtml = options.prize ? `
        <div class="px-wheel-result">
            <strong>${options.already ? 'Hadiah Anda' : 'Selamat! Anda Mendapatkan'}</strong>
            <div style="color:var(--px-cream);font-weight:700;margin:4px 0">${esc(options.prize.name)}</div>
            <div>Kode klaim: <span class="px-claim-code">${esc(options.claim || '-')}</span></div>
            <div style="color:var(--px-muted);font-size:.72rem;margin-top:6px">${options.claimed ? 'Hadiah sudah ditandai diambil oleh admin.' : 'Tunjukkan kode ini ke admin untuk mengambil hadiah.'}</div>
        </div>
    ` : '';
    const messageHtml = options.message ? `<p style="color:var(--px-gold-soft);text-align:center;font-size:.8rem">${esc(options.message)}</p>` : '';

    return `
        <div class="px-wheel-wrap">
            ${options.lockedNote ? `<p style="color:var(--px-muted);text-align:center;font-size:.8rem">${esc(options.lockedNote)}</p>` : ''}
            <div class="px-wheel-stage">
                <div class="px-wheel-pointer"></div>
                <div class="px-wheel" id="pxWheel" style="background: conic-gradient(${gradient});">
                    <div class="px-wheel-hub">HADIAH</div>
                </div>
            </div>
            <div style="margin:10px 0">${legend}</div>
            ${messageHtml}
            ${resultHtml}
            <div class="px-modal-actions">
                <button type="button" class="px-btn" id="spinBtn" ${(options.canSpin && !options.already) ? '' : 'disabled style="opacity:.45;filter:grayscale(.4)"'}>Putar Roda</button>
                <button type="button" class="px-btn px-btn--ghost" data-close-modal="1">Tutup</button>
            </div>
            <p class="px-wheel-note" style="margin-top:10px">Roda hadiah gratis untuk tamu dengan link resmi. Satu token hanya bisa memutar satu kali dan hasil ditentukan oleh server.</p>
        </div>
    `;
}

function openModal(key) {
    const modal = $('gameModal');
    const title = $('modalTitle');
    const body = $('modalBody');
    if (!modal || !title || !body) return;

    let modalTitle = 'Undangan';
    let html = '';

    if (key === 'mading') {
        modalTitle = 'Papan Undangan';
        html = madingHtml();
    } else if (key === 'gallery') {
        modalTitle = 'Galeri Foto';
        html = galleryHtml();
    } else if (key === 'gift') {
        modalTitle = 'Kotak Hadiah';
        html = giftHtml();
    } else if (key === 'wheel') {
        modalTitle = 'Roda Hadiah';
        html = '<div id="wheelArea"><p style="text-align:center;color:var(--px-muted)">Menyiapkan roda hadiah...</p></div>';
    } else if (key === 'pelaminan') {
        modalTitle = 'Pelaminan';
        html = pelaminanHtml();
    }

    title.textContent = modalTitle;
    body.innerHTML = html;
    modal.classList.remove('px-hidden');
    state.modalOpen = true;
    state.classicOpen = false;
    inputState.paused = true;
    inputState.x = 0;
    inputState.jumpQueued = false;
    resetJoystickVisual();
    setPrompt(null);
    if (key === 'wheel') initWheelModal();
}

function closeModal() {
    const modal = $('gameModal');
    if (!modal || !state.modalOpen) return;
    modal.classList.add('px-hidden');
    state.modalOpen = false;
    inputState.paused = state.classicOpen;
    if (!state.classicOpen) inputState.paused = false;
}

/* ---------- Reward wheel ---------- */

async function fetchTokenState() {
    if (!state.token || DATA.demo || !DATA.state_url) return null;
    try {
        const response = await fetch(DATA.state_url + '?token=' + encodeURIComponent(state.token), {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
        });
        if (!response.ok) return null;
        const json = await response.json();
        state.tokenState = json;
        if (json.guest_name) state.guestName = json.guest_name;
        if (!state.modalOpen && state.promptKey === 'pelaminan') {
            // greeting akan memakai nama terbaru saat modal dibuka ulang
        }
        return json;
    } catch (error) {
        return null;
    }
}

function initWheelModal() {
    const area = $('wheelArea');
    if (!area) return;

    if (DATA.demo) {
        if (state.demoSpun) {
            area.innerHTML = wheelMarkup(state.demoPrizes, {
                locked: true,
                already: true,
                prize: state.demoPrize,
                claim: state.demoClaim,
                claimed: false,
                canSpin: false,
            }) + '<p class="px-wheel-note" style="text-align:center;margin-top:8px">Mode pratinjau: putaran tersimpan di sesi ini.</p>';
        } else {
            area.innerHTML = wheelMarkup(state.demoPrizes, {
                canSpin: state.demoPrizes.some((prize) => Number(prize.stock) > 0),
            });
            bindSpinButton('demo');
        }
        return;
    }

    if (!state.token) {
        area.innerHTML = wheelMarkup(DATA.prizes || [], {
            locked: true,
            canSpin: false,
            lockedNote: 'Roda hadiah membutuhkan link undangan resmi berisi token tamu. Minta link khusus ke admin.',
        });
        return;
    }

    area.innerHTML = '<p style="text-align:center;color:var(--px-muted)">Mengecek token tamu...</p>';

    fetchTokenState().then((tokenState) => {
        if (!state.modalOpen || state.promptKey !== 'wheel') {
            // Token tetap disimpan walau modal sudah ditutup.
        }
        if (!tokenState || !tokenState.token_valid) {
            area.innerHTML = wheelMarkup(DATA.prizes || [], {
                locked: true,
                canSpin: false,
                lockedNote: 'Token tamu tidak valid atau tidak ditemukan. Gunakan link undangan resmi dari admin.',
            });
            return;
        }

        const prizes = tokenState.prizes || [];
        if (tokenState.already_spun) {
            const lockedPrizes = prizes.length ? prizes : (DATA.prizes || []);
            area.innerHTML = wheelMarkup(lockedPrizes, {
                locked: true,
                already: true,
                prize: tokenState.prize,
                claim: tokenState.claim_code,
                claimed: tokenState.claimed,
                canSpin: false,
            });
            return;
        }

        area.innerHTML = wheelMarkup(prizes, {
            canSpin: tokenState.can_spin,
            message: !tokenState.can_spin ? 'Stok hadiah sedang habis. Silakan hubungi admin.' : '',
        });
        bindSpinButton('live');
    });
}

function bindSpinButton(mode) {
    const button = $('spinBtn');
    if (!button) return;
    button.addEventListener('click', () => {
        if (mode === 'demo') spinDemo();
        else spinLive();
    });
}

function wheelAnimation(prizeId, prizes, onDone) {
    const wheel = $('pxWheel');
    if (!wheel) { onDone(); return; }
    const available = prizes.filter((prize) => Number(prize.stock) > 0);
    if (!available.length) { onDone(); return; }
    const index = Math.max(0, available.findIndex((prize) => prize.id === prizeId));
    const angle = 360 / available.length;
    const target = 360 * 5 + (360 - (index * angle + angle / 2));
    wheel.style.transform = `rotate(${target}deg)`;
    window.setTimeout(onDone, 4400);
}

function renderWheelSpun(area, prizes, prize, claim, options = {}) {
    const lockedPrizes = (prizes && prizes.length) ? prizes : (DATA.prizes || []);
    area.innerHTML = wheelMarkup(lockedPrizes, {
        locked: true,
        already: options.already,
        prize: prize,
        claim: claim,
        claimed: options.claimed || false,
        canSpin: false,
    });
}

function spinDemo() {
    if (state.wheelSpinning || state.demoSpun) return;
    const area = $('wheelArea');
    const button = $('spinBtn');
    const available = state.demoPrizes.filter((prize) => Number(prize.stock) > 0);
    if (!available.length) { showToast('Stok hadiah sudah habis.'); return; }

    state.wheelSpinning = true;
    if (button) button.disabled = true;

    const winner = available[Math.floor(Math.random() * available.length)];
    const pool = available.map((prize) => ({ ...prize }));
    state.demoSpun = true;
    state.demoPrize = winner;
    state.demoClaim = 'DEMO-' + Math.random().toString(36).slice(2, 8).toUpperCase();

    wheelAnimation(winner.id, pool, () => {
        const selected = state.demoPrizes.find((prize) => prize.id === winner.id);
        if (selected) selected.stock = Math.max(0, Number(selected.stock) - 1);
        state.wheelSpinning = false;
        renderWheelSpun(area, state.demoPrizes, winner, state.demoClaim, { already: false });
        area.insertAdjacentHTML('beforeend', '<p class="px-wheel-note" style="text-align:center;margin-top:8px">Mode pratinjau: hadiah tidak mengurangi stok asli.</p>');
    });
}

async function spinLive() {
    if (state.wheelSpinning) return;
    const area = $('wheelArea');
    const button = $('spinBtn');
    if (!area || !state.token) return;

    const tokenState = state.tokenState;
    const beforePrizes = (tokenState && tokenState.prizes) ? tokenState.prizes.map((prize) => ({ ...prize })) : [];
    state.wheelSpinning = true;
    if (button) { button.disabled = true; button.textContent = 'Memutar...'; }

    try {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await fetch(DATA.spin_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            credentials: 'same-origin',
            body: JSON.stringify({ token: state.token }),
        });
        const json = await response.json().catch(() => ({}));
        if (!response.ok) {
            throw new Error(json.message || 'Gagal memutar roda hadiah.');
        }
        if (json.prizes) {
            if (state.tokenState) state.tokenState.prizes = json.prizes;
            DATA.prizes = json.prizes;
        }

        if (json.status === 'no_stock') {
            state.wheelSpinning = false;
            renderWheelSpun(area, beforePrizes, null, '', {});
            area.innerHTML = wheelMarkup(beforePrizes, {
                locked: true,
                canSpin: false,
                lockedNote: json.message || 'Stok hadiah sedang habis. Silakan hubungi admin.',
            });
            return;
        }

        if (json.status === 'already_spun') {
            state.wheelSpinning = false;
            renderWheelSpun(area, json.prizes || beforePrizes, json.prize, json.claim_code, { already: true, claimed: json.claimed });
            return;
        }

        const prize = json.prize;
        const pool = beforePrizes.length ? beforePrizes : (json.prizes || []);
        wheelAnimation(prize ? prize.id : -1, pool, () => {
            state.wheelSpinning = false;
            renderWheelSpun(area, json.prizes || beforePrizes, prize, json.claim_code, { already: false, claimed: false });
        });
    } catch (error) {
        state.wheelSpinning = false;
        if (button) { button.disabled = false; button.textContent = 'Putar Roda'; }
        showToast(error.message || 'Gagal memutar roda hadiah.');
    }
}

/* ---------- Classic fallback & lightbox ---------- */

function openClassicView() {
    const classic = $('classicInvitation');
    if (!classic) return;
    closeModal();
    hideLightbox();
    classic.classList.remove('px-hidden');
    state.classicOpen = true;
    inputState.paused = true;
    inputState.x = 0;
    resetJoystickVisual();
    setPrompt(null);
}

function closeClassicView() {
    const classic = $('classicInvitation');
    if (!classic) return;
    classic.classList.add('px-hidden');
    state.classicOpen = false;
    if (state.worldStarted) inputState.paused = false;
    else inputState.paused = true;
}

function openLightbox(url) {
    if (!url) return;
    const box = $('lightbox');
    const img = $('lightboxImg');
    if (!box || !img) return;
    img.src = url;
    state.lightboxZoom = 1;
    img.style.transform = 'scale(1)';
    box.classList.remove('px-hidden');
}

function hideLightbox() {
    const box = $('lightbox');
    if (box) box.classList.add('px-hidden');
}

function changeZoom(delta) {
    const img = $('lightboxImg');
    if (!img) return;
    state.lightboxZoom = Math.max(1, Math.min(3, state.lightboxZoom + delta));
    img.style.transform = `scale(${state.lightboxZoom})`;
}

/* ---------- Music ---------- */

function updateMusicButton() {
    const icon = $('musicIcon');
    const button = $('musicBtn');
    if (!icon) return;
    icon.textContent = state.musicOn ? '♫' : '♪';
    if (button) button.title = state.musicOn ? 'Matikan musik' : 'Nyalakan musik';
}

function startMusic() {
    if (!DATA.music_url || state.audio) {
        if (state.audio && state.audio.paused) {
            state.audio.play().then(() => { state.musicOn = true; updateMusicButton(); }).catch(() => {});
        }
        return;
    }
    state.audio = new Audio(DATA.music_url);
    state.audio.loop = true;
    state.audio.preload = 'none';
    state.audio.play().then(() => {
        state.musicOn = true;
        updateMusicButton();
    }).catch(() => {});
}

function toggleMusic() {
    if (!DATA.music_url) return;
    if (!state.audio) {
        startMusic();
        return;
    }
    if (state.audio.paused) {
        state.audio.play().then(() => { state.musicOn = true; updateMusicButton(); }).catch(() => {});
    } else {
        state.audio.pause();
        state.musicOn = false;
        updateMusicButton();
    }
}

/* ---------- Phaser scenes ---------- */

class BootScene extends Phaser.Scene {
    constructor() {
        super('Boot');
    }

    preload() {
        const assets = DATA.assets || {};
        Object.entries(assets).forEach(([key, url]) => {
            if (url) this.load.svg(key, url, { scale: 1 });
        });
        this.load.on('progress', (value) => {
            setProgress(Math.round(value * 100), 'Memuat aset pixel');
        });
        this.load.on('loaderror', (file) => {
            console.warn('Gagal memuat aset', file?.key);
        });
    }

    create() {
        setProgress(100, 'Siap!');
        document.dispatchEvent(new CustomEvent('pixel:ready'));
    }
}

class WorldScene extends Phaser.Scene {
    constructor() {
        super('World');
    }

    init(data) {
        this.character = data.character === 'woman' ? 'woman' : 'man';
    }

    create() {
        state.worldStarted = true;
        state.worldScene = this;
        this.autoWelcomed = false;
        this.activeCheckpoint = null;
        this.checkpoints = [];

        const groundY = WORLD.groundY;
        const width = WORLD.width;

        this.cameras.main.setBackgroundColor('#07070c');
        this.cameras.main.setBounds(0, 0, width, WORLD.height);

        // Fixed night sky + moon
        for (let i = 0; i < 55; i++) {
            const sx = (i * 97) % 480;
            const sy = 20 + (i * 53) % 340;
            const size = i % 5 === 0 ? 3 : 2;
            this.add.rectangle(sx, sy, size, size, 0xf0d27a, i % 3 === 0 ? 0.85 : 0.45).setScrollFactor(0).setDepth(0);
        }
        this.add.circle(390, 108, 52, 0xd4af37, 0.18).setScrollFactor(0).setDepth(0);
        this.add.circle(390, 108, 38, 0xf0d27a, 0.86).setScrollFactor(0).setDepth(0);
        this.add.circle(406, 96, 33, 0x07070c, 1).setScrollFactor(0).setDepth(0);

        // Far skyline (parallax)
        const skyline = this.add.graphics().setScrollFactor(0.25).setDepth(1);
        for (let x = 0; x < 1800; x += 64) {
            const height = 90 + ((x * 13) % 170);
            skyline.fillStyle(0x11111c, 1);
            skyline.fillRect(x, groundY - height, 54, height);
            for (let wy = groundY - height + 16; wy < groundY - 20; wy += 28) {
                for (let wx = x + 10; wx < x + 46; wx += 18) {
                    if ((wx + wy) % 5 === 0) {
                        skyline.fillStyle(0xd4af37, 0.5);
                        skyline.fillRect(wx, wy, 5, 9);
                    }
                }
            }
        }

        // Mid lanterns / pillars
        const propsLayer = this.add.graphics().setDepth(2);
        for (let x = 180; x < width; x += 360) {
            propsLayer.fillStyle(0x1c1c27, 1);
            propsLayer.fillRect(x, groundY - 170, 8, 170);
            propsLayer.fillStyle(0xd4af37, 0.85);
            propsLayer.fillRect(x - 10, groundY - 178, 28, 6);
            propsLayer.fillStyle(0xf0d27a, 0.9);
            propsLayer.fillRect(x - 5, groundY - 164, 18, 22);
            propsLayer.fillStyle(0xd4af37, 0.22);
            propsLayer.fillCircle(x + 4, groundY - 150, 34);
        }

        // Ground
        this.add.rectangle(width / 2, groundY + 80, width, 160, 0x090910).setOrigin(0.5, 0).setDepth(4);
        const road = this.add.graphics().setDepth(5);
        road.lineStyle(3, 0xd4af37, 0.85);
        road.beginPath();
        road.moveTo(0, groundY);
        road.lineTo(width, groundY);
        road.strokePath();
        road.lineStyle(2, 0xd4af37, 0.28);
        for (let x = 20; x < width; x += 90) {
            road.beginPath();
            road.moveTo(x, groundY + 42);
            road.lineTo(x + 42, groundY + 42);
            road.strokePath();
        }
        road.lineStyle(1, 0xd4af37, 0.14);
        for (let x = 0; x < width; x += 120) {
            road.beginPath();
            road.moveTo(x, groundY + 78);
            road.lineTo(x, WORLD.height);
            road.strokePath();
        }

        // Physics ground
        const ground = this.add.rectangle(width / 2, groundY + 80, width, 160, 0x000000, 0).setOrigin(0.5, 0);
        this.physics.add.existing(ground, true);
        this.ground = ground;

        // Crates (light obstacles, jump over)
        this.crates = this.physics.add.staticGroup();
        [920, 1600, 2280, 3000].forEach((x) => {
            const crate = this.add.rectangle(x, groundY - 23, 48, 46, 0x2a1c12).setStrokeStyle(3, 0xd4af37).setDepth(8);
            const cross = this.add.graphics().setDepth(9);
            cross.lineStyle(2, 0xd4af37, 0.7);
            cross.strokeRect(x - 21, groundY - 43, 42, 40);
            cross.lineBetween(x - 19, groundY - 41, x + 19, groundY - 5);
            cross.lineBetween(x + 19, groundY - 41, x - 19, groundY - 5);
            this.crates.add(crate);
        });

        // Checkpoint props
        WORLD.checkpoints.forEach((checkpoint) => {
            const sprite = this.add.image(checkpoint.x, groundY - 4, checkpoint.texture).setOrigin(0.5, 1).setDepth(7);
            sprite.setScale(checkpoint.scale || 1);
            const nameText = this.add.text(checkpoint.x, groundY - (sprite.displayHeight) - 22, checkpoint.name, {
                fontFamily: '"Press Start 2P", monospace',
                fontSize: '10px',
                color: '#f0d27a',
                backgroundColor: '#11111a',
                padding: { x: 7, y: 5 },
                align: 'center',
            }).setOrigin(0.5, 1).setDepth(10);
            nameText.setResolution(2);

            if (checkpoint.key === 'pelaminan') {
                const dimas = this.add.image(checkpoint.x - 112, groundY - 4, 'dimas').setOrigin(0.5, 1).setDepth(8).setScale(1.5);
                const elsa = this.add.image(checkpoint.x + 112, groundY - 4, 'elsa').setOrigin(0.5, 1).setDepth(8).setScale(1.5);
                dimas.setFlipX(false);
                elsa.setFlipX(true);
                this.add.rectangle(checkpoint.x, groundY + 2, 280, 10, 0xd4af37, 0.4).setDepth(9);
            }
            if (checkpoint.key === 'wheel') {
                sprite.setScale(0.95);
                this.tweens.add({ targets: sprite, angle: 360, duration: 24000, repeat: -1 });
            }
            this.checkpoints.push({ ...checkpoint, sprite, nameText });
        });

        // Player
        const texture = this.character === 'woman' ? 'woman' : 'man';
        this.player = this.physics.add.sprite(110, groundY - 60, texture).setDepth(12);
        this.player.setScale(1.5);
        this.player.setCollideWorldBounds(true);
        this.physics.world.setBounds(0, 0, width, WORLD.height);
        this.physics.add.collider(this.player, this.ground);
        this.physics.add.collider(this.player, this.crates);

        this.cameras.main.startFollow(this.player, true, 0.12, 0.12);
        this.cameras.main.setDeadzone(90, 120);

        this.cursors = this.input.keyboard.createCursorKeys();
        this.keys = this.input.keyboard.addKeys({ left: 'A', right: 'D', up: 'W', interact: 'E' });

        const hint = $('gameHint');
        if (hint) {
            hint.classList.add('is-visible');
            window.setTimeout(() => hint.classList.remove('is-visible'), 5000);
        }
    }

    update() {
        if (!this.player) return;

        const paused = inputState.paused || state.modalOpen || state.classicOpen;
        if (paused) {
            this.player.setVelocityX(0);
            if (this.activeCheckpoint) {
                this.activeCheckpoint = null;
                setPrompt(null);
            }
            return;
        }

        let direction = 0;
        if (this.cursors.left.isDown || this.keys.left.isDown) direction -= 1;
        if (this.cursors.right.isDown || this.keys.right.isDown) direction += 1;
        if (Math.abs(inputState.x) > 0.14) direction = inputState.x;
        this.player.setVelocityX(direction * 235);
        if (Math.abs(direction) > 0.1) this.player.setFlipX(direction < 0);

        const jumpPressed = Phaser.Input.Keyboard.JustDown(this.cursors.space)
            || Phaser.Input.Keyboard.JustDown(this.cursors.up)
            || Phaser.Input.Keyboard.JustDown(this.keys.up)
            || inputState.jumpQueued;
        inputState.jumpQueued = false;
        if (jumpPressed && (this.player.body.blocked.down || this.player.body.touching.down)) {
            this.player.setVelocityY(-650);
        }

        let nearest = null;
        for (const checkpoint of this.checkpoints) {
            const radius = checkpoint.radius || 128;
            if (Math.abs(this.player.x - checkpoint.x) <= radius) {
                nearest = checkpoint;
                break;
            }
        }

        if (nearest !== this.activeCheckpoint) {
            this.activeCheckpoint = nearest;
            setPrompt(nearest);
        }

        if (Phaser.Input.Keyboard.JustDown(this.keys.interact) && this.activeCheckpoint) {
            openModal(this.activeCheckpoint.key);
            return;
        }

        if (nearest && nearest.key === 'pelaminan' && !this.autoWelcomed) {
            this.autoWelcomed = true;
            openModal('pelaminan');
        }
    }
}

/* ---------- Global events ---------- */

function initGlobalEvents() {
    // Modal
    $('modalClose')?.addEventListener('click', closeModal);
    $('gameModal')?.addEventListener('click', (event) => {
        if (event.target === $('gameModal')) closeModal();
    });

    // Interact prompt
    $('interactBtn')?.addEventListener('click', () => {
        if (state.promptKey) openModal(state.promptKey);
    });

    // Character select
    document.querySelectorAll('.px-char-pick').forEach((button) => {
        button.addEventListener('click', () => {
            state.character = button.dataset.character === 'woman' ? 'woman' : 'man';
            $('charSelect')?.classList.add('px-hidden');
            const root = $('gameRoot');
            if (root) {
                root.style.visibility = 'visible';
                root.style.zIndex = '20';
            }
            inputState.paused = false;
            if (state.game) {
                state.game.scale.refresh();
                state.game.scene.start('World', { character: state.character });
            }
            startMusic();
            if (state.token && !DATA.demo) fetchTokenState();
        });
    });

    // Classic fallback
    $('skipClassic')?.addEventListener('click', openClassicView);
    $('gameClassicBtn')?.addEventListener('click', openClassicView);
    $('classicClose')?.addEventListener('click', closeClassicView);

    // Music
    $('musicBtn')?.addEventListener('click', toggleMusic);

    // Lightbox
    $('lightboxClose')?.addEventListener('click', hideLightbox);
    $('lightbox')?.addEventListener('click', (event) => {
        if (event.target === $('lightbox')) hideLightbox();
    });
    $('zoomInBtn')?.addEventListener('click', () => changeZoom(0.5));
    $('zoomOutBtn')?.addEventListener('click', () => changeZoom(-0.5));
    $('lightboxImg')?.addEventListener('click', () => {
        changeZoom(state.lightboxZoom >= 2 ? -2 : 1);
    });

    // Global delegation: copy, close modal, open classic, lightbox photos
    document.addEventListener('click', (event) => {
        const copyButton = event.target.closest('[data-copy]');
        if (copyButton) {
            const value = copyButton.getAttribute('data-copy') || '';
            const done = () => {
                const original = copyButton.textContent;
                copyButton.textContent = 'Tersalin';
                window.setTimeout(() => { copyButton.textContent = original; }, 1500);
                showToast('Nomor rekening disalin.');
            };
            const fallback = () => {
                const input = document.createElement('textarea');
                input.value = value;
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.select();
                try { document.execCommand('copy'); } catch (error) {}
                document.body.removeChild(input);
                done();
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done).catch(fallback);
            } else {
                fallback();
            }
            return;
        }

        if (event.target.closest('[data-close-modal]')) {
            closeModal();
            return;
        }

        const openClassicButton = event.target.closest('[data-open-classic]');
        if (openClassicButton) {
            event.preventDefault();
            openClassicView();
            return;
        }

        const photoButton = event.target.closest('[data-photo]');
        if (photoButton) {
            openLightbox(photoButton.getAttribute('data-photo'));
        }
    });
}

/* ---------- Boot ---------- */

function onAssetsReady() {
    if (onAssetsReady.done) return;
    onAssetsReady.done = true;
    setProgress(100, 'Siap!');
    window.setTimeout(() => {
        $('loadingScreen')?.classList.add('px-hidden');
        $('charSelect')?.classList.remove('px-hidden');
        inputState.paused = true;
    }, 700);
}

function boot() {
    initJoystick();
    initJumpButton();
    initGlobalEvents();
    updateMusicButton();

    if (state.token && !DATA.demo) {
        fetchTokenState();
    }

    document.addEventListener('pixel:ready', onAssetsReady, { once: true });

    const root = $('gameRoot');
    if (root) {
        root.style.display = 'block';
        root.style.visibility = 'hidden';
        root.style.zIndex = '-1';
    }

    try {
        state.game = new Phaser.Game({
            type: Phaser.AUTO,
            parent: 'gameCanvas',
            width: 480,
            height: 800,
            backgroundColor: '#07070c',
            pixelArt: true,
            roundPixels: true,
            banner: false,
            audio: { noAudio: true },
            scale: {
                mode: Phaser.Scale.FIT,
                autoCenter: Phaser.Scale.CENTER_BOTH,
                width: 480,
                height: 800,
            },
            physics: {
                default: 'arcade',
                arcade: { gravity: { y: 1500 }, debug: false },
            },
            scene: [BootScene, WorldScene],
        });
    } catch (error) {
        console.error(error);
        onAssetsReady();
    }

    // Fallback bila loader Phaser gagal memicu event.
    window.setTimeout(() => {
        if (!onAssetsReady.done) onAssetsReady();
    }, 6000);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
