<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_record_id')->constrained('attendance_records')->cascadeOnDelete();
            $table->foreignId('adjusted_by_user_id')->constrained('users')->restrictOnDelete();
            $table->json('before_values'); // Snapshot ស្ថានភាពដើម
            $table->json('after_values');  // តម្លៃថ្មីបន្ទាប់ពីកែ
            $table->text('reason');        // មូលហេតុចាំបាច់
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_adjustments');
    }
};
