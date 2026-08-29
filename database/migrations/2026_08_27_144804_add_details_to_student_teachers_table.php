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
        Schema::table('teachers', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('employee_number', 30)->unique();

            $table->string('first_name', 50);
            $table->string('middle_name', 50)->nullable();
            $table->string('last_name', 50);

            $table->string('department', 100);
            $table->string('specialization', 100)->nullable();

            $table->enum('teacher_type', [
                'supervising_teacher',
                'cooperating_teacher'
            ]);

            $table->string('contact_number', 20)->nullable();

            $table->enum('availability_status', [
                'available',
                'unavailable'
            ])->default('unavailable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'user_id',
                'employee_number',
                'first_name',
                'middle_name',
                'last_name',
                'department',
                'specialization',
                'teacher_type',
                'contact_number',
                'availability_status'
            ]);
        });
    }
};