<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile');
    }

    public function about()
    {
        $setting = \App\Models\Setting::first();
        return view('page', [
            'title' => 'Selayang Pandang',
            'content' => $setting?->about_us ?? 'Belum ada data.',
            'image' => null
        ]);
    }

    public function structure()
    {
        $setting = \App\Models\Setting::first();
        return view('page', [
            'title' => 'Struktur Organisasi',
            'content' => '',
            'image' => $setting?->organizational_structure
        ]);
    }

    public function visionMission()
    {
        $setting = \App\Models\Setting::first();
        $content = "<h3>Visi</h3><p>" . nl2br(e($setting?->vision ?? '-')) . "</p>";
        $content .= "<h3>Misi</h3><p>" . nl2br(e($setting?->mission ?? '-')) . "</p>";
        
        return view('page', [
            'title' => 'Visi & Misi',
            'content' => $content,
            'image' => null
        ]);
    }

    public function history()
    {
        $setting = \App\Models\Setting::first();
        return view('page', [
            'title' => 'Sejarah',
            'content' => $setting?->history ?? 'Belum ada data.',
            'image' => null
        ]);
    }
}
