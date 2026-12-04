<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard');
    }

    public function monitoring(): View
    {
        return view('monitoring');
    }

    public function alerts(): View
    {
        return view('alerts');
    }

    /** Data JSON yang diambil halaman Beranda, Pemantauan, dan Peringatan setiap beberapa detik. */
    public function data(Request $request): JsonResponse
    {
        $tz = config('app.display_timezone');
        $devices = $request->user()->devices()->with('latestReading')->orderBy('id')->get();

        $active = $this->userAlerts($request)->where('status', 'active')->with('device')->latest()->get();
        $recent = $this->userAlerts($request)->with('device')->latest()->limit(30)->get();

        $startToday = now($tz)->startOfDay();

        return response()->json([
            'updated' => now($tz)->format('H.i'),
            'devices' => $devices->map(fn (Device $d) => [
                'id' => $d->id,
                'name' => $d->name,
                'location' => $d->location,
                'online' => $d->isOnline(),
                'temperature' => $d->latestReading?->temperature,
                'distance_cm' => $d->latestReading?->distance_cm,
                'temp_threshold' => $d->temp_threshold,
                'motion_armed' => $d->motion_armed,
                'last_seen' => $d->last_seen_at?->locale('id')->diffForHumans(),
                'updated' => $d->last_seen_at?->copy()->timezone($tz)->format('H.i'),
                'history' => $d->readings()->latest('id')->limit(30)->pluck('temperature')->reverse()->values(),
            ]),
            'alerts' => $active->map(fn (Alert $a) => [
                'id' => $a->id,
                'type' => $a->type,
                'title' => $a->title(),
                'detail' => $a->detail(),
                'location' => $a->device->location,
                'time' => $a->created_at->copy()->timezone($tz)->format('H.i'),
            ]),
            'recent' => $recent->map(function (Alert $a) use ($tz, $startToday) {
                $at = $a->created_at->copy()->timezone($tz);

                return [
                    'id' => $a->id,
                    'type' => $a->type,
                    'status' => $a->status,
                    'title' => $a->title(),
                    'detail' => $a->detail(),
                    'note' => $a->statusLabel(),
                    'location' => $a->device->location,
                    'time' => $at->format('H.i'),
                    'day' => $at->gte($startToday) ? 'today' : ($at->gte($startToday->copy()->subDay()) ? 'yesterday' : 'earlier'),
                ];
            }),
        ]);
    }

    public function history(Request $request): View
    {
        return view('history', [
            'alerts' => $this->userAlerts($request)->with('device')->latest()->paginate(20),
            'monthCount' => $this->userAlerts($request)->where('created_at', '>=', now()->startOfMonth())->count(),
        ]);
    }

    public function resolve(Request $request, int $alert): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['status' => 'required|in:safe,handled']);

        $this->userAlerts($request)->where('status', 'active')->findOrFail($alert)
            ->update($data + ['resolved_at' => now()]);

        return $request->expectsJson() ? response()->json(['ok' => true]) : back();
    }

    private function userAlerts(Request $request)
    {
        return Alert::whereIn('device_id', $request->user()->devices()->select('id'));
    }
}
