<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $query = \App\Models\Staff::query();
        
        if ($category && in_array($category, ['sanggar', 'manajemen', 'karyawan'])) {
            $query->where('category', $category);
        }
        
        $staffs = $query->latest()->get();
        return view('staff', compact('staffs', 'category'));
    }

    public function sanggar()
    {
        $category = 'sanggar';
        $staffs = \App\Models\Staff::where('category', $category)->latest()->get();
        return view('staff', compact('staffs', 'category'));
    }

    public function manajemen()
    {
        $category = 'manajemen';
        $staffs = \App\Models\Staff::where('category', $category)->latest()->get();
        return view('staff', compact('staffs', 'category'));
    }

    public function karyawan()
    {
        $category = 'karyawan';
        $staffs = \App\Models\Staff::where('category', $category)->latest()->get();
        return view('staff', compact('staffs', 'category'));
    }
}
