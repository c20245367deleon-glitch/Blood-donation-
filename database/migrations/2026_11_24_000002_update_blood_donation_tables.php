<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('phlebotomists', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('license_number')->unique()->after('name');
            $table->string('phone', 50)->nullable()->after('license_number');
            $table->string('email')->nullable()->after('phone');
        });

        Schema::table('donors', function (Blueprint $table) {
            $table->string('email')->nullable()->after('blood_type');
            $table->string('phone', 50)->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('donors', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone']);
        });

        Schema::table('phlebotomists', function (Blueprint $table) {
            $table->dropUnique(['license_number']);
            $table->dropColumn(['name', 'license_number', 'phone', 'email']);
        });
    }
};
