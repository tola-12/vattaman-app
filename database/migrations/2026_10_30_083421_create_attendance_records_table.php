<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('work_schedule_id')->nullable()->constrained('work_schedules')->nullOnDelete();
            $table->date('attendance_date');
            $table->enum('overall_status', ['PRESENT', 'LATE', 'INCOMPLETE', 'ABSENT', 'ADJUSTED', 'EXCUSED'])->default('PRESENT');
            $table->unsignedInteger('total_late_minutes')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'attendance_date']); // ការពារទិន្នន័យស្ទួនប្រចាំថ្ងៃ
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
