<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama'  => 'required|string|max:100',
            'pesan' => 'required|string|max:1000',
        ]);

        Kontak::create($data);

        $teks = "Halo Smart Home Alert, saya {$data['nama']}.\n{$data['pesan']}";
        $url  = 'https://wa.me/' . config('services.whatsapp.number')
              . '?text=' . rawurlencode($teks);

        return redirect()->away($url);
    }
}