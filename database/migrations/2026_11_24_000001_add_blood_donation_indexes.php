<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donors', function (Blueprint $table) {
            $table->index('blood_type');
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->index('drive_date');
            $table->index('status');
        });

        Schema::table('donation_logs', function (Blueprint $table) {
            $table->index('donor_id');
            $table->index('donation_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('donation_logs', function (Blueprint $table) {
            $table->dropIndex(['donor_id']);
            $table->dropIndex(['donation_date']);
            $table->dropIndex(['status']);
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropIndex(['drive_date']);
            $table->dropIndex(['status']);
        });

        Schema::table('donors', function (Blueprint $table) {
            $table->dropIndex(['blood_type']);
        });
    }
};
