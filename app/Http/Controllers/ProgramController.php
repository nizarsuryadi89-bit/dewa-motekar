<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $programs = Program::query()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function ($nested) use ($like): void {
                    $nested->where('title', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('description_en', 'like', $like);
                });
            })
            ->latest()
            ->get();

        return view('programs', compact('programs', 'search'));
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
