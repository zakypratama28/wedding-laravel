<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\InvitationTheme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ──────────────────────────────────────────
        $admin    = Role::create(['name' => 'admin',    'description' => 'Administrator with full access']);
        $customer = Role::create(['name' => 'customer', 'description' => 'Regular customer']);

        // ── Admin User ─────────────────────────────────────
        User::create([
            'name'              => 'Administrator',
            'email'             => 'admin@wedding.com',
            'password'          => Hash::make('admin123'),
            'phone'             => '081234567890',
            'role_id'           => $admin->id,
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        // ── Themes ─────────────────────────────────────────
        $themes = [
            ['name' => 'Elegant Gold',         'slug' => 'elegant-gold',        'category' => 'elegant',      'is_premium' => false],
            ['name' => 'Minimalist White',      'slug' => 'minimalist-white',    'category' => 'minimalist',   'is_premium' => false],
            ['name' => 'Rustic Garden',         'slug' => 'rustic-garden',       'category' => 'rustic',       'is_premium' => false],
            ['name' => 'Modern Geometric',      'slug' => 'modern-geometric',    'category' => 'modern',       'is_premium' => false],
            ['name' => 'Traditional Javanese',  'slug' => 'traditional-javanese','category' => 'traditional',  'is_premium' => true],
            ['name' => 'Floral Romance',        'slug' => 'floral-romance',      'category' => 'floral',       'is_premium' => false],
            ['name' => 'Navy Elegance',         'slug' => 'navy-elegance',       'category' => 'elegant',      'is_premium' => true],
            ['name' => 'Sage Green',            'slug' => 'sage-green',          'category' => 'modern',       'is_premium' => false],
        ];

        foreach ($themes as $theme) {
            InvitationTheme::create(array_merge($theme, [
                'description' => 'Tema ' . $theme['name'] . ' yang indah dan elegan.',
                'is_active'   => true,
                'price'       => $theme['is_premium'] ? 149000 : 0,
                'thumbnail'   => 'themes/' . $theme['slug'] . '.jpg',
            ]));
        }
    }
}
