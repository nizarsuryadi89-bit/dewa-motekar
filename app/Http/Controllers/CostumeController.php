<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Costume;

class CostumeController extends Controller
{
    public function index()
    {
        $costumes = Costume::orderBy('is_available', 'desc')->latest()->get();
        return view('costumes', compact('costumes'));
    }
}
