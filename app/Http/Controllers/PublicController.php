<?php

namespace App\Http\Controllers;

use App\Models\InvitationTheme;

class PublicController extends Controller
{
    public function index()
    {
        $themes = InvitationTheme::active()->limit(5)->get();
        return view('public.index', compact('themes'));
    }

    public function templates()
    {
        $themes   = InvitationTheme::active()->orderBy('category')->get();
        $categories = $themes->pluck('category')->unique()->sort()->values();
        return view('public.templates', compact('themes', 'categories'));
    }

    public function faq()
    {
        return view('public.faq');
    }
}
