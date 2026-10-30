<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE attendance_records MODIFY COLUMN overall_status ENUM('PRESENT','LATE','INCOMPLETE','ABSENT','ADJUSTED','EXCUSED') DEFAULT 'PRESENT'");
        }

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('leave_type', ['SICK', 'ANNUAL', 'PERSONAL', 'OTHER'])->default('PERSONAL');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('session_type', ['FULL_DAY', 'MORNING', 'AFTERNOON'])->default('FULL_DAY');
            $table->text('reason');
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->foreignId('action_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('action_reason')->nullable();
            $table->timestamp('action_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
