<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->foreignId('equipment_instance_id')
                ->nullable()
                ->after('equipment_id')
                ->constrained('equipment_instances')
                ->nullOnDelete();
            $table->index('equipment_instance_id');
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('equipment_instance_id');
        });
    }
};


