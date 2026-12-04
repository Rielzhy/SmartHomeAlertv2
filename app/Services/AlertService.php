<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\Device;
use App\Models\Reading;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AlertService
{
    /** Jeda sebelum alarm sejenis boleh muncul lagi setelah diselesaikan pengguna (menit). */
    private const SNOOZE_MINUTES = 5;

    public function evaluate(Device $device, Reading $reading): void
    {
        if ($reading->temperature >= $device->temp_threshold) {
            $this->raise($device, 'fire', $reading->temperature, $device->temp_threshold);
        }

        if ($device->motion_armed
            && $reading->distance_cm !== null
            && $reading->distance_cm <= $device->distance_threshold) {
            $this->raise($device, 'motion', $reading->distance_cm, $device->distance_threshold);
        }
    }

    private function raise(Device $device, string $type, float $value, float $threshold): void
    {
        $blocked = $device->alerts()
            ->where('type', $type)
            ->where(fn ($q) => $q->where('status', 'active')
                ->orWhere('resolved_at', '>', now()->subMinutes(self::SNOOZE_MINUTES)))
            ->exists();

        if ($blocked) {
            return;
        }

        $alert = $device->alerts()->create(compact('type', 'value', 'threshold') + ['status' => 'active']);

        // Kirim setelah respons ke alat selesai agar alarm tidak tertunda.
        defer(fn () => $this->notifyTelegram($device, $alert));
    }

    private function notifyTelegram(Device $device, Alert $alert): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = $device->user->telegram_chat_id;

        if (! $token || ! $chatId) {
            return;
        }

        try {
            Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => "🚨 {$alert->title()}\n{$device->location} ({$device->name})\n{$alert->detail()}",
            ])->throw();
        } catch (Throwable $e) {
            // Jangan log pesan exception: URL-nya memuat token bot.
            Log::warning('Notifikasi Telegram gagal', ['alert_id' => $alert->id, 'error' => $e::class]);
        }
    }
}
