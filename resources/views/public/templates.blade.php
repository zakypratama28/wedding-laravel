@extends('layouts.app')

@section('title', 'Template Undangan')
@section('meta_description', 'Temukan 100+ template undangan pernikahan digital yang cantik dan elegan.')

@push('styles')
<style>
    .template-hero {
        background: linear-gradient(135deg, var(--secondary-dark, #1e3a5f) 0%, var(--secondary, #3b82f6) 50%, var(--primary-dark, #0d9488) 100%);
        padding: 8rem 1rem 4rem;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    
    .template-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    
    .template-hero h1 {
        font-size: 2.75rem;
        font-family: var(--font-display, serif);
        margin-bottom: 1rem;
        color: #fff;
        position: relative;
    }
    
    .template-hero p {
        font-size: 1.125rem;
        color: rgba(255, 255, 255, 0.85);
        max-width: 600px;
        margin: 0 auto 2rem;
        position: relative;
    }
    
    .category-filter {
        background: #fff;
        padding: 1rem 0;
        border-bottom: 1px solid var(--gray-200, #e5e7eb);
        position: sticky;
        top: 72px;
        z-index: 100;
    }
    
    .category-tabs {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }
    
    .category-tab {
        padding: 0.5rem 1.25rem;
        background: var(--gray-100, #f3f4f6);
        border-radius: 50px;
        color: var(--gray-600, #4b5563);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s;
        white-space: nowrap;
    }
    
    .category-tab:hover {
        background: var(--gray-200, #e5e7eb);
        color: var(--gray-900, #111827);
    }
    
    .category-tab.active {
        background: var(--primary, #0d9488);
        color: #fff;
    }
    
    .template-section {
        padding: 3rem 0;
        background: var(--gray-50, #f9fafb);
        min-height: 60vh;
    }
    
    .template-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
    }
    
    .template-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        position: relative;
    }
    
    .template-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .template-thumbnail {
        position: relative;
        height: 380px;
        background: linear-gradient(135deg, var(--gray-200), var(--gray-300));
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .template-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .template-card:hover .template-thumbnail img {
        transform: scale(1.05);
    }
    
    .template-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        padding: 0.375rem 0.75rem;
        background: var(--accent, #f59e0b);
        color: #fff;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .template-badge.free {
        background: var(--success, #10b981);
    }
    
    .template-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        opacity: 0;
        transition: all 0.3s;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 1.5rem;
    }
    
    .template-card:hover .template-overlay {
        opacity: 1;
    }
    
    .template-overlay-btns {
        display: flex;
        gap: 0.75rem;
        width: 100%;
    }
    
    .template-info {
        padding: 1.25rem;
    }
    
    .template-name {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--gray-900, #111827);
        margin-bottom: 0.5rem;
    }
    
    .template-category {
        font-size: 0.8125rem;
        color: var(--gray-500, #6b7280);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .template-hero {
            padding: 5rem 1rem 3rem;
        }
        
        .template-hero h1 {
            font-size: 2rem;
        }
        
        .template-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .template-thumbnail {
            height: 300px;
        }
        
        .category-filter {
            top: 60px; /* Adjust for mobile navbar height */
        }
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
        <h1>Template Undangan Digital</h1>
        <p>Temukan koleksi template undangan pernikahan digital yang cantik dan elegan. Tersedia berbagai tema yang dapat disesuaikan dengan gaya pernikahan Anda.</p>
        <a href="{{ route('register') }}" class="btn btn-primary" style="padding:0.75rem 1.5rem; border-radius:8px; font-size:1.125rem;">
            <i class="fas fa-magic"></i> Mulai Gratis
        </a>
    </div>
</section>

<!-- Category Filter -->
<div class="category-filter">
    <div class="container">
        <div class="category-tabs">
            <a href="?category=all" class="category-tab {{ $activeCategory === 'all' ? 'active' : '' }}">Semua</a>
            @foreach($categories as $category)
                <a href="?category={{ $category }}" class="category-tab {{ $activeCategory === $category ? 'active' : '' }}">
                    {{ ucfirst($category) }}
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
                            <div style="font-size:4rem; color:var(--gray-400)"><i class="fas fa-image"></i></div>
                        @endif
                        
                        <span class="template-badge {{ $theme->is_premium ? '' : 'free' }}">
                            {{ $theme->is_premium ? 'Premium' : 'Gratis' }}
                        </span>
                        
                        <div class="template-overlay">
                            <div class="template-overlay-btns">
                                <a href="#" class="btn btn-outline-light" style="flex:1; text-align:center; padding:0.5rem; border-radius:6px; background:#fff; color:var(--gray-900); font-weight:500; text-decoration:none" onclick="alert('Preview akan segera tersedia!')">
                                    <i class="fas fa-eye"></i> Preview
                                </a>
                                @auth
                                    <a href="{{ route('dashboard.themes') }}?select={{ $theme->id }}" class="btn btn-primary" style="flex:1; text-align:center; padding:0.5rem; border-radius:6px;">
                                        <i class="fas fa-check"></i> Pilih
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="btn btn-primary" style="flex:1; text-align:center; padding:0.5rem; border-radius:6px;">
                                        <i class="fas fa-check"></i> Pilih
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                    <div class="template-info">
                        <h3 class="template-name">{{ $theme->name }}</h3>
                        <div class="template-category">
                            <i class="fas fa-tag" style="color:var(--primary)"></i>
                            {{ ucfirst($theme->category) }}
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 0;">
                    <i class="fas fa-palette" style="font-size: 4rem; color: var(--gray-300, #d1d5db); margin-bottom: 1rem;"></i>
                    <h3 style="color: var(--gray-500, #6b7280);">Belum ada template tersedia</h3>
                    <p>Template akan segera ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
