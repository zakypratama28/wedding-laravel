@extends('layouts.app')

@section('title', 'FAQ')
@section('meta_description', 'FAQ - Pertanyaan yang sering diajukan tentang Wedding Invitation Digital')

@push('styles')
<style>
    .faq-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d9488 100%);
        padding: 8rem 0 4rem;
        text-align: center;
        margin-top: 60px;
    }
    
    .faq-hero h1 {
        font-family: var(--font-display, serif);
        font-size: 2.75rem;
        color: #fff;
        margin-bottom: 1rem;
    }
    
    .faq-hero p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.125rem;
        max-width: 600px;
        margin: 0 auto 2rem;
    }
    
    .faq-main {
        padding: 4rem 0;
        background: var(--gray-50, #f9fafb);
    }
    
    .faq-grid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 2rem;
        align-items: start;
    }
    
    .faq-sidebar {
        position: sticky;
        top: 100px;
    }
    
    .faq-categories {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    
    .faq-category-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        text-decoration: none;
        color: var(--gray-600, #4b5563);
        border-left: 3px solid transparent;
        transition: all 0.3s;
        font-size: 0.9375rem;
    }
    
    .faq-category-item:hover {
        background: var(--gray-50, #f9fafb);
        color: var(--primary, #0d9488);
    }
    
    .faq-category-item.active {
        background: rgba(13, 148, 136, 0.08);
        color: var(--primary, #0d9488);
        border-left-color: var(--primary, #0d9488);
        font-weight: 600;
    }
    
    .faq-section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.375rem;
        font-weight: 600;
        color: var(--gray-900, #111827);
        margin-bottom: 1.5rem;
    }
    
    .faq-accordion {
        display: flex;
        flex-direction: column;
        gap: 0.875rem;
    }
    
    .faq-item {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        border: 1px solid var(--gray-200, #e5e7eb);
        transition: all 0.3s;
    }
    
    .faq-item.active {
        border-color: var(--primary, #0d9488);
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.1);
    }
    
    .faq-question {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        cursor: pointer;
        background: none;
        border: none;
        width: 100%;
        text-align: left;
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-800, #1f2937);
        transition: color 0.3s;
    }
    
    .faq-item.active .faq-question {
        color: var(--primary, #0d9488);
    }
    
    .faq-question i {
        color: var(--gray-400);
        transition: transform 0.3s;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
        color: var(--primary, #0d9488);
    }
    
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    
    .faq-answer-inner {
        padding: 0 1.5rem 1.25rem;
        color: var(--gray-600, #4b5563);
        line-height: 1.7;
    }
    
    .faq-item.active .faq-answer {
        max-height: 500px;
    }
    
    .faq-cta {
        background: linear-gradient(135deg, var(--primary, #0d9488) 0%, #1e3a5f 100%);
        border-radius: 16px;
        padding: 2.5rem;
        text-align: center;
        margin-top: 3rem;
        color: #fff;
    }
    
    @media (max-width: 992px) {
        .faq-grid {
            grid-template-columns: 1fr;
        }
        .faq-categories {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 0.5rem;
        }
        .faq-category-item {
            flex-shrink: 0;
            border-left: none;
            border-bottom: 3px solid transparent;
        }
        .faq-category-item.active {
            border-left: none;
            border-bottom-color: var(--primary, #0d9488);
        }
    }

    @media (max-width: 768px) {
        .faq-hero {
            padding: 5rem 1rem 3rem;
            margin-top: 60px;
        }
        
        .faq-hero h1 {
            font-size: 2rem;
        }
        
        .faq-question {
            font-size: 0.9375rem;
            padding: 1rem 1.25rem;
        }
        
        .faq-answer-inner {
            font-size: 0.875rem;
            padding: 0 1.25rem 1rem;
        }
        
        .faq-cta {
            padding: 1.5rem;
        }
        
        .faq-cta h3 {
            font-size: 1.25rem;
        }
    }
</style>
@endpush

@section('content')
@php
$faqCategories = [
    'general' => [
        'title' => 'Pertanyaan Umum',
        'icon' => 'fas fa-question-circle',
        'questions' => [
            [
                'q' => 'Apa itu Wedding Invitation Digital?',
                'a' => 'Wedding Invitation Digital adalah platform yang memungkinkan Anda membuat undangan pernikahan dalam bentuk website yang dapat diakses melalui link. Undangan digital ini dilengkapi dengan fitur RSVP online, galeri foto, countdown timer, dan dapat dibagikan dengan mudah melalui WhatsApp, Email, atau media sosial lainnya.'
            ],
            [
                'q' => 'Apakah gratis untuk membuat undangan?',
                'a' => 'Ya! Anda dapat mendaftar dan membuat undangan digital secara gratis. Tersedia 16 template pernikahan dan 7 template aqiqah yang bisa dipilih sesuai kebutuhan.'
            ],
            [
                'q' => 'Berapa lama undangan digital saya aktif?',
                'a' => 'Undangan digital dapat langsung dibagikan setelah status undangan diubah menjadi Published. Untuk informasi paket berbayar, silakan hubungi admin.'
            ]
        ]
    ],
    'template' => [
        'title' => 'Template & Desain',
        'icon' => 'fas fa-palette',
        'questions' => [
            [
                'q' => 'Berapa banyak template yang tersedia?',
                'a' => 'Kami menyediakan 16 template undangan pernikahan dan 7 template undangan aqiqah dengan berbagai kategori: Elegan, Minimalis, Modern, Rustic, Adat/Tradisional, Floral, Islami, dan Ceria/Anak.'
            ],
            [
                'q' => 'Bisakah saya preview template sebelum memilih?',
                'a' => 'Ya, Anda dapat melihat preview semua template di halaman Template Design kami.'
            ],
            [
                'q' => 'Apakah saya bisa mengganti template setelah memilih?',
                'a' => 'Bisa! Anda dapat mengganti template kapan saja tanpa kehilangan data yang sudah Anda masukkan.'
            ]
        ]
    ],
    'payment' => [
        'title' => 'Pembayaran',
        'icon' => 'fas fa-credit-card',
        'questions' => [
            [
                'q' => 'Metode pembayaran apa saja yang tersedia?',
                'a' => 'Pembelian paket berbayar belum aktif untuk saat ini. Silakan hubungi admin di WhatsApp 089513754549 untuk informasi paket dan pembayaran.'
            ],
            [
                'q' => 'Apakah pembayaran sekali atau berlangganan?',
                'a' => 'Paket berbayar masih dalam tahap persiapan. Hubungi admin untuk informasi terbaru.'
            ]
        ]
    ]
];
$activeCategory = request('category', 'general');
$activeCatData = $faqCategories[$activeCategory] ?? $faqCategories['general'];
@endphp

<!-- Hero -->
<section class="faq-hero">
    <div class="container">
        <h1>Frequently Asked Questions</h1>
        <p>Temukan jawaban untuk pertanyaan yang sering diajukan tentang layanan undangan digital kami</p>
    </div>
</section>

<!-- Main -->
<section class="faq-main">
    <div class="container">
        <div class="faq-grid">
            <!-- Sidebar -->
            <aside class="faq-sidebar">
                <div class="faq-categories">
                    @foreach($faqCategories as $key => $cat)
                        <a href="?category={{ $key }}" class="faq-category-item {{ $activeCategory === $key ? 'active' : '' }}">
                            <i class="{{ $cat['icon'] }}" style="width:24px; text-align:center"></i>
                            <span>{{ $cat['title'] }}</span>
                        </a>
                    @endforeach
                </div>
            </aside>
            
            <!-- Content -->
            <div class="faq-content">
                <h2 class="faq-section-title">
                    <i class="{{ $activeCatData['icon'] }}" style="color:var(--primary, #0d9488)"></i>
                    {{ $activeCatData['title'] }}
                </h2>
                
                <div class="faq-accordion">
                    @foreach($activeCatData['questions'] as $index => $faq)
                        <div class="faq-item {{ $index === 0 ? 'active' : '' }}">
                            <button class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                                <span>{{ $faq['q'] }}</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- CTA -->
                <div class="faq-cta">
                    <h3 style="font-size:1.5rem; margin-bottom:0.5rem">Masih punya pertanyaan?</h3>
                    <p style="margin-bottom:1.5rem; opacity:0.9">Tim support kami siap membantu Anda</p>
                    <a href="https://wa.me/6289513754549" target="_blank" rel="noopener" class="btn" style="background:#fff; color:var(--primary, #0d9488); padding:0.75rem 1.5rem; border-radius:8px; text-decoration:none; font-weight:600; display:inline-flex; align-items:center; gap:0.5rem">
                        <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
