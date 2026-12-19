<?php

namespace Database\Seeders;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // â”€â”€ Roles â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $admin = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Administrator with full access']);
        $customer = Role::firstOrCreate(['name' => 'customer'], ['description' => 'Regular customer']);

        // â”€â”€ Admin User â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        User::firstOrCreate(
            ['email' => 'admin@wedding.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'phone' => '081234567890',
                'role_id' => $admin->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // â”€â”€ Themes â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $themes = [
            [
                'name' => 'Elegant Gold',
                'slug' => 'elegant-gold',
                'category' => 'elegant',
                'description' => 'Desain mewah bernuansa emas dengan tipografi kaligrafi klasik, animasi halus, dan ornamen eksklusif.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/elegant-gold.jpg',
            ],
            [
                'name' => 'Majestic Prada',
                'slug' => 'majestic-prada',
                'category' => 'traditional',
                'description' => 'Tema warisan Jawa/keraton dengan pintu regol emas, ornamen gunungan, warna hijau lacquer, dan tata letak sinematik.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/majestic-prada.jpg',
            ],
            [
                'name' => 'Basic Bugis (Adat Bugis)',
                'slug' => 'basic-bugis',
                'category' => 'traditional',
                'description' => 'Tema adat Bugis Makassar terinspirasi our-wedding.link dengan ornamen khas etnik Sulawesi, corak emas marun, dan nuansa sakral.',
                'is_premium' => true,
                'price' => 149000,
                'thumbnail' => 'themes/basic-bugis.jpg',
            ],
            [
                'name' => 'Javanese Heritage',
                'slug' => 'traditional-javanese',
                'category' => 'traditional',
                'description' => 'Tema pernikahan adat Jawa klasik berpadu motif ukiran batik dan tembang gending lembut yang anggun.',
                'is_premium' => true,
                'price' => 149000,
                'thumbnail' => 'themes/traditional-javanese.jpg',
            ],
            [
                'name' => 'Wayang Kencana',
                'slug' => 'wayang-kencana',
                'category' => 'traditional',
                'description' => 'Nuansa wayang kulit hitam-emas dengan ornamen gunungan, mega mendung, dan animasi yang megah.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/wayang-kencana.png',
            ],
            [
                'name' => 'Romance Heritage',
                'slug' => 'romance-heritage',
                'category' => 'traditional',
                'description' => 'Nuansa adat Batak maroon dan emas dengan ornamen gorga, bunga mawar, cover foto, countdown, galeri, dan amplop digital.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/romance-heritage.jpg',
            ],
            [
                'name' => 'Elegant Minimalist',
                'slug' => 'elegant-minimalist',
                'category' => 'elegant',
                'description' => 'Tema kertas vellum hangat dengan calla lily, wax seal madu, tepi deckle, dan tata letak editorial yang romantis.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/elegant-minimalist.jpg',
            ],
            [
                'name' => 'Ivory Elegance',
                'slug' => 'rustic-garden',
                'category' => 'islamic',
                'description' => 'Nuansa ivory dan emas dengan tipografi klasik bernuansa Islami, elegan dan tenang untuk hari bahagia Anda.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/ivory-elegance.png',
            ],
            [
                'name' => 'Romantic 01',
                'slug' => 'romantic-01',
                'category' => 'modern',
                'description' => 'Tema romantis modern dengan cover slide, hitung mundur, cerita perjalanan cinta, galeri, guestbook, dan amplop digital.',
                'is_premium' => true,
                'price' => 149000,
                'thumbnail' => 'themes/romantic-01.jpg',
            ],
            [
                'name' => 'Tayang Perdana',
                'slug' => 'tayang-perdana',
                'category' => 'modern',
                'description' => 'Tema sinematik ala film dengan cover tiket premiere, panel foto, cerita berscene, dan nuansa Tayang Perdana.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/tayang-perdana.jpg',
            ],
            [
                'name' => 'Timeless Noir',
                'slug' => 'timeless-noir',
                'category' => 'elegant',
                'description' => 'Tema sinematik hitam-ivory dengan foto full-bleed, kartu kaca gelap, tipografi klasik, dan sentuhan maroon.',
                'is_premium' => true,
                'price' => 149000,
                'thumbnail' => 'themes/timeless-noir.jpg',
            ],
            [
                'name' => 'Olan Krem',
                'slug' => 'olan-krem',
                'category' => 'elegant',
                'description' => 'Tema klasik krem-maroon dengan dedaunan, bingkai bunga, countdown sinematik, dan tata letak dua panel.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/olan-krem.jpg',
            ],
            [
                'name' => 'Maroon 3D',
                'slug' => 'maroon-3d',
                'category' => 'elegant',
                'description' => 'Maroon pekat berpadu rose gold, ornamen 3D, dan tipografi dramatis untuk perayaan yang berkelas.',
                'is_premium' => true,
                'price' => 149000,
                'thumbnail' => 'themes/maroon-3d.png',
            ],
            [
                'name' => 'Peony Floral',
                'slug' => 'peony-floral',
                'category' => 'floral',
                'description' => 'Nuansa peony watercolor yang lembut, dedaunan sage, dan animasi kelopak yang romantis.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/peony-floral.png',
            ],
            [
                'name' => 'Peppy Garden',
                'slug' => 'peppy-garden',
                'category' => 'floral',
                'description' => 'Nuansa taman hijau sage dan peach dengan kartu floral, countdown, galeri, dan animasi lembut.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/peppy-garden.png',
            ],
            [
                'name' => 'Cinematic Story',
                'slug' => 'cinematic-story',
                'category' => 'modern',
                'description' => 'Tata letak sinematik layar terbelah dengan foto penuh, tipografi klasik, dan alur cerita yang mengalir.',
                'is_premium' => false,
                'price' => 0,
                'thumbnail' => 'themes/cinematic-story.png',
            ],
        ];

        foreach ($themes as $theme) {
            InvitationTheme::updateOrCreate(
                ['slug' => $theme['slug']],
                array_merge($theme, [
                    'is_active' => true,
                    'template_file' => $theme['template_file'] ?? $theme['slug'],
                ])
            );
        }
    }
}
