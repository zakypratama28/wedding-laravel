@extends('layouts.app')

@section('title', 'Katalog Template Undangan Digital')
@section('meta_description', 'Pilih dari 100+ desain template undangan pernikahan digital eksklusif, profesional, dan responsif HP.')

@push('styles')
<style>
    .template-hero {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 8rem 1rem 5rem;
        text-align: center;
        color: #fff;
        position: relative;
    }
    .template-hero h1 {
        font-size: 3rem;
        font-family: var(--font-display, serif);
        margin-bottom: 1rem;
        color: #fff;
    }
    .template-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.85);
        max-width: 650px;
        margin: 0 auto 2rem;
        line-height: 1.6;
    }
    
    .category-filter {
        background: #fff;
        padding: 1.25rem 0;
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 72px;
        z-index: 100;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .category-tabs {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        overflow-x: auto;
        padding-bottom: 0.25rem;
    }
    .category-tab {
        padding: 0.6rem 1.5rem;
        background: #f1f5f9;
        border-radius: 50px;
        color: #475569;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        white-space: nowrap;
        border: 1px solid #e2e8f0;
    }
    .category-tab:hover, .category-tab.active {
        background: var(--primary, #0d9488);
        color: #fff;
        border-color: var(--primary, #0d9488);
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
    }
    
    .template-section {
        padding: 4rem 0;
        background: #f8fafc;
        min-height: 60vh;
    }
    .template-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2.5rem;
    }
    .template-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        transition: all 0.35s ease;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
    }
    .template-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 35px rgba(0, 0, 0, 0.12);
        border-color: var(--primary, #0d9488);
    }
    
    .template-thumbnail {
        position: relative;
        height: 380px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .template-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .template-card:hover .template-thumbnail img {
        transform: scale(1.06);
    }
    
    .template-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        padding: 0.4rem 0.85rem;
        background: #f59e0b;
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .template-badge.free { background: #10b981; }
    
    .template-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.85), transparent);
        opacity: 0;
        transition: all 0.3s ease;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 1.5rem;
    }
    .template-card:hover .template-overlay { opacity: 1; }
    
    .template-info {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex: 1;
        justify-content: space-between;
    }
    .template-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.4rem;
    }
    .template-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 0.5rem;
    }

    @media (max-width: 768px) {
        .template-hero { padding: 5.5rem 1rem 2.5rem; }
        .template-hero h1 {
            font-size: clamp(1.8rem, 8vw, 2.15rem);
            line-height: 1.15;
            margin-bottom: 0.75rem;
        }
        .template-hero p { font-size: 0.95rem; line-height: 1.55; margin-bottom: 0; }
        .category-filter { padding: 0.85rem 0; top: 68px; }
        .category-tabs {
            gap: 0.5rem;
            padding-bottom: 0;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }
        .category-tabs::-webkit-scrollbar { display: none; }
        .category-tab { padding: 0.5rem 1.1rem; font-size: 0.82rem; }
        .template-section { padding: 2rem 0 3rem; }
        .template-grid { gap: 1.5rem; grid-template-columns: 1fr; }
        .template-thumbnail { height: 320px; }
        .template-info { padding: 1.15rem; }
        .template-name { font-size: 1.15rem; }
        .template-overlay {
            opacity: 1;
            padding: 1rem;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.15) 45%, transparent 70%);
        }
        .template-overlay .btn { padding: 0.6rem; font-size: 0.82rem; }
    }
</style>
@endpush

@section('content')
@php
    $activeCategory = request('category', 'all');
    $filteredThemes = $activeCategory === 'all' ? $themes : $themes->where('category', $activeCategory);
@endphp

<!-- Hero -->
<section class="template-hero">
    <div class="container">
        <h1>Desain Template Undangan Digital</h1>
        <p>Pilih tema desain favorit Anda yang dikemas modern, responsif untuk layar HP, dan dapat disesuaikan dengan foto serta lagu impian Anda.</p>
    </div>
</section>

<!-- Category Filter -->
<div class="category-filter">
    <div class="container">
        <div class="category-tabs">
            <a href="?category=all" class="category-tab {{ $activeCategory === 'all' ? 'active' : '' }}"><i class="fas fa-th-large"></i> Semua Tema</a>
            @foreach($categories as $category => $label)
                <a href="?category={{ $category }}" class="category-tab {{ $activeCategory === $category ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Template Grid -->
<section class="template-section">
    <div class="container">
        <div class="template-grid">
            @forelse($filteredThemes as $theme)
                <div class="template-card">
                    <div class="template-thumbnail">
                        @if($theme->thumbnail)
                            <img src="{{ asset('assets/img/' . $theme->thumbnail) }}" alt="{{ $theme->name }}">
                        @else
                            <div style="font-size:4rem; color:#94a3b8"><i class="fas fa-image"></i></div>
                        @endif
                        
                        <span class="template-badge {{ $theme->is_premium ? '' : 'free' }}">
                            {{ $theme->is_premium ? 'Premium' : 'Gratis' }}
                        </span>
                        
                        <div class="template-overlay">
                            <div style="display:flex;gap:0.75rem;width:100%">
                                <a href="{{ route('invitation.demo', $theme->template_file ?: $theme->slug) }}" target="_blank" class="btn btn-outline" style="flex:1; text-align:center; padding:0.6rem; border-radius:8px; background:#fff; color:#0f172a; font-weight:600; text-decoration:none">
                                    <i class="fas fa-eye"></i> Demo
                                </a>
                                @auth
                                    <a href="{{ route('dashboard.invitations.create') }}?theme_id={{ $theme->id }}" class="btn btn-primary" style="flex:1; text-align:center; padding:0.6rem; border-radius:8px; font-weight:600">
                                        <i class="fas fa-check"></i> Gunakan Tema
                                    </a>
                                @else
                                    <a href="{{ route('register', ['theme_id' => $theme->id]) }}" class="btn btn-primary" style="flex:1; text-align:center; padding:0.6rem; border-radius:8px; font-weight:600">
                                        <i class="fas fa-check"></i> Gunakan Tema
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                    <div class="template-info">
                        <div>
                            <h3 class="template-name">{{ $theme->name }}</h3>
                            <p style="color:#64748b; font-size:0.875rem; margin-bottom:0.75rem">{{ $theme->description }}</p>
                        </div>
                        <div class="template-meta">
                            <span><i class="fas fa-layer-group text-primary"></i> {{ ucfirst($theme->category) }}</span>
                            <span style="color:#f59e0b; font-weight:600"><i class="fas fa-star"></i> 4.9 (1.2k+)</span>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 0;">
                    <i class="fas fa-palette" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                    <h3 style="color: #64748b;">Belum ada template pada kategori ini</h3>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
