<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    protected $fillable = ['type', 'value', 'threshold', 'status', 'resolved_at'];

    protected function casts(): array
    {
        return ['value' => 'float', 'threshold' => 'float', 'resolved_at' => 'datetime'];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function title(): string
    {
        return $this->type === 'fire' ? 'Peringatan kebakaran' : 'Gerakan terdeteksi';
    }

    public function detail(): string
    {
        return $this->type === 'fire'
            ? "Suhu {$this->value}°C (batas {$this->threshold}°C)"
            : "Jarak objek {$this->value} cm (batas {$this->threshold} cm)";
    }

    public function statusLabel(): string
    {
        return ['active' => 'Aktif', 'safe' => 'Ditandai aman', 'handled' => 'Sudah ditangani'][$this->status] ?? $this->status;
    }
}
