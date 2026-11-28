<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Inquiry::create([
            'name' => 'Budi Santoso',
            'company' => 'PT Maju Bersama Logistik',
            'whatsapp' => '+6285854543488',
            'service' => 'Inventory & Warehouse Management',
            'budget' => '1 - 3 Months',
            'message' => 'Kami membutuhkan sistem sinkronisasi stok multi-gudang untuk cabang Surabaya, Semarang, dan Jakarta dengan fitur scan barcode dan laporan otomatis harian.',
            'locale' => 'id',
            'status' => 'new',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        ]);

        Inquiry::create([
            'name' => 'Hendrawan Pratama',
            'company' => 'CV Karya Manufaktur Abadi',
            'whatsapp' => '+6281234567890',
            'service' => 'Production Management Systems',
            'budget' => 'Enterprise Architecture (3+ Months)',
            'message' => 'Sistem monitoring SPK (Surat Perintah Kerja) dan pelacakan pemakaian material di 3 lini pabrik.',
            'locale' => 'id',
            'status' => 'contacted',
            'notes' => 'Sudah dikontak via WA, sedang menjadwalkan zoom demo hari Selasa.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        ]);
    }
}
