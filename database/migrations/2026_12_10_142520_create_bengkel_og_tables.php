<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Kendaraan (Motor & Mobil)
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('vehicle_type', ['motor', 'mobil'])->default('motor');
            $table->string('brand_model'); // Contoh: Honda Vario 150 / Toyota Avanza
            $table->string('plate_number'); // Contoh: BL 4821 JQ
            $table->integer('year')->nullable();
            $table->integer('current_odometer')->default(0);
            $table->integer('daily_km')->default(15); // Rata-rata jarak harian
            $table->string('specs_note')->nullable(); // Spek ban, kapasitas oli, dll
            $table->timestamps();
        });

        // 2. Tabel Master Standar Perawatan (Dikelola Admin)
        Schema::create('service_standards', function (Blueprint $table) {
            $table->id();
            $table->string('service_name_id'); // Bahasa Indonesia
            $table->string('service_name_en'); // English
            $table->enum('vehicle_type', ['motor', 'mobil', 'semua'])->default('semua');
            $table->string('interval_label_id'); // Contoh: 2.000–2.500 km / 2 bulan
            $table->string('interval_label_en');
            $table->integer('interval_km')->nullable(); // Acuan angka KM (misal 2500)
            $table->integer('interval_months')->nullable(); // Acuan angka bulan (misal 2)
            $table->text('notes_id')->nullable();
            $table->text('notes_en')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Pengingat Servis Aktif per Kendaraan
        Schema::create('vehicle_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('service_standard_id')->constrained('service_standards')->onDelete('cascade');
            $table->integer('last_service_km')->default(0);
            $table->date('last_service_date')->nullable();
            $table->integer('next_service_km')->nullable();
            $table->date('next_service_date')->nullable();
            $table->enum('status', ['aman', 'segera', 'jatuh_tempo'])->default('aman');
            $table->timestamps();
        });

        // 4. Tabel Riwayat Servis & Pengeluaran (Logbook)
        Schema::create('service_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('service_standard_id')->nullable()->constrained('service_standards')->onDelete('set null');
            $table->string('service_title');
            $table->date('service_date');
            $table->integer('odometer_at_service');
            $table->bigInteger('cost')->default(0); // Biaya dalam Rupiah
            $table->string('workshop_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Tabel Audit Log & Executive Broadcast (Panel CEO)
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('action');
            $table->string('target')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('executive_broadcasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('executive_broadcasts');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('service_logs');
        Schema::dropIfExists('vehicle_reminders');
        Schema::dropIfExists('service_standards');
        Schema::dropIfExists('vehicles');
    }
};