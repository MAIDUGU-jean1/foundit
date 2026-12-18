<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('department')->nullable()->after('phone');
            $table->string('student_id', 60)->nullable()->after('department');
            $table->string('office')->nullable()->after('student_id');
            $table->string('role', 30)->default('USER')->index()->after('office');
            $table->boolean('is_active')->default(true)->index()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_active']);
            $table->dropColumn(['phone', 'department', 'student_id', 'office', 'role', 'is_active']);
        });
    }
};

