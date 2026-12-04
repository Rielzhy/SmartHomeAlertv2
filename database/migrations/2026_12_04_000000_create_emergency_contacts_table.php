<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('relation', 50)->nullable();
            $table->string('phone', 25);
            $table->timestamps();
        });

        // Supabase membuka schema public lewat Data API; RLS tanpa policy menutupnya.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE emergency_contacts ENABLE ROW LEVEL SECURITY');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_contacts');
    }
};
