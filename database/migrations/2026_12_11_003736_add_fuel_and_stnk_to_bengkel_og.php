<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->date('stnk_due_date')->nullable()->after('year');
            $table->date('plate_due_date')->nullable()->after('stnk_due_date');
        });

        Schema::create('fuel_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->date('fill_date');
            $table->integer('odometer');
            $table->decimal('liters', 8, 2);
            $table->bigInteger('total_price');
            $table->string('fuel_type')->default('Pertalite');
            $table->boolean('is_full_tank')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_logs');
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['stnk_due_date', 'plate_due_date']);
        });
    }
};