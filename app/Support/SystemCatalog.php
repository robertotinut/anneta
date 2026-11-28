<?php

namespace App\Support;

class SystemCatalog
{
    /**
     * Get the curated list of enterprise software systems ready for client preview.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'stockora' => [
                'id' => 'stockora',
                'name' => 'Stockora & InventPro',
                'category' => 'inventory',
                'category_label_id' => 'Manajemen Pergudangan & Stok',
                'category_label_en' => 'Inventory & Multi-Warehouse',
                'tagline_id' => 'Sistem Inventaris Multi-Gudang dengan Barcode & Audit Trail',
                'tagline_en' => 'Multi-Warehouse Inventory with Barcode & Audit Trail',
                'description_id' => 'Platform manajemen stok multi-lokasi yang mendukung penataan rak (bin location), barcode scanner, pergerakan transfer antar-gudang, peringatan stok minimum, dan rekonsiliasi stock opname otomatis.',
                'description_en' => 'Multi-location inventory tracking featuring bin locations, automated barcode generation & scanning, multi-warehouse transfer orders, and cycle count reconciliation.',
                'features_id' => [
                    'Multi-Warehouse & Bin Rack Tracking',
                    'Barcode Generator & Scanner Terintegrasi',
                    'Alur Transfer Stok & Surat Jalan',
                    'Audit Trail & Pencatatan Log Aktivitas Lengkap',
                    'Saran Harga Otomatis & Analisis Nilai Persediaan',
                ],
                'features_en' => [
                    'Multi-Warehouse & Bin Rack Management',
                    'Integrated Barcode Generation & Scanning',
                    'Internal Stock Transfer & Delivery Orders',
                    'Comprehensive Activity Logs & Audit Trail',
                    'Stock Valuation & Reorder Thresholds',
                ],
                'kpis' => [
                    ['label_id' => 'Total SKU Aktif', 'label_en' => 'Active SKUs', 'val' => '24,580'],
                    ['label_id' => 'Akurasi Stok Fisik', 'label_en' => 'Stock Accuracy', 'val' => '99.4%'],
                    ['label_id' => 'Gudang Terhubung', 'label_en' => 'Connected Warehouses', 'val' => '4 Hub'],
                ],
                'badge' => 'Logistics & Supply Chain',
            ],

            'purchasely' => [
                'id' => 'purchasely',
                'name' => 'Purchasely Enterprise',
                'category' => 'purchasing',
                'category_label_id' => 'Pengadaan & Purchasing',
                'category_label_en' => 'Procurement & Purchasing',
                'tagline_id' => 'Sistem Pengadaan, Approval Berjenjang & Portal Vendor',
                'tagline_en' => 'Procurement Lifecycle, Approval Matrices & Vendor Portal',
                'description_id' => 'Otomasi seluruh siklus pengadaan barang dan jasa: mulai dari pengajuan beli (PR), RFQ penawaran vendor, matriks persetujuan berjenjang sesuai anggaran, penerimaan barang (GRN), hingga verifikasi invoice.',
                'description_en' => 'Streamline the full procurement lifecycle: purchase requisitions (PR), multi-tier approval hierarchies, RFQ quotation comparisons, goods receipts (GRN), and 3-way invoice matching.',
                'features_id' => [
                    'Pengajuan Beli (Purchase Requisition) & Approval Matrix',
                    'Perbandingan Penawaran Harga Vendor (RFQ & Quotations)',
                    'Penerbitan PO & Pelacakan Status Pengiriman Vendor',
                    'Pencatatan Penerimaan Barang (Goods Receipt / GRN)',
                    'Kontrol Alokasi Anggaran per Departemen',
                ],
                'features_en' => [
                    'Purchase Requisitions & Multi-Level Approval Matrices',
                    'Vendor RFQ & Price Quotation Comparison',
                    'PO Issuance & Vendor Fulfillment Tracking',
                    'Goods Receipt Notes (GRN) & Return to Vendor',
                    'Departmental Budget & Chart of Accounts Controls',
                ],
                'kpis' => [
                    ['label_id' => 'PO Berjalan Bulan Ini', 'label_en' => 'Active POs This Month', 'val' => '42 Orders'],
                    ['label_id' => 'Efisiensi Waktu Approval', 'label_en' => 'Approval Speed', 'val' => '< 2 Jam'],
                    ['label_id' => 'Kesesuaian Anggaran', 'label_en' => 'Budget Compliance', 'val' => '100%'],
                ],
                'badge' => 'Procurement Suite',
            ],

            'smarthr' => [
                'id' => 'smarthr',
                'name' => 'SmartHR Enterprise',
                'category' => 'hr',
                'category_label_id' => 'SDM, Presensi & Payroll',
                'category_label_en' => 'HR, Attendance & Payroll',
                'tagline_id' => 'Manajemen Karyawan, Presensi Geofencing & Payroll Otomatis',
                'tagline_en' => 'Employee Records, Geofence Attendance & Automated Payroll',
                'description_id' => 'Sistem pengelolaan sumber daya manusia lengkap: database karyawan, absensi digital (QR / Geofencing), persetujuan cuti & lembur, rekrutmen pipeline, hingga kalkulasi slip gaji (payroll) otomatis.',
                'description_en' => 'End-to-end human capital management: digital employee profiles, QR & geofenced mobile attendance, shift planning, leave workflows, and automated payroll with payslip distribution.',
                'features_id' => [
                    'Database Karyawan & Dokumen Kontrak Digital',
                    'Presensi QR & Geolocation dengan Validasi Wajah',
                    'Alur Pengajuan Cuti, Izin & Lembur Karyawan',
                    'Kalkulasi Payroll Otomatis, Tunjangan & Potongan BPJS',
                    'Manajemen Pelamar & Pipeline Rekrutmen',
                ],
                'features_en' => [
                    'Digital Employee Dossiers & Contract Records',
                    'QR & Geofenced Mobile Attendance Scanner',
                    'Self-Service Leave, Shift & Overtime Approvals',
                    'Automated Payroll Calculation & Payslip Export',
                    'Applicant Tracking & Onboarding Pipelines',
                ],
                'kpis' => [
                    ['label_id' => 'Karyawan Aktif Terkelola', 'label_en' => 'Employees Managed', 'val' => '180+ Staf'],
                    ['label_id' => 'Waktu Proses Payroll', 'label_en' => 'Payroll Processing', 'val' => '15 Menit'],
                    ['label_id' => 'Akurasi Rekap Absensi', 'label_en' => 'Attendance Accuracy', 'val' => '99.8%'],
                ],
                'badge' => 'Human Capital System',
            ],

            'apotekpro' => [
                'id' => 'apotekpro',
                'name' => 'ApotekPro Medical',
                'category' => 'retail',
                'category_label_id' => 'Farmasi, Obat & Kasir Medis',
                'category_label_en' => 'Pharmacy & Medicine Inventory',
                'tagline_id' => 'Sistem Farmasi dengan Pelacakan Batch, Kadaluarsa & Resep',
                'tagline_en' => 'Pharmacy Operations with Batch, Expiry & Prescription Tracking',
                'description_id' => 'Solusi khusus operasional apotek dan klinik: pelacakan stok obat per nomor batch dan tanggal kadaluarsa (FIFO/FEFO), manajemen resep dokter, pembelian ke distributor PBF, dan kasir penjualan.',
                'description_en' => 'Purpose-built software for pharmacies and clinics: batch and expiry tracking (FEFO/FIFO), prescription compounding, supplier purchasing from authorized distributors, and POS billing.',
                'features_id' => [
                    'Pelacakan No. Batch & Peringatan Dini Obat Kadaluarsa',
                    'Manajemen Resep Dokter & Obat Racikan',
                    'Sistem Kasir Penjualan Cepat dengan Diskon & Pajak',
                    'Pembelian ke PBF / Distributor Obat Berizin',
                    'Laporan Penjualan & Laporan Psikotropika/Narkotika',
                ],
                'features_en' => [
                    'Batch Number & Early Expiry Warning (FEFO/FIFO)',
                    'Doctor Prescription & Compound Medication Handling',
                    'Rapid POS Checkout with Unit Conversions',
                    'Supplier Purchasing from Licensed Distributors',
                    'Regulatory Compliance & Controlled Substance Reporting',
                ],
                'kpis' => [
                    ['label_id' => 'Item Obat Terdata', 'label_en' => 'Medicines Monitored', 'val' => '3,200 SKU'],
                    ['label_id' => 'Pencegahan Obat Expired', 'label_en' => 'Expiry Risk Reduction', 'val' => '100%'],
                    ['label_id' => 'Kecepatan Transaksi Kasir', 'label_en' => 'Checkout Speed', 'val' => '< 15 Detik'],
                ],
                'badge' => 'Healthcare & Pharmacy',
            ],

            'sikasirpro' => [
                'id' => 'sikasirpro',
                'name' => 'SiKasirPro Retail Suite',
                'category' => 'retail',
                'category_label_id' => 'Kasir Retail & Multi-Outlet',
                'category_label_en' => 'Point of Sales & Retail POS',
                'tagline_id' => 'Sistem Kasir Penjualan Terpadu dengan Sinkronisasi Cabang',
                'tagline_en' => 'Multi-Outlet Point of Sales with Centralized Inventory Sync',
                'description_id' => 'Aplikasi POS modern untuk jaringan toko retail dan outlet: transaksi kasir cepat, cetak struk nota, sinkronisasi stok realtime antar-cabang, laporan laba kotor per shift, dan manajemen pelanggan.',
                'description_en' => 'Modern retail POS for multi-outlet operations: fast touch/barcode billing, receipt printing, multi-store stock sync, cash shift reconciliation, and customer loyalty management.',
                'features_id' => [
                    'Kasir Cepat dengan Dukungan Barcode & Thermal Printer',
                    'Sinkronisasi Stok Realtime Antar-Cabang Outlet',
                    'Rekap Kas Kasir per Shift & Buka-Tutup Kasir',
                    'Laporan Laba/Rugi Bersih & Item Terlaris (Fast-Moving)',
                    'Manajemen Retur Penjualan & Diskon Promosi',
                ],
                'features_en' => [
                    'Barcode & Thermal Printer POS Checkout',
                    'Real-Time Multi-Outlet Stock Synchronization',
                    'Cash Shift Reconciliation & Float Management',
                    'Profit/Loss Margin & Top-Selling Product Analytics',
                    'Sales Return Workflows & Customer Promotional Tiers',
                ],
                'kpis' => [
                    ['label_id' => 'Waktu Transaksi Struk', 'label_en' => 'Receipt Print Time', 'val' => '3 Detik'],
                    ['label_id' => 'Sinkronisasi Stok Cabang', 'label_en' => 'Branch Stock Sync', 'val' => 'Real-time'],
                    ['label_id' => 'Rekap Selisih Kasir', 'label_en' => 'Cash Reconciliation', 'val' => '0% Selisih'],
                ],
                'badge' => 'Retail & Multi-Branch POS',
            ],

            'venuekita' => [
                'id' => 'venuekita',
                'name' => 'VenueKita Booking Engine',
                'category' => 'facility',
                'category_label_id' => 'Reservasi & Booking Fasilitas',
                'category_label_en' => 'Venue & Facility Scheduling',
                'tagline_id' => 'Manajemen Jadwal Lapangan, Booking Online & Okupansi',
                'tagline_en' => 'Court Scheduling, Public Slot Booking & Occupancy Analytics',
                'description_id' => 'Sistem pengelolaan fasilitas olahraga dan venue: kalender jadwal lapangan per jam, pemesanan slot publik realtime, pemblokiran jadwal maintenance, pencatatan pembayaran DP, dan statistik okupansi.',
                'description_en' => 'Complete scheduling platform for sports courts and venues: hourly availability calendar, real-time public reservation engine, maintenance slot blocking, deposit tracking, and occupancy analytics.',
                'features_id' => [
                    'Kalender Jadwal Interaktif per Lapangan / Ruangan',
                    'Portal Booking Online Mandiri untuk Pengunjung',
                    'Blokir Jadwal Fleksibel untuk Turnamen / Maintenance',
                    'Pencatatan DP, Pelunasan & Cetak Bukti Booking',
                    'Analisis Tingkat Okupansi & Jam Sibuk Lapangan',
                ],
                'features_en' => [
                    'Interactive Multi-Court Hourly Schedule Calendar',
                    'Public Self-Service Booking & Slot Lock Portal',
                    'Slot Blocking for Maintenance & Tournaments',
                    'Deposit & Settlement Payment Tracking',
                    'Peak-Hour & Court Occupancy Rate Analytics',
                ],
                'kpis' => [
                    ['label_id' => 'Pencegahan Double Booking', 'label_en' => 'Double-Booking Prevention', 'val' => '100%'],
                    ['label_id' => 'Kenaikan Utilisasi Slot', 'label_en' => 'Slot Utilization Boost', 'val' => '+35%'],
                    ['label_id' => 'Waktu Reservasi Mandiri', 'label_en' => 'Booking Time', 'val' => '< 1 Menit'],
                ],
                'badge' => 'Facility & Booking',
            ],
        ];
    }

    /**
     * Get systems filtered by category.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function byCategory(string $category): array
    {
        if ($category === 'all' || empty($category)) {
            return self::all();
        }

        return array_filter(self::all(), fn ($item) => $item['category'] === $category);
    }
}
