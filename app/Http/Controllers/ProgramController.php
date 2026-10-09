<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->get();

        return view('programs', compact('programs'));
    }

    public function agenda()
    {
        $content = __('messages.agenda_content');

        return view('page', [
            'title' => __('Agenda'),
            'content' => $content,
            'image' => 'https://picsum.photos/seed/agenda/1200/600',
        ]);
    }
}
