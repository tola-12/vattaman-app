<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            if (! Schema::hasIndex('attendance_records', 'attendance_records_attendance_date_index')) {
                $table->index('attendance_date');
            }
            if (! Schema::hasIndex('attendance_records', 'attendance_records_overall_status_index')) {
                $table->index('overall_status');
            }
            if (! Schema::hasIndex('attendance_records', 'attendance_records_attendance_date_overall_status_index')) {
                $table->index(['attendance_date', 'overall_status']);
            }
        });

        Schema::table('attendance_sessions', function (Blueprint $table) {
            if (! Schema::hasIndex('attendance_sessions', 'attendance_sessions_session_status_index')) {
                $table->index('session_status');
            }
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            if (! Schema::hasIndex('leave_requests', 'leave_requests_status_index')) {
                $table->index('status');
            }
        });

        Schema::table('tasks', function (Blueprint $table) {
            if (! Schema::hasIndex('tasks', 'tasks_due_date_index')) {
                $table->index('due_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasIndex('tasks', 'tasks_due_date_index')) {
                $table->dropIndex(['due_date']);
            }
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            if (Schema::hasIndex('leave_requests', 'leave_requests_status_index')) {
                $table->dropIndex(['status']);
            }
        });

        Schema::table('attendance_sessions', function (Blueprint $table) {
            if (Schema::hasIndex('attendance_sessions', 'attendance_sessions_session_status_index')) {
                $table->dropIndex(['session_status']);
            }
        });

        Schema::table('attendance_records', function (Blueprint $table) {
            if (Schema::hasIndex('attendance_records', 'attendance_records_attendance_date_overall_status_index')) {
                $table->dropIndex(['attendance_date', 'overall_status']);
            }
            if (Schema::hasIndex('attendance_records', 'attendance_records_overall_status_index')) {
                $table->dropIndex(['overall_status']);
            }
            if (Schema::hasIndex('attendance_records', 'attendance_records_attendance_date_index')) {
                $table->dropIndex(['attendance_date']);
            }
        });
    }
};
