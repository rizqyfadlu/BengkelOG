<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceStandard;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $standards = [
            ['Penggantian Oli Mesin', 'Engine Oil Change', 'semua', '2.500–5.000 km / 2-6 bulan', '2,500–5,000 km / 2-6 mos', 2500, 2, 'Oli sintetis lebih awet; pemakaian macet/berat wajib lebih cepat.', 'Synthetic oil lasts longer; heavy traffic requires shorter intervals.'],
            ['Saringan Oli', 'Oil Filter', 'semua', 'Setiap 2x ganti oli', 'Every 2nd oil change', 5000, 4, 'Ganti rutin agar kotoran tidak menyumbat sirkulasi oli mesin.', 'Replace regularly to prevent debris from clogging oil circulation.'],
            ['Oli Gardan / Transmisi', 'Gear / Transmission Oil', 'semua', '5.000–20.000 km', '5,000–20,000 km', 5000, 6, 'Wajib untuk motor matic (5.000 km) & mobil matic/manual (20.000 km).', 'Essential for scooters (5,000 km) & cars (20,000 km).'],
            ['Saringan Udara', 'Air Filter', 'semua', '10.000–15.000 km / 12 bulan', '10,000–15,000 km / 12 mos', 12000, 12, 'Di jalan berdebu atau berpasir, bersihkan dan ganti lebih cepat.', 'In dusty roads, clean and replace more frequently.'],
            ['Minyak Rem', 'Brake Fluid', 'semua', '2 tahun (24 bulan)', '2 years (24 months)', 20000, 24, 'Minyak rem menyerap kelembapan seiring waktu meski jarang dipakai.', 'Brake fluid absorbs moisture over time even when rarely driven.'],
            ['Kampas Rem', 'Brake Pads', 'semua', '10.000 km', '10,000 km', 10000, 12, 'Interval pemeriksaan rutin; penggantian tergantung gaya pengereman.', 'Inspection interval; replacement depends on braking habits.'],
            ['Sabuk / V-Belt / Timing Belt', 'V-Belt / Timing Belt', 'semua', '25.000–40.000 km', '25,000–40,000 km', 25000, 24, 'Sabuk yang putus dapat merusak mesin; ikuti panduan pabrikan.', 'A snapped belt can damage the engine; follow manual strictly.'],
            ['Cairan Pendingin (Radiator)', 'Engine Coolant', 'semua', '2–3 tahun / 20.000 km', '2–3 years / 20,000 km', 20000, 24, 'Periksa ketinggian air radiator saat kondisi mesin dingin.', 'Check coolant level only when the engine is cold.'],
            ['Ban - Rotasi & Balancing', 'Tire Rotation & Balancing', 'mobil', '8.000–10.000 km', '8,000–10,000 km', 10000, 6, 'Meratakan keausan ban & dilakukan jika setir terasa bergetar.', 'Evens out tire wear; also perform if steering wheel vibrates.'],
            ['Ban - Cek Tekanan Angin', 'Tire Pressure Check', 'semua', 'Setiap 2 minggu', 'Every 2 weeks', 500, 1, 'Cek saat ban dingin sesuai tekanan PSI rekomendasi pabrikan.', 'Check when tires are cold according to manufacturer PSI specs.'],
            ['Aki / Battery', 'Battery', 'semua', '2–4 tahun', '2–4 years', 30000, 24, 'Starter terasa berat atau lampu meredup adalah tanda awal aki lemah.', 'Slow engine cranking or dim lights indicate early battery wear.'],
            ['Pajak Tahunan STNK', 'Annual Vehicle Tax (STNK)', 'semua', '12 bulan', '12 months', null, 12, 'Siapkan KTP, STNK asli, dan BPKB/fotokopi sebelum jatuh tempo.', 'Prepare ID, original STNK, and vehicle documents before due date.'],
        ];

        foreach ($standards as $s) {
            ServiceStandard::create([
                'service_name_id' => $s[0],
                'service_name_en' => $s[1],
                'vehicle_type' => $s[2],
                'interval_label_id' => $s[3],
                'interval_label_en' => $s[4],
                'interval_km' => $s[5],
                'interval_months' => $s[6],
                'notes_id' => $s[7],
                'notes_en' => $s[8],
            ]);
        }
    }
}