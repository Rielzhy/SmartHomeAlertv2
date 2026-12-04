<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(Request $request): View
    {
        return view('devices', [
            'devices' => $request->user()->devices()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $device = $request->user()->devices()->make($this->validated($request));
        $token = $device->issueToken();
        $device->save();

        return back()->with('token', $token)->with('status', 'Alat ditambahkan.');
    }

    public function update(Request $request, int $device): RedirectResponse
    {
        $request->user()->devices()->findOrFail($device)
            ->update(['motion_armed' => $request->boolean('motion_armed')] + $this->validated($request));

        return back()->with('status', 'Pengaturan disimpan.');
    }

    public function token(Request $request, int $device): RedirectResponse
    {
        $model = $request->user()->devices()->findOrFail($device);
        $token = $model->issueToken();
        $model->save();

        return back()->with('token', $token)->with('status', 'Token baru dibuat. Token lama tidak berlaku lagi.');
    }

    public function destroy(Request $request, int $device): RedirectResponse
    {
        $request->user()->devices()->findOrFail($device)->delete();

        return back()->with('status', 'Alat dihapus.');
    }

    public function telegram(Request $request): RedirectResponse
    {
        $data = $request->validate(['telegram_chat_id' => ['nullable', 'regex:/^-?\d{1,31}$/']]);
        $request->user()->forceFill($data)->save();

        return back()->with('status', 'Chat ID Telegram disimpan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'temp_threshold' => 'required|numeric|between:20,100',
            'distance_threshold' => 'required|numeric|between:2,400',
        ]);
    }
}
