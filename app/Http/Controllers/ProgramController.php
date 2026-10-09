<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = \App\Models\Program::latest()->get();
        return view('programs', compact('programs'));
    }

    public function agenda()
    {
        $content = '
            <h3>Agenda Tahunan</h3>
            <p>Dewa Motekar secara rutin menyelenggarakan dan berpartisipasi dalam berbagai agenda kebudayaan, baik di tingkat lokal, nasional, maupun internasional.</p>
            <br>
            <h4>Agenda Terdekat:</h4>
            <ul>
                <li><strong>Festival Seni Bandung</strong> - 15 Oktober</li>
                <li><strong>Pagelaran Budaya Nusantara</strong> - 2 November</li>
                <li><strong>Evaluasi Sanggar Tahunan</strong> - 20 Desember</li>
            </ul>
            <p><br><em>Jadwal dapat berubah sewaktu-waktu. Silakan pantau terus media sosial kami untuk pembaruan.</em></p>
        ';

        return view('page', [
            'title' => 'Agenda',
            'content' => $content,
            'image' => 'https://picsum.photos/seed/agenda/1200/600'
        ]);
    }
}
