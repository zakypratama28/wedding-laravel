@extends('layouts.app')
@section('title', 'Platform Undangan Digital Pernikahan & Aqiqah')
@section('meta_description', 'Buat undangan pernikahan dan aqiqah digital yang elegan. 16 template pernikahan dan 7 template aqiqah, lengkap dengan RSVP, ucapan doa, galeri foto, musik latar, dan bagikan via WhatsApp.')

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge"><i class="fas fa-star"></i> Platform Undangan Digital untuk Pernikahan &amp; Aqiqah</div>
                <h1 class="hero-title">Undangan Pernikahan &amp; Aqiqah <span>Digital</span></h1>
                <p class="hero-description">Buat undangan pernikahan atau aqiqah digital yang indah dan modern. Dilengkapi fitur RSVP, galeri foto, musik latar, dan mudah dibagikan via WhatsApp.</p>
                <div class="hero-buttons">
                    <a href="{{ route('templates') }}" class="btn btn-light"><i class="fas fa-heart"></i> Lihat Template Wedding Invitation</a>
                    <a href="{{ route('aqiqah.landing') }}" class="btn btn-outline-light"><i class="fas fa-baby"></i> Lihat Template Aqiqah Invitation</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-mockup">
                    <div class="phone-mockup">
                        <div class="phone-screen">
                            <div class="phone-screen-content">
                                <div class="ornament"></div>
                                <p style="font-size:.75rem;color:#666;margin-bottom:.5rem">THE WEDDING OF</p>
                                <p class="couple-names">Romeo &amp; Juliet</p>
                                <p class="wedding-date">14 Februari 2025</p>
                                <div style="margin-top:2rem"><i class="fas fa-heart" style="color:#0d9488;font-size:1.5rem"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="floating-card card-1">
                        <div class="floating-card-icon primary"><i class="fas fa-layer-group"></i></div>
                        <div class="floating-card-text"><strong>{{ $stats['templates'] }} Template</strong><span>Pernikahan &amp; Aqiqah</span></div>
                    </div>
                    <div class="floating-card card-2">
                        <div class="floating-card-icon success"><i class="fas fa-check-circle"></i></div>
                        <div class="floating-card-text"><strong>2 Modul</strong><span>Undangan Digital</span></div>
                    </div>
                    <div class="floating-card card-3">
                        <div class="floating-card-icon accent"><i class="fas fa-gift"></i></div>
                        <div class="floating-card-text"><strong>Mulai Gratis</strong><span>Tanpa Biaya Awal</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item"><div class="stat-number">{{ number_format($stats['templates']) }}</div><div class="stat-label">Template Aktif</div></div>
            <div class="stat-item"><div class="stat-number">{{ number_format($stats['invitations']) }}</div><div class="stat-label">Undangan Dibuat</div></div>
            <div class="stat-item"><div class="stat-number">{{ number_format($stats['guests']) }}</div><div class="stat-label">Tamu Tercatat</div></div>
            <div class="stat-item"><div class="stat-number">2</div><div class="stat-label">Modul Undangan</div></div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="features-section" id="features">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Fitur Unggulan</span>
            <h2 class="section-title">Semua yang Anda Butuhkan untuk Undangan Sempurna</h2>
        </div>
        <div class="features-grid">
            @foreach([
                ['fas fa-palette', $stats['templates'].' Template Pilihan', '16 tema pernikahan dan 7 tema aqiqah yang bisa disesuaikan.'],
                ['fas fa-edit','Editor Mudah','Kelola data acara, foto, lokasi, tema, dan musik langsung dari dashboard.'],
                ['fas fa-check-double','RSVP Online','Kelola konfirmasi kehadiran tamu secara real-time.'],
                ['fab fa-whatsapp','Bagikan via WhatsApp','Kirim tautan undangan personal ke WhatsApp tamu dengan satu klik.'],
                ['fas fa-images','Galeri Foto','Tampilkan foto momen pernikahan atau buah hati dalam galeri interaktif.'],
                ['fas fa-music','Background Musik','Tambahkan musik pilihan sebagai latar belakang undangan.'],
            ] as [$icon, $title, $desc])
            <div class="feature-card">
                <div class="feature-icon"><i class="{{ $icon }}"></i></div>
                <h3 class="feature-title">{{ $title }}</h3>
                <p class="feature-description">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Templates Preview --}}
