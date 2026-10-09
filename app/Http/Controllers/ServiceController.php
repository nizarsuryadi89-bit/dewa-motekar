<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $services = Service::where('is_available', true)->get();

        return view('services', compact('services', 'category'));
    }

    public function bintangTamu()
    {
        $content = __('messages.guest_service_content');

        return view('page', [
            'title' => __('Bintang Tamu'),
            'content' => $content,
            'image' => 'https://picsum.photos/seed/bintang/1200/600',
        ]);
    }

    public function upacaraAdat()
    {
        $content = __('messages.ceremony_service_content');

        return view('page', [
            'title' => __('Upacara Adat'),
            'content' => $content,
            'image' => 'https://picsum.photos/seed/adat/1200/600',
        ]);
    }

    public function sanggarTari()
    {
        $content = __('messages.dance_service_content');

        return view('page', [
            'title' => __('Sanggar Tari'),
            'content' => $content,
            'image' => 'https://picsum.photos/seed/tari/1200/600',
        ]);
    }
}
