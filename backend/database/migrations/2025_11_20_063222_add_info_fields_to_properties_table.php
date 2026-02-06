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
        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'contract_status')) {
                $table->string('contract_status')->nullable()->after('status');
            }
            if (!Schema::hasColumn('properties', 'payment_status')) {
                $table->string('payment_status')->nullable()->after('contract_status');
            }
            if (!Schema::hasColumn('properties', 'safety_status')) {
                $table->string('safety_status')->nullable()->after('payment_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            if (Schema::hasColumn('properties', 'contract_status')) {
                $table->dropColumn('contract_status');
            }
            if (Schema::hasColumn('properties', 'payment_status')) {
                $table->dropColumn('payment_status');
            }
            if (Schema::hasColumn('properties', 'safety_status')) {
                $table->dropColumn('safety_status');
            }
        });
    }
};