<section class="templates-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Template Design</span>
            <h2 class="section-title">Template Undangan Terpopuler</h2>
        </div>
        <div class="templates-showcase">
            @foreach($themes as $theme)
            <a href="{{ route('invitation.demo', $theme->template_file ?: $theme->slug) }}" target="_blank" rel="noopener" class="template-preview-card">
                <div class="template-preview-image">
                    @if($theme->thumbnail)
                        <img src="{{ asset('assets/img/'.$theme->thumbnail) }}" alt="Template undangan {{ $theme->name }}" loading="lazy">
                    @else
                        <i class="fas fa-image"></i>
                    @endif
                </div>
                <div class="template-preview-info">
                    <div class="template-preview-name">{{ $theme->name }}</div>
                    <div class="template-preview-category">{{ $theme->category_label }}</div>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center" style="margin-top:2rem">
            <a href="{{ route('templates') }}" class="btn btn-primary btn-lg"><i class="fas fa-th-large"></i> Lihat Semua Template</a>
        </div>
    </div>
</section>

{{-- Aqiqah Promo --}}
<section style="padding:2.5rem 0;background:#f8fafc">
    <div class="container">
        <div style="background:linear-gradient(135deg,#064e3b 0%,#0f766e 100%);border-radius:24px;padding:2rem;color:#fff;display:flex;align-items:center;justify-content:space-between;gap:1.5rem;flex-wrap:wrap;box-shadow:0 18px 40px rgba(6,78,59,.18)">
            <div style="display:flex;align-items:center;gap:1.25rem;flex:1;min-width:240px">
                <div style="width:64px;height:64px;flex-shrink:0;border-radius:18px;background:rgba(255,255,255,.14);display:flex;align-items:center;justify-content:center;font-size:1.6rem">
                    <i class="fas fa-baby"></i>
                </div>
                <div>
                    <h2 style="font-family:var(--font-display);font-size:clamp(1.35rem,3vw,1.8rem);margin:0 0 .35rem;line-height:1.2;color:#fff">Undangan Aqiqah Digital</h2>
                    <p style="margin:0;color:rgba(255,255,255,.82);font-size:.92rem;line-height:1.55">Rayakan tasyakuran buah hati dengan undangan yang hangat, lengkap dengan jadwal, lokasi, RSVP, dan doa untuk si kecil.</p>
                </div>
            </div>
            <div style="display:flex;gap:.65rem;flex-wrap:wrap">
                <a href="{{ route('aqiqah.landing') }}" class="btn btn-outline-light"><i class="fas fa-eye"></i> Lihat Template Aqiqah</a>
                <a href="{{ route('aqiqah.landing') }}" class="btn btn-light"><i class="fas fa-baby"></i> Undangan Aqiqah</a>
            </div>
        </div>
    </div>
</section>

{{-- Aqiqah Template Design --}}
<section class="templates-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Template Design Aqiqah</span>
            <h2 class="section-title">Template Undangan Aqiqah</h2>
        </div>
        <div class="templates-showcase">
            @forelse($aqiqahThemes as $theme)
            <a href="{{ route('aqiqah.demo', $theme->template_file ?: $theme->slug) }}" target="_blank" rel="noopener" class="template-preview-card">
                <div class="template-preview-image">
                    @if($theme->thumbnail)
                        <img src="{{ asset('assets/img/'.$theme->thumbnail) }}" alt="Template undangan aqiqah {{ $theme->name }}" loading="lazy">
                    @else
                        <i class="fas fa-image"></i>
                    @endif
                </div>
                <div class="template-preview-info">
                    <div class="template-preview-name">{{ $theme->name }}</div>
                    <div class="template-preview-category">{{ $theme->category_label }}</div>
                </div>
            </a>
            @empty
            <p style="color:#64748b">Template aqiqah sedang disiapkan.</p>
            @endforelse
        </div>
        <div class="text-center" style="margin-top:2rem">
            <a href="{{ route('aqiqah.templates') }}" class="btn btn-primary btn-lg"><i class="fas fa-th-large"></i> Lihat Semua Template Aqiqah</a>
        </div>
    </div>
