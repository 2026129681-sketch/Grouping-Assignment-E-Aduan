<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Adds matric/staff number, phone, faculty, role and technical unit to users
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('matric_no', 30)->unique()->after('id');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('faculty')->nullable()->after('phone');
            $table->string('role', 20)->default('student')->after('faculty'); // student | staff | admin
            $table->foreignId('unit_id')->nullable()->after('role')->constrained('units')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('unit_id');
            $table->dropUnique(['matric_no']);
            $table->dropColumn(['matric_no', 'phone', 'faculty', 'role']);
        });
    }
};
