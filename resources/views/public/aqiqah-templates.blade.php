@extends('layouts.app')

@section('title', 'Template Undangan Aqiqah Digital')
@section('meta_description', 'Pilih template undangan aqiqah digital yang hangat dan elegan. Tersedia nuansa Islami, bintang, pastel, dan adat Jawa.')

@push('styles')
<style>
    .aq-catalog-hero {
        background: radial-gradient(circle at 80% 20%, rgba(212, 175, 55, .2), transparent 40%), linear-gradient(135deg, #063c2c 0%, #0f5c45 100%);
        padding: 7.5rem 1rem 3.25rem;
        text-align: center;
        color: #fff;
    }
    .aq-catalog-hero .back-link {
        display: inline-flex; align-items: center; gap: .4rem; color: rgba(255, 255, 255, .78);
        font-size: .82rem; text-decoration: none; margin-bottom: 1rem;
    }
    .aq-catalog-hero .back-link:hover { color: #fff; }
    .aq-catalog-hero h1 { font-family: var(--font-display, serif); font-size: clamp(1.9rem, 5vw, 2.8rem); margin: 0 0 .65rem; line-height: 1.16; color: #fff; }
    .aq-catalog-hero p { color: rgba(255, 255, 255, .82); font-size: 1rem; line-height: 1.6; max-width: 620px; margin: 0 auto; }
    .aq-filter { background: #fff; padding: 1rem 0; border-bottom: 1px solid #e2e8f0; position: sticky; top: 72px; z-index: 100; box-shadow: 0 4px 12px rgba(0, 0, 0, .03); }
    .aq-tabs { display: flex; gap: .6rem; overflow-x: auto; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
    .aq-tabs::-webkit-scrollbar { display: none; }
    .aq-tab {
        padding: .55rem 1.25rem; border-radius: 999px; background: #f1f5f9; color: #475569;
        font-size: .85rem; font-weight: 600; text-decoration: none; white-space: nowrap; border: 1px solid #e2e8f0;
    }
    .aq-tab.active, .aq-tab:hover { background: #0f766e; border-color: #0f766e; color: #fff; }
    .aq-grid-section { padding: 2.5rem 0 4rem; background: #f8fafc; min-height: 60vh; }
    .aq-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; }
    .aq-card { background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px rgba(0, 0, 0, .05); display: flex; flex-direction: column; transition: transform .3s ease, box-shadow .3s ease; }
    .aq-card:hover { transform: translateY(-6px); box-shadow: 0 18px 34px rgba(0, 0, 0, .1); }
    .aq-card-thumb { position: relative; height: 380px; background: #e6f4ef; overflow: hidden; }
    .aq-card-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
    .aq-card:hover .aq-card-thumb img { transform: scale(1.05); }
    .aq-card-badge { position: absolute; top: 1rem; left: 1rem; z-index: 2; padding: .35rem .8rem; border-radius: 999px; background: #f59e0b; color: #fff; font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
    .aq-card-badge.free { background: #10b981; }
    .aq-card-overlay {
        position: absolute; inset: 0; display: flex; align-items: flex-end; justify-content: center; padding: 1.25rem;
        background: linear-gradient(to top, rgba(6, 32, 24, .88), transparent 62%); opacity: 0; transition: opacity .3s ease;
    }
    .aq-card:hover .aq-card-overlay { opacity: 1; }
    .aq-card-overlay-inner { display: flex; gap: .6rem; width: 100%; }
    .aq-card-overlay .btn { flex: 1; padding: .6rem; text-align: center; font-size: .84rem; border-radius: 8px; }
    .aq-card-info { padding: 1.35rem; display: flex; flex-direction: column; gap: .5rem; flex: 1; }
    .aq-card-info h3 { margin: 0; font-size: 1.15rem; color: #0f172a; }
    .aq-card-info p { margin: 0; color: #64748b; font-size: .87rem; line-height: 1.55; flex: 1; }
    .aq-card-meta { display: flex; justify-content: space-between; align-items: center; font-size: .8rem; color: #64748b; margin-top: .3rem; }
    @media (max-width: 768px) {
        .aq-catalog-hero { padding: 5.5rem 1rem 2.4rem; }
        .aq-catalog-hero p { font-size: .93rem; }
        .aq-filter { top: 68px; padding: .8rem 0; }
        .aq-tab { padding: .5rem 1.05rem; font-size: .8rem; }
        .aq-grid-section { padding: 1.75rem 0 3rem; }
        .aq-grid { grid-template-columns: 1fr; gap: 1.4rem; }
        .aq-card-thumb { height: 330px; }
        .aq-card-overlay { opacity: 1; padding: 1rem; }
        .aq-card-overlay .btn { font-size: .82rem; }
        .aq-card-info { padding: 1.1rem; }
    }
</style>
@endpush

@section('content')
@php
    $activeCategory = request('category', 'all');
    $filteredThemes = $activeCategory === 'all' ? $themes : $themes->where('category', $activeCategory);
@endphp

<section class="aq-catalog-hero">
    <div class="container">
        <a href="{{ route('aqiqah.landing') }}" class="back-link"><i class="fas fa-arrow-left"></i> Undangan Aqiqah</a>
        <h1>Template Undangan Aqiqah</h1>
        <p>Pilih suasana yang paling mewakili kebahagiaan keluarga Anda dari 7 tema aqiqah, lalu sesuaikan dengan nama dan foto buah hati.</p>
    </div>
</section>

<div class="aq-filter">
    <div class="container">
        <div class="aq-tabs">
            <a href="{{ route('aqiqah.templates') }}" class="aq-tab {{ $activeCategory === 'all' ? 'active' : '' }}"><i class="fas fa-th-large"></i> Semua Template</a>
            @foreach($categories as $category => $label)
                <a href="{{ route('aqiqah.templates', ['category' => $category]) }}" class="aq-tab {{ $activeCategory === $category ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</div>

<section class="aq-grid-section">
    <div class="container">
        <div class="aq-grid">
            @forelse($filteredThemes as $theme)
                @php
                    $demoUrl = route('aqiqah.demo', $theme->template_file ?: $theme->slug);
                    $useUrl = auth()->check()
                        ? route('dashboard.aqiqah.create', ['theme_id' => $theme->id])
                        : route('register', ['theme_id' => $theme->id, 'event' => 'aqiqah']);
                @endphp
                <article class="aq-card">
                    <div class="aq-card-thumb">
                        @if($theme->thumbnail)
                            <img src="{{ asset('assets/img/'.$theme->thumbnail) }}" alt="Template aqiqah {{ $theme->name }}" loading="lazy">
                        @endif
                        <span class="aq-card-badge {{ $theme->is_premium ? '' : 'free' }}">{{ $theme->is_premium ? 'Premium' : 'Gratis' }}</span>
                        <div class="aq-card-overlay">
                            <div class="aq-card-overlay-inner">
                                <a href="{{ $demoUrl }}" target="_blank" rel="noopener" class="btn btn-light"><i class="fas fa-eye"></i> Demo</a>
                                <a href="{{ $useUrl }}" class="btn btn-primary"><i class="fas fa-check"></i> Gunakan Tema</a>
                            </div>
                        </div>
                    </div>
                    <div class="aq-card-info">
                        <h3>{{ $theme->name }}</h3>
                        <p>{{ $theme->description }}</p>
                        <div class="aq-card-meta">
                            <span><i class="fas fa-layer-group"></i> {{ $theme->category_label }}</span>
                            <span><i class="fas fa-baby"></i> Aqiqah</span>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column:1/-1;text-align:center;padding:3rem 0">
                    <i class="fas fa-baby" style="font-size:3rem;color:#cbd5e1"></i>
                    <h3 style="color:#64748b">Belum ada template pada kategori ini</h3>
                    <a href="{{ route('aqiqah.templates') }}" class="btn btn-primary" style="margin-top:.75rem">Lihat Semua Template</a>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