</section>

{{-- Pricing --}}
<section class="pricing-section" id="pricing">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Paket Harga</span>
            <h2 class="section-title">Pilih Paket yang Sesuai</h2>
        </div>
        <div class="pricing-grid">
            <div class="pricing-card">
                <h3 class="pricing-name">Basic</h3>
                <div class="pricing-price">Rp 80K</div>
                <p class="pricing-description">Untuk mulai membuat undangan digital</p>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Template gratis pilihan</li>
                    <li><i class="fas fa-check"></i> RSVP &amp; ucapan doa</li>
                    <li><i class="fas fa-check"></i> Galeri foto &amp; musik</li>
                    <li><i class="fas fa-check"></i> Amplop digital</li>
                    <li><i class="fas fa-check"></i> Bagikan via WhatsApp</li>
                </ul>
                <p style="margin:0 0 1rem;padding:.7rem .9rem;border-radius:10px;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-size:.82rem;line-height:1.5"><i class="fas fa-info-circle"></i> Payment online belum tersedia saat ini, silakan contact Admin Zaky <strong>089513754549</strong>.</p>
                <a href="https://wa.me/6289513754549?text={{ rawurlencode('Halo Admin Zaky, saya ingin memesan Paket Basic (Rp 80.000).') }}" target="_blank" rel="noopener" class="btn btn-outline w-100">Hubungi Admin</a>
            </div>
            <div class="pricing-card popular">
                <span class="pricing-badge">Terlaris</span>
                <h3 class="pricing-name">Premium</h3>
                <div class="pricing-price">Rp 110K</div>
                <p class="pricing-description">Paket lengkap untuk satu undangan</p>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Akses semua template premium</li>
                    <li><i class="fas fa-check"></i> Tamu undangan unlimited</li>
                    <li><i class="fas fa-check"></i> RSVP &amp; ucapan doa</li>
                    <li><i class="fas fa-check"></i> Galeri foto &amp; musik latar</li>
                    <li><i class="fas fa-check"></i> Amplop digital</li>
                </ul>
                <p style="margin:0 0 1rem;padding:.7rem .9rem;border-radius:10px;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-size:.82rem;line-height:1.5"><i class="fas fa-info-circle"></i> Payment online belum tersedia saat ini, silakan contact Admin Zaky <strong>089513754549</strong>.</p>
                <a href="https://wa.me/6289513754549?text={{ rawurlencode('Halo Admin Zaky, saya ingin memesan Paket Premium (Rp 110.000).') }}" target="_blank" rel="noopener" class="btn btn-primary w-100">Hubungi Admin</a>
            </div>
            <div class="pricing-card">
                <h3 class="pricing-name">Enterprise</h3>
                <div class="pricing-price">Rp 135K</div>
                <p class="pricing-description">Untuk wedding organizer &amp; reseller</p>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Semua fitur paket Premium</li>
                    <li><i class="fas fa-check"></i> Kelola beberapa project undangan</li>
                    <li><i class="fas fa-check"></i> Prioritas bantuan admin</li>
                    <li><i class="fas fa-check"></i> Konsultasi kebutuhan project</li>
                </ul>
                <p style="margin:0 0 1rem;padding:.7rem .9rem;border-radius:10px;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-size:.82rem;line-height:1.5"><i class="fas fa-info-circle"></i> Payment online belum tersedia saat ini, silakan contact Admin Zaky <strong>089513754549</strong>.</p>
                <a href="https://wa.me/6289513754549?text={{ rawurlencode('Halo Admin Zaky, saya ingin memesan Paket Enterprise (Rp 135.000).') }}" target="_blank" rel="noopener" class="btn btn-outline w-100">Hubungi Admin</a>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Siap Membuat Undangan Impian Anda?</h2>
            <p class="cta-description">Buat undangan pernikahan atau aqiqah digital Anda, lalu bagikan tautannya kepada keluarga dan kerabat.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg"><i class="fas fa-rocket"></i> Mulai Sekarang - Gratis!</a>
        </div>
    </div>
</section>
@endsection
