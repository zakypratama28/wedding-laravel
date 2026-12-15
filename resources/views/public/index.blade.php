@extends('layouts.app')
@section('title', 'Platform Undangan Pernikahan Digital')
@section('meta_description', 'Buat undangan pernikahan digital yang cantik dan elegan. 100+ template, fitur RSVP, dan distribusi WhatsApp otomatis.')

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge"><i class="fas fa-star"></i> Platform Undangan Digital #1 di Indonesia</div>
                <h1 class="hero-title">Undangan Pernikahan <span>Digital</span> yang Elegan</h1>
                <p class="hero-description">Buat undangan pernikahan digital yang indah dan modern. Dilengkapi fitur RSVP, galeri foto, musik latar, dan pengiriman otomatis via WhatsApp.</p>
                <div class="hero-buttons">
                    <a href="{{ route('templates') }}" class="btn btn-light"><i class="fas fa-heart"></i> Lihat Template Wedding Invitation</a>
                    <a href="{{ route('aqiqah.templates') }}" class="btn btn-outline-light"><i class="fas fa-baby"></i> Lihat Template Aqiqah Invitation</a>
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
                        <div class="floating-card-icon primary"><i class="fas fa-users"></i></div>
                        <div class="floating-card-text"><strong>1,250+</strong><span>Tamu Undangan</span></div>
                    </div>
                    <div class="floating-card card-2">
                        <div class="floating-card-icon success"><i class="fas fa-check-circle"></i></div>
                        <div class="floating-card-text"><strong>890</strong><span>RSVP Hadir</span></div>
                    </div>
                    <div class="floating-card card-3">
                        <div class="floating-card-icon accent"><i class="fas fa-heart"></i></div>
                        <div class="floating-card-text"><strong>4.9/5</strong><span>Rating</span></div>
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
            <div class="stat-item"><div class="stat-number">50K+</div><div class="stat-label">Undangan Dibuat</div></div>
            <div class="stat-item"><div class="stat-number">100+</div><div class="stat-label">Template Design</div></div>
            <div class="stat-item"><div class="stat-number">1M+</div><div class="stat-label">Tamu Undangan</div></div>
            <div class="stat-item"><div class="stat-number">4.9</div><div class="stat-label">Rating Pengguna</div></div>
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
                ['fas fa-palette','100+ Template Cantik','Pilihan template undangan dengan berbagai tema yang dapat disesuaikan.'],
                ['fas fa-edit','Editor Mudah','Edit undangan dengan mudah tanpa keahlian desain.'],
                ['fas fa-check-double','RSVP Online','Kelola konfirmasi kehadiran tamu secara real-time.'],
                ['fab fa-whatsapp','Kirim via WhatsApp','Kirim undangan langsung ke WhatsApp tamu dengan satu klik.'],
                ['fas fa-images','Galeri Foto','Tampilkan foto prewedding dalam galeri interaktif.'],
                ['fas fa-music','Background Musik','Tambahkan lagu romantis sebagai musik latar belakang.'],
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
                <a href="{{ route('aqiqah.templates') }}" class="btn btn-outline-light"><i class="fas fa-eye"></i> Lihat Template Aqiqah</a>
                <a href="{{ route('aqiqah.landing') }}" class="btn btn-light"><i class="fas fa-baby"></i> Undangan Aqiqah</a>
            </div>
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
                <div class="pricing-price">Gratis</div>
                <p class="pricing-description">Untuk mencoba fitur dasar</p>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> 1 Template Gratis</li>
                    <li><i class="fas fa-check"></i> 50 Tamu Undangan</li>
                    <li><i class="fas fa-check"></i> RSVP Online</li>
                    <li class="disabled"><i class="fas fa-times"></i> Custom Domain</li>
                    <li class="disabled"><i class="fas fa-times"></i> Background Musik</li>
                </ul>
                <a href="{{ route('register') }}" class="btn btn-outline w-100">Mulai Gratis</a>
            </div>
            <div class="pricing-card popular">
                <span class="pricing-badge">Most Popular</span>
                <h3 class="pricing-name">Premium</h3>
                <div class="pricing-price">Rp 199K</div>
                <p class="pricing-description">Untuk undangan yang lengkap</p>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Semua Template Premium</li>
                    <li><i class="fas fa-check"></i> Unlimited Tamu</li>
                    <li><i class="fas fa-check"></i> RSVP + WhatsApp Blast</li>
                    <li><i class="fas fa-check"></i> Custom Domain</li>
                    <li><i class="fas fa-check"></i> Background Musik</li>
                </ul>
                <a href="{{ route('register') }}" class="btn btn-primary w-100">Pilih Paket</a>
            </div>
            <div class="pricing-card">
                <h3 class="pricing-name">Enterprise</h3>
                <div class="pricing-price">Rp 499K</div>
                <p class="pricing-description">Untuk wedding organizer</p>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Semua Fitur Premium</li>
                    <li><i class="fas fa-check"></i> 10 Project Undangan</li>
                    <li><i class="fas fa-check"></i> Priority Support</li>
                    <li><i class="fas fa-check"></i> API Access</li>
                </ul>
                <a href="#" class="btn btn-outline w-100">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Siap Membuat Undangan Impian Anda?</h2>
            <p class="cta-description">Bergabung dengan ribuan pasangan yang telah mempercayakan undangan pernikahan kepada kami.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg"><i class="fas fa-rocket"></i> Mulai Sekarang - Gratis!</a>
        </div>
    </div>
</section>
@endsection
