<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Remove the existing unique constraint
            $table->dropUnique(['email']);
            
            // Add composite unique constraint - email must be unique per class
            $table->unique(['email', 'school_class_id']);
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Drop the composite unique constraint
            $table->dropUnique(['email', 'school_class_id']);
            
            // Restore the original unique constraint
            $table->string('email')->unique()->change();
        });
    }
};