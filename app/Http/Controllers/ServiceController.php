<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $services = \App\Models\Service::where('is_available', true)->get();
        return view('services', compact('services', 'category'));
    }

    public function bintangTamu()
    {
        $content = '
            <h3>Layanan Bintang Tamu</h3>
            <p>Dewa Motekar menyediakan layanan bintang tamu untuk berbagai acara prestisius. Artis dan penari kami telah berpengalaman tampil di kancah nasional maupun internasional.</p>
            <br>
            <h4>Pilihan Penampilan:</h4>
            <ul>
                <li>Tari Kolosal</li>
                <li>Tari Rampak Kendang</li>
                <li>Kolaborasi Musik Etnik & Modern</li>
            </ul>
        ';
        
        return view('page', [
            'title' => 'Bintang Tamu',
            'content' => $content,
            'image' => 'https://picsum.photos/seed/bintang/1200/600'
        ]);
    }

    public function upacaraAdat()
    {
        $content = '
            <h3>Upacara Adat Sunda</h3>
            <p>Kami menyelenggarakan dan mengiringi prosesi upacara adat khas Sunda untuk pernikahan, khitanan, dan penyambutan tamu kehormatan.</p>
            <br>
            <h4>Prosesi yang tersedia:</h4>
            <ul>
                <li>Mapag Panganten</li>
                <li>Siraman & Ngeuyeuk Seureuh</li>
                <li>Tari Merak & Lengser</li>
            </ul>
        ';

        return view('page', [
            'title' => 'Upacara Adat',
            'content' => $content,
            'image' => 'https://picsum.photos/seed/adat/1200/600'
        ]);
    }

    public function sanggarTari()
    {
        $content = '
            <h3>Kelas Sanggar Tari</h3>
            <p>Mari bergabung bersama kami untuk melestarikan tarian tradisional. Kami membuka kelas untuk anak-anak, remaja, hingga dewasa.</p>
            <br>
            <h4>Jadwal Latihan:</h4>
            <ul>
                <li>Kelas Anak: Minggu, 09.00 - 11.00 WIB</li>
                <li>Kelas Remaja: Sabtu, 15.00 - 17.00 WIB</li>
            </ul>
        ';

        return view('page', [
            'title' => 'Sanggar Tari',
            'content' => $content,
            'image' => 'https://picsum.photos/seed/tari/1200/600'
        ]);
    }
}
