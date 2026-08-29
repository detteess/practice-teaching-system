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
        Schema::table('student_teachers', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('student_number', 30)->unique();

            $table->string('first_name', 50);
            $table->string('middle_name', 50)->nullable();
            $table->string('last_name', 50);

            $table->string('program', 100);
            $table->string('major', 100)->nullable();

            $table->string('year_level', 20);

            $table->string('contact_number', 20)->nullable();

            $table->enum('status', [
                'active',
                'inactive',
                'completed'
            ])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_teachers', function (Blueprint $table) {
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'user_id',
                'student_number',
                'first_name',
                'middle_name',
                'last_name',
                'program',
                'major',
                'year_level',
                'contact_number',
                'status'
            ]);
        });
    }
};