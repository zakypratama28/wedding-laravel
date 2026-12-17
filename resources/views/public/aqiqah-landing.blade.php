@extends('layouts.app')

@section('title', 'Undangan Aqiqah Digital')
@section('meta_description', 'Buat undangan aqiqah digital yang hangat dan elegan. Lengkap dengan nama anak, jadwal tasyakuran, peta lokasi, RSVP, ucapan doa, galeri, dan musik.')

@push('styles')
<style>
    .aq-hero {
        background: radial-gradient(circle at 82% 20%, rgba(212, 175, 55, .22), transparent 38%), linear-gradient(135deg, #063c2c 0%, #0f5c45 55%, #137a5d 100%);
        padding: 8.5rem 1rem 4.5rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .aq-hero::after {
        content: '';
        position: absolute;
        right: -120px;
        bottom: -120px;
        width: 340px;
        height: 340px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .12);
        box-shadow: 0 0 0 40px rgba(255, 255, 255, .04), 0 0 0 90px rgba(255, 255, 255, .03);
    }
    .aq-hero-inner { position: relative; z-index: 1; max-width: 720px; margin: 0 auto; text-align: center; }
    .aq-kicker {
        display: inline-flex; align-items: center; gap: .5rem;
        padding: .45rem 1rem; border-radius: 999px;
        background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .22);
        font-size: .78rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase;
    }
    .aq-kicker i { color: #f0d27a; }
    .aq-hero h1 {
        font-family: var(--font-display, serif);
        font-size: clamp(2rem, 5.6vw, 3.2rem);
        line-height: 1.14;
        margin: 1rem 0 .9rem;
    }
    .aq-hero h1 span { color: #f0d27a; }
    .aq-hero p { font-size: 1.05rem; line-height: 1.65; color: rgba(255, 255, 255, .85); margin: 0 auto 1.6rem; max-width: 600px; }
    .aq-hero-actions { display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }
    .aq-hero-actions .btn { padding: .85rem 1.5rem; }
    .aq-section { padding: 4rem 0; }
    .aq-section-alt { background: #f6f9f7; }
    .aq-head { text-align: center; max-width: 640px; margin: 0 auto 2.2rem; }
    .aq-head .eyebrow { font-size: .74rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; color: #0f766e; }
    .aq-head h2 { font-family: var(--font-display, serif); font-size: clamp(1.6rem, 3.6vw, 2.2rem); color: #0f172a; margin: .4rem 0 .6rem; line-height: 1.22; }
    .aq-head p { color: #64748b; line-height: 1.6; margin: 0; }
    .aq-features { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.1rem; }
    .aq-feature {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 1.4rem;
        box-shadow: 0 10px 22px rgba(15, 23, 42, .04);
    }
    .aq-feature i {
        display: grid; place-items: center; width: 46px; height: 46px; border-radius: 13px;
        background: #e6f4ef; color: #0f766e; font-size: 1.05rem; margin-bottom: .85rem;
    }
    .aq-feature h3 { font-size: 1rem; color: #0f172a; margin: 0 0 .35rem; }
    .aq-feature p { margin: 0; color: #64748b; font-size: .88rem; line-height: 1.55; }
    .aq-templates { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.2rem; }
    .aq-template-card {
        background: #fff; border-radius: 18px; overflow: hidden; border: 1px solid #e2e8f0;
        box-shadow: 0 12px 26px rgba(15, 23, 42, .06); display: flex; flex-direction: column;
        transition: transform .3s ease, box-shadow .3s ease;
    }
    .aq-template-card:hover { transform: translateY(-6px); box-shadow: 0 18px 34px rgba(15, 23, 42, .12); }
    .aq-template-thumb { position: relative; aspect-ratio: 3 / 4; background: #e6f4ef; overflow: hidden; }
    .aq-template-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .aq-free-badge {
        position: absolute; top: .8rem; left: .8rem; z-index: 2;
        background: #10b981; color: #fff; font-size: .68rem; font-weight: 700;
        padding: .3rem .65rem; border-radius: 999px; letter-spacing: .04em; text-transform: uppercase;
    }
    .aq-template-body { padding: 1rem; display: flex; flex-direction: column; gap: .5rem; flex: 1; }
    .aq-template-body h3 { margin: 0; font-size: 1.02rem; color: #0f172a; }
    .aq-template-body p { margin: 0; color: #64748b; font-size: .82rem; line-height: 1.5; flex: 1; }
    .aq-template-actions { display: flex; gap: .5rem; }
    .aq-template-actions .btn { flex: 1; padding: .55rem .7rem; font-size: .8rem; text-align: center; }
    .aq-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.1rem; counter-reset: aqstep; }
    .aq-step { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 1.5rem; position: relative; }
    .aq-step::before {
        counter-increment: aqstep; content: counter(aqstep);
        display: grid; place-items: center; width: 38px; height: 38px; border-radius: 50%;
        background: linear-gradient(135deg, #0f766e, #0d9488); color: #fff; font-weight: 700; margin-bottom: .85rem;
    }
    .aq-step h3 { font-size: 1rem; margin: 0 0 .35rem; color: #0f172a; }
    .aq-step p { margin: 0; color: #64748b; font-size: .88rem; line-height: 1.55; }
    .aq-faq { max-width: 760px; margin: 0 auto; display: grid; gap: .75rem; }
    .aq-faq details { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1rem 1.2rem; }
    .aq-faq summary { cursor: pointer; font-weight: 600; color: #0f172a; font-size: .95rem; }
    .aq-faq p { margin: .65rem 0 0; color: #64748b; font-size: .88rem; line-height: 1.6; }
    .aq-cta {
        background: linear-gradient(135deg, #063c2c 0%, #0f5c45 100%);
        color: #fff; text-align: center; padding: 3.5rem 1rem; border-radius: 24px;
    }
    .aq-cta h2 { font-family: var(--font-display, serif); font-size: clamp(1.7rem, 4vw, 2.4rem); margin: 0 0 .6rem; }
    .aq-cta p { color: rgba(255, 255, 255, .82); max-width: 540px; margin: 0 auto 1.4rem; line-height: 1.6; }
    @media (max-width: 992px) {
        .aq-templates { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .aq-features { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
        .aq-hero { padding: 6.5rem 1rem 3.2rem; }
        .aq-hero p { font-size: .95rem; }
        .aq-hero-actions { flex-direction: column; }
        .aq-hero-actions .btn { width: 100%; }
        .aq-section { padding: 2.8rem 0; }
        .aq-features, .aq-steps { grid-template-columns: 1fr; }
        .aq-templates { gap: .9rem; }
        .aq-cta { padding: 2.5rem 1.1rem; border-radius: 20px; }
    }
    @media (max-width: 480px) {
        .aq-template-body { padding: .85rem; }
        .aq-template-actions { flex-direction: column; }
    }
</style>
@endpush

@section('content')
@php
    $aqiqahCreateUrl = auth()->check() ? route('dashboard.aqiqah.create') : route('register', ['event' => 'aqiqah']);
@endphp

<section class="aq-hero">
    <div class="container">
        <div class="aq-hero-inner">
            <span class="aq-kicker"><i class="fas fa-baby"></i> Undangan Aqiqah Digital</span>
            <h1>Rayakan Tasyakuran Buah Hati dengan <span>Penuh Syukur</span></h1>
            <p>Bagikan kabar bahagia dan undangan aqiqah si kecil dalam satu tautan yang hangat — lengkap dengan nama anak, jadwal, peta lokasi, RSVP, dan doa dari keluarga.</p>
            <div class="aq-hero-actions">
                <a href="{{ $aqiqahCreateUrl }}" class="btn btn-light"><i class="fas fa-baby"></i> Buat Undangan Aqiqah</a>
                <a href="{{ route('aqiqah.templates') }}" class="btn btn-outline-light"><i class="fas fa-eye"></i> Lihat Template Aqiqah</a>
            </div>
        </div>
    </div>
</section>

<section class="aq-section">
    <div class="container">
        <div class="aq-head">
            <span class="eyebrow">Kenapa Aqiqah Digital</span>
            <h2>Semua yang Dibutuhkan untuk Tasyakuran Si Kecil</h2>
            <p>Pelanggan aqiqah tidak perlu memilih template pernikahan. Semua dibuat khusus untuk momen aqiqah.</p>
        </div>
        <div class="aq-features">
            @foreach([
                ['fa-baby', 'Nama Anak & Orang Tua', 'Tampilkan nama buah hati, arti nama, serta doa dan harapan orang tua.'],
                ['fa-calendar-check', 'Jadwal & Lokasi Tasyakuran', 'Tanggal, waktu, peta lokasi, dan rangkaian acara tampil jelas untuk tamu.'],
                ['fa-hands-praying', 'Ucapan & Doa', 'Terima doa terbaik dari keluarga dan kerabat langsung di halaman undangan.'],
                ['fa-check-circle', 'RSVP Online', 'Tamu dapat mengonfirmasi kehadiran tanpa perlu membalas pesan satu per satu.'],
                ['fa-image', 'Galeri & Musik', 'Tambahkan foto si kecil dan musik lembut sebagai latar undangan.'],
                ['fa-gift', 'Amplop Digital', 'Sediakan rekening untuk kado atau sedekah aqiqah bila diinginkan.'],
            ] as [$icon, $title, $desc])
                <div class="aq-feature">
                    <i class="fas {{ $icon }}"></i>
                    <h3>{{ $title }}</h3>
                    <p>{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="aq-section aq-section-alt">
    <div class="container">
        <div class="aq-head">
            <span class="eyebrow">Pilihan Template</span>
            <h2>Template Aqiqah yang Hangat & Elegan</h2>
            <p>Tujuh suasana berbeda untuk menyesuaikan karakter keluarga Anda.</p>
        </div>
        <div class="aq-templates">
            @forelse($themes as $theme)
                @php
                    $useUrl = auth()->check()
                        ? route('dashboard.aqiqah.create', ['theme_id' => $theme->id])
                        : route('register', ['theme_id' => $theme->id, 'event' => 'aqiqah']);
                @endphp
                <article class="aq-template-card">
                    <a href="{{ route('aqiqah.demo', $theme->template_file ?: $theme->slug) }}" target="_blank" rel="noopener" class="aq-template-thumb">
                        <span class="aq-free-badge">{{ $theme->is_premium ? 'Premium' : 'Gratis' }}</span>
                        @if($theme->thumbnail)
                            <img src="{{ asset('assets/img/'.$theme->thumbnail) }}" alt="Template aqiqah {{ $theme->name }}" loading="lazy">
                        @endif
                    </a>
                    <div class="aq-template-body">
                        <h3>{{ $theme->name }}</h3>
                        <p>{{ $theme->description }}</p>
                        <div class="aq-template-actions">
                            <a href="{{ route('aqiqah.demo', $theme->template_file ?: $theme->slug) }}" target="_blank" rel="noopener" class="btn btn-outline"><i class="fas fa-eye"></i> Demo</a>
                            <a href="{{ $useUrl }}" class="btn btn-primary"><i class="fas fa-check"></i> Gunakan</a>
                        </div>
                    </div>
                </article>
            @empty
                <p style="grid-column:1/-1;text-align:center;color:#64748b">Template aqiqah sedang disiapkan.</p>
            @endforelse
        </div>
        <div style="text-align:center;margin-top:2rem">
            <a href="{{ route('aqiqah.templates') }}" class="btn btn-primary"><i class="fas fa-th-large"></i> Lihat Semua Template Aqiqah</a>
        </div>
    </div>
</section>

<section class="aq-section">
    <div class="container">
        <div class="aq-head">
            <span class="eyebrow">Cara Kerja</span>
            <h2>Siap Dibagikan dalam Hitungan Menit</h2>
        </div>
        <div class="aq-steps">
            <div class="aq-step">
                <h3>Pilih Template Aqiqah</h3>
                <p>Lihat demo, pilih suasana yang paling sesuai, lalu klik Gunakan Tema.</p>
            </div>
            <div class="aq-step">
                <h3>Isi Data Si Kecil</h3>
                <p>Lengkapi nama anak, orang tua, jadwal tasyakuran, lokasi, dan foto bila ada.</p>
            </div>
            <div class="aq-step">
                <h3>Publish & Bagikan</h3>
                <p>Bagikan tautan undangan lewat WhatsApp. Tamu bisa melihat info dan mengirim doa.</p>
            </div>
        </div>
    </div>
</section>

<section class="aq-section aq-section-alt">
    <div class="container">
        <div class="aq-head">
            <span class="eyebrow">FAQ Aqiqah</span>
            <h2>Pertanyaan yang Sering Diajukan</h2>
        </div>
        <div class="aq-faq">
            <details open>
                <summary>Apakah bisa membuat undangan aqiqah tanpa foto anak?</summary>
                <p>Bisa. Template aqiqah tetap tampil rapi menggunakan nama anak, ornamen, dan ilustrasi bawaan meskipun tanpa foto.</p>
            </details>
            <details>
                <summary>Apakah bisa untuk anak laki-laki dan perempuan?</summary>
                <p>Ya. Nama, jenjang anak, sapaan putra/putri, dan seluruh teks dapat disesuaikan dengan buah hati Anda.</p>
            </details>
            <details>
                <summary>Bolehkah memakai istilah akikah atau tasmiyah?</summary>
                <p>Boleh. Judul acara dapat diubah menjadi Tasyakuran Aqiqah, Akikah, Tasmiyah, atau nama lain sesuai kebiasaan keluarga.</p>
            </details>
            <details>
                <summary>Apakah tamu bisa mengirim doa dan konfirmasi kehadiran?</summary>
                <p>Bisa. Tamu dapat mengisi konfirmasi kehadiran sekaligus menuliskan ucapan dan doa untuk si kecil melalui halaman undangan.</p>
            </details>
        </div>
    </div>
</section>

<section style="padding:0 0 4rem">
    <div class="container">
        <div class="aq-cta">
            <h2>Bagikan Kabar Bahagia Si Kecil</h2>
            <p>Mulai dari template aqiqah pilihan, lengkapi datanya, lalu bagikan tautan istimewa untuk keluarga dan kerabat.</p>
            <a href="{{ $aqiqahCreateUrl }}" class="btn btn-light"><i class="fas fa-baby"></i> Buat Undangan Aqiqah</a>
        </div>
    </div>
</section>
@endsection
