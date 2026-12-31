<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\MemberRegistration;
use Illuminate\Http\Request;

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
            'payment_proof' => 'required|file|image|mimes:jpeg,png,jpg,webp|max:5120', // Maksimal 5MB, format gambar
        ], [], [
            'name' => __('messages.full_name'),
            'email' => __('messages.email'),
            'phone' => __('messages.whatsapp_number'),
            'address' => __('messages.full_address'),
            'division_id' => __('messages.division_interest'),
            'reason' => __('messages.reason'),
            'class_name' => __('Kelas'),
            'birth_place' => __('Tempat Lahir'),
            'birth_date' => __('Tanggal Lahir'),
            'payment_proof' => __('Bukti Transfer / Bayar'),
        ]);

        if ($request->hasFile('payment_proof')) {
            $validated['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        MemberRegistration::create($validated);

        return redirect()->route('registration.create')->with('success', __('messages.registration_success'));
    }
}
