<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Supabase membuka schema "public" lewat Data API. Dengan RLS aktif tanpa policy,
 * tabel tidak bisa dibaca/ditulis lewat API itu. Laravel tetap bisa karena
 * terhubung sebagai pemilik tabel.
 */
return new class extends Migration
{
    private const TABLES = [
        'migrations', 'users', 'password_reset_tokens', 'sessions', 'cache', 'cache_locks',
        'jobs', 'job_batches', 'failed_jobs', 'kontak', 'devices', 'readings', 'alerts',
    ];

    public function up(): void
    {
        $this->setRls('ENABLE');
    }

    public function down(): void
    {
        $this->setRls('DISABLE');
    }

    private function setRls(string $mode): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach (self::TABLES as $table) {
            DB::statement("ALTER TABLE {$table} {$mode} ROW LEVEL SECURITY");
        }
    }
};
