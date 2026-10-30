<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_schedule_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_schedule_id')->constrained('work_schedules')->cascadeOnDelete();
            $table->enum('session_type', ['MORNING', 'AFTERNOON']);
            $table->time('start_time');       // 08:00:00 / 14:00:00
            $table->time('end_time');         // 12:00:00 / 18:00:00
            $table->time('scan_start_time');  // 07:30:00 / 13:30:00 (Scan Window)
            $table->time('scan_end_time');    // 12:30:00 / 18:30:00
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_schedule_sessions');
    }
};
