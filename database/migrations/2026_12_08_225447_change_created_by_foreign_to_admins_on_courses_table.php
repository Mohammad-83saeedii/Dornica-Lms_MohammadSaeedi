<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * سازنده‌ی دوره حالا یک مدیر است (جدول admins)، نه کاربر.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        // مقدارهایی که در جدول admins وجود ندارند (مثلاً شناسه‌ی قدیمی کاربران) خالی می‌شوند
        DB::table('courses')
            ->whereNotNull('created_by')
            ->whereNotIn('created_by', DB::table('admins')->select('id'))
            ->update(['created_by' => null]);

        Schema::table('courses', function (Blueprint $table) {
            $table->foreign('created_by')
                ->references('id')
                ->on('admins')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        DB::table('courses')
            ->whereNotNull('created_by')
            ->whereNotIn('created_by', DB::table('users')->select('id'))
            ->update(['created_by' => null]);

        Schema::table('courses', function (Blueprint $table) {
            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }
};
