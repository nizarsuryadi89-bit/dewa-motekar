<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile');
    }

    public function about()
    {
        $setting = Setting::first();

        return view('page', [
            'title' => __('Selayang Pandang'),
            'content' => $setting?->getTranslation('about_us') ?: __('Belum ada data.'),
            'image' => null,
        ]);
    }

    public function structure()
    {
        $setting = Setting::first();

        return view('page', [
            'title' => __('Struktur Organisasi'),
            'content' => '',
            'image' => $setting?->organizational_structure,
        ]);
    }

    public function visionMission()
    {
        $setting = Setting::first();
        $content = '<h3>'.__('Visi').'</h3><p>'.nl2br(e($setting?->getTranslation('vision') ?: '-')).'</p>';
        $content .= '<h3>'.__('Misi').'</h3><p>'.nl2br(e($setting?->getTranslation('mission') ?: '-')).'</p>';

        return view('page', [
            'title' => __('Visi & Misi'),
            'content' => $content,
            'image' => null,
        ]);
    }

    public function history()
    {
        $setting = Setting::first();

        return view('page', [
            'title' => __('Sejarah'),
            'content' => $setting?->getTranslation('history') ?: __('Belum ada data.'),
            'image' => null,
        ]);
    }
}
