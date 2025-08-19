<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            if (Schema::hasColumn('equipment', 'serial_number')) {
                $table->dropColumn('serial_number');
            }
            if (Schema::hasColumn('equipment', 'purchase_price')) {
                $table->dropColumn('purchase_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            if (!Schema::hasColumn('equipment', 'serial_number')) {
                $table->string('serial_number')->nullable()->after('model');
            }
            if (!Schema::hasColumn('equipment', 'purchase_price')) {
                $table->decimal('purchase_price', 10, 2)->nullable()->after('location');
            }
        });
    }
};


