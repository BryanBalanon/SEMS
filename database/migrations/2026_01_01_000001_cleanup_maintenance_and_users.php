<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Maintenance records: drop obsolete columns
        Schema::table('maintenance_records', function (Blueprint $table) {
            if (Schema::hasColumn('maintenance_records', 'cost')) {
                $table->dropColumn('cost');
            }
            if (Schema::hasColumn('maintenance_records', 'proof_document')) {
                $table->dropColumn('proof_document');
            }
            if (Schema::hasColumn('maintenance_records', 'next_maintenance_date')) {
                $table->dropColumn('next_maintenance_date');
            }
        });

        // Users: add first_name and last_name (nullable)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name')->nullable()->after('first_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_records', 'cost')) {
                $table->decimal('cost', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('maintenance_records', 'proof_document')) {
                $table->string('proof_document')->nullable();
            }
            if (!Schema::hasColumn('maintenance_records', 'next_maintenance_date')) {
                $table->date('next_maintenance_date')->nullable();
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'first_name')) {
                $table->dropColumn('first_name');
            }
            if (Schema::hasColumn('users', 'last_name')) {
                $table->dropColumn('last_name');
            }
        });
    }
};


