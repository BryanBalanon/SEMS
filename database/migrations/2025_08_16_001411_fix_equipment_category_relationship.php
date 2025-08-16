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
        Schema::table('equipment', function (Blueprint $table) {
            // Check if the column exists and rename it if needed
            if (Schema::hasColumn('equipment', 'equipment_category_id')) {
                $table->renameColumn('equipment_category_id', 'category_id');
            }
            
            // If category_id doesn't exist, create it
            if (!Schema::hasColumn('equipment', 'category_id')) {
                $table->foreignId('category_id')->constrained('equipment_categories')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            if (Schema::hasColumn('equipment', 'category_id')) {
                $table->renameColumn('category_id', 'equipment_category_id');
            }
        });
    }
};
