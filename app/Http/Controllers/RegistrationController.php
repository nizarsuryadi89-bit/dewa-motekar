<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Division;
use App\Models\MemberRegistration;

class RegistrationController extends Controller
{
    public function create()
    {
        $divisions = Division::all();
        return view('registration', compact('divisions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'division_id' => 'required|exists:divisions,id',
            'reason' => 'required|string',
            'class_name' => 'required|string|max:255',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'payment_proof' => 'required|file|image|max:5120', // Maksimal 5MB, format gambar
        ]);

        if ($request->hasFile('payment_proof')) {
            $validated['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        MemberRegistration::create($validated);

        return redirect()->route('registration.create')->with('success', 'Pendaftaran Anda berhasil dikirim dan sedang dalam proses peninjauan.');
    }
}
