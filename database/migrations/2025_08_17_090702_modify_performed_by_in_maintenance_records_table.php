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
        Schema::table('maintenance_records', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['performed_by']);
            
            // Change the column type from foreign key to string
            $table->string('performed_by', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            // Change back to foreign key
            $table->foreignId('performed_by')->constrained('users')->onDelete('cascade')->change();
        });
    }
};
