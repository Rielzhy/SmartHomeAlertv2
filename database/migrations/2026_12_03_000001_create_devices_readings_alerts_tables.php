<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->index();
            $table->string('name', 100);
            $table->string('location', 100);
            $table->char('token_hash', 64)->unique();
            $table->float('temp_threshold')->default(45);
            $table->float('distance_threshold')->default(50);
            $table->boolean('motion_armed')->default(false);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->float('temperature');
            $table->float('distance_cm')->nullable();
            $table->timestamp('created_at');
            $table->index(['device_id', 'created_at']);
        });

        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10);          // fire | motion
            $table->float('value');
            $table->float('threshold');
            $table->string('status', 10)->default('active'); // active | safe | handled
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['device_id', 'type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
        Schema::dropIfExists('readings');
        Schema::dropIfExists('devices');
    }
};
