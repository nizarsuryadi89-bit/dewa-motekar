<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\HeroSlider;
use App\Models\Article;
use App\Models\Division;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Achievement;
use App\Models\Schedule;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $articles = Article::where('is_published', true)->orderBy('published_at', 'desc')->take(4)->get();
        $divisions = Division::all();
        $events = Event::orderBy('event_date', 'asc')->where('event_date', '>=', date('Y-m-d'))->take(4)->get();
        $galleries = Gallery::orderBy('sort_order', 'asc')->take(6)->get();
        $achievements = Achievement::orderBy('year', 'desc')->take(4)->get();
        $schedules = Schedule::where('is_active', true)
            ->orderByRaw("CASE day 
                WHEN 'Senin' THEN 1 
                WHEN 'Selasa' THEN 2 
                WHEN 'Rabu' THEN 3 
                WHEN 'Kamis' THEN 4 
                WHEN 'Jumat' THEN 5 
                WHEN 'Sabtu' THEN 6 
                WHEN 'Minggu' THEN 7 
                ELSE 8 END")
            ->orderBy('start_time')
            ->get();

        return view('home', compact('sliders', 'articles', 'divisions', 'events', 'galleries', 'achievements', 'schedules'));
    }
}
