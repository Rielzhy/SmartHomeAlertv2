<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmergencyContactController extends Controller
{
    public function index(Request $request): View
    {
        return view('contacts', [
            'contacts' => EmergencyContact::where('user_id', $request->user()->id)->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'relation' => 'nullable|string|max:50',
            'phone' => ['required', 'regex:/^\+?[0-9\s\-]{6,20}$/'],
        ], ['phone.regex' => 'Nomor telepon tidak valid. Gunakan angka, spasi, atau tanda hubung.']);

        (new EmergencyContact($data))->forceFill(['user_id' => $request->user()->id])->save();

        return back()->with('status', 'Kontak ditambahkan.');
    }

    public function destroy(Request $request, int $contact): RedirectResponse
    {
        EmergencyContact::where('user_id', $request->user()->id)->findOrFail($contact)->delete();

        return back()->with('status', 'Kontak dihapus.');
    }
}
