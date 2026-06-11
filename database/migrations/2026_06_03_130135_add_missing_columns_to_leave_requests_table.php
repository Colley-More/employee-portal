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
        if (!Schema::hasColumn('leave_requests', 'start_date')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->date('start_date')->after('user_id');
            });
        }

        if (!Schema::hasColumn('leave_requests', 'end_date')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->date('end_date')->after('start_date');
            });
        }

        if (!Schema::hasColumn('leave_requests', 'status')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('end_date');
            });
        }

        if (!Schema::hasColumn('leave_requests', 'reason')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->text('reason')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date', 'reason', 'status']);
        });
    }
};
