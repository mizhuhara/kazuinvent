<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Lokasi;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Peminjaman;
use App\Models\PeminjamanItem;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $roles = [
            'super-admin',
            'admin-inventaris',
            'petugas-gudang',
            'pimpinan',
            'user',
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role, 'guard_name' => 'web']);
        }

        // Create Super Admin
        $superAdmin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'superadmin@kazuinvent.test',
            'password' => Hash::make('password'),
            'phone'    => '081234567890',
            'is_active'=> true,
        ]);
        $superAdmin->assignRole('super-admin');

        // Create Admin Inventaris
        $admin = User::create([
            'name'     => 'Admin Inventaris',
            'email'    => 'admin@kazuinvent.test',
            'password' => Hash::make('password'),
            'phone'    => '081234567891',
            'is_active'=> true,
        ]);
        $admin->assignRole('admin-inventaris');

        // Create Petugas Gudang
        $petugas = User::create([
            'name'     => 'Petugas Gudang',
            'email'    => 'petugas@kazuinvent.test',
            'password' => Hash::make('password'),
            'phone'    => '081234567892',
            'is_active'=> true,
        ]);
        $petugas->assignRole('petugas-gudang');

        // Create Pimpinan
        $pimpinan = User::create([
            'name'     => 'Pimpinan',
            'email'    => 'pimpinan@kazuinvent.test',
            'password' => Hash::make('password'),
            'is_active'=> true,
        ]);
        $pimpinan->assignRole('pimpinan');

        // Create User/Peminjam
        $user = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'user@kazuinvent.test',
            'password' => Hash::make('password'),
            'phone'    => '081234567893',
            'is_active'=> true,
        ]);
        $user->assignRole('user');

        // Seed Kategoris
        $kategoris = [
            ['kode_kategori' => 'KAT-001', 'nama_kategori' => 'Elektronik', 'deskripsi' => 'Peralatan elektronik dan gadget'],
            ['kode_kategori' => 'KAT-002', 'nama_kategori' => 'Furnitur', 'deskripsi' => 'Meja, kursi, lemari, dan furnitur lainnya'],
            ['kode_kategori' => 'KAT-003', 'nama_kategori' => 'Alat Tulis Kantor', 'deskripsi' => 'Perlengkapan ATK'],
            ['kode_kategori' => 'KAT-004', 'nama_kategori' => 'Alat Kebersihan', 'deskripsi' => 'Peralatan dan perlengkapan kebersihan'],
            ['kode_kategori' => 'KAT-005', 'nama_kategori' => 'Kendaraan', 'deskripsi' => 'Kendaraan operasional kantor'],
        ];

        foreach ($kategoris as $kat) {
            Kategori::create($kat);
        }

        // Seed Suppliers
        $suppliers = [
            [
                'kode_supplier' => 'SUP-001',
                'nama_supplier' => 'PT Teknindo Utama',
                'alamat'        => 'Jl. Sudirman No. 45, Jakarta',
                'telepon'       => '021-5678901',
                'email'         => 'info@teknindo.co.id',
                'pic'           => 'Budi Riyanto',
            ],
            [
                'kode_supplier' => 'SUP-002',
                'nama_supplier' => 'CV Jaya Makmur',
                'alamat'        => 'Jl. Gatot Subroto No. 12, Bandung',
                'telepon'       => '022-4567890',
                'email'         => 'cv.jayamakmur@gmail.com',
                'pic'           => 'Siti Rahayu',
            ],
            [
                'kode_supplier' => 'SUP-003',
                'nama_supplier' => 'Toko Sumber Berkah',
                'alamat'        => 'Jl. Pemuda No. 78, Surabaya',
                'telepon'       => '031-3456789',
                'email'         => 'sumber.berkah@yahoo.com',
                'pic'           => 'Ahmad Fauzi',
            ],
        ];

        foreach ($suppliers as $sup) {
            Supplier::create($sup);
        }

        // Seed Lokasis
        $lokasis = [
            ['kode_lokasi' => 'LOK-001', 'nama_lokasi' => 'Gudang Utama', 'keterangan' => 'Gudang penyimpanan barang utama - Lantai 1'],
            ['kode_lokasi' => 'LOK-002', 'nama_lokasi' => 'Ruang Server', 'keterangan' => 'Ruangan peralatan IT dan server'],
            ['kode_lokasi' => 'LOK-003', 'nama_lokasi' => 'Ruang Rapat', 'keterangan' => 'Perlengkapan ruang rapat dan presentasi'],
            ['kode_lokasi' => 'LOK-004', 'nama_lokasi' => 'Kantin', 'keterangan' => 'Peralatan kantin dan dapur'],
            ['kode_lokasi' => 'LOK-005', 'nama_lokasi' => 'Ruang Arsip', 'keterangan' => 'Peralatan dan perlengkapan arsip dokumen'],
        ];

        foreach ($lokasis as $lok) {
            Lokasi::create($lok);
        }

        // Seed Barangs
        $barangs = [
            [
                'kode_barang'  => 'BRG-00001',
                'nama_barang'  => 'Laptop Dell Latitude 5420',
                'kategori_id'  => 1,
                'supplier_id'  => 1,
                'lokasi_id'    => 2,
                'merk'         => 'Dell',
                'spesifikasi'  => 'Intel Core i5-1135G7, RAM 8GB, SSD 256GB, 14"',
                'harga_beli'   => 8500000,
                'harga_jual'   => 9000000,
                'stok'         => 10,
                'stok_minimum' => 2,
                'kondisi'      => 'baik',
                'satuan'       => 'unit',
            ],
            [
                'kode_barang'  => 'BRG-00002',
                'nama_barang'  => 'Proyektor Epson EB-S41',
                'kategori_id'  => 1,
                'supplier_id'  => 1,
                'lokasi_id'    => 3,
                'merk'         => 'Epson',
                'spesifikasi'  => 'SVGA 800x600, 3300 Lumen',
                'harga_beli'   => 3200000,
                'harga_jual'   => 3500000,
                'stok'         => 5,
                'stok_minimum' => 1,
                'kondisi'      => 'baik',
                'satuan'       => 'unit',
            ],
            [
                'kode_barang'  => 'BRG-00003',
                'nama_barang'  => 'Kursi Ergonomis Chitose',
                'kategori_id'  => 2,
                'supplier_id'  => 2,
                'lokasi_id'    => 1,
                'merk'         => 'Chitose',
                'spesifikasi'  => 'High back, arm rest, lumbar support',
                'harga_beli'   => 1200000,
                'harga_jual'   => 1400000,
                'stok'         => 25,
                'stok_minimum' => 5,
                'kondisi'      => 'baik',
                'satuan'       => 'unit',
            ],
            [
                'kode_barang'  => 'BRG-00004',
                'nama_barang'  => 'Kertas HVS A4 80gr',
                'kategori_id'  => 3,
                'supplier_id'  => 3,
                'lokasi_id'    => 5,
                'merk'         => 'Sinar Dunia',
                'spesifikasi'  => 'A4, 80gsm, 500 lembar/rim',
                'harga_beli'   => 45000,
                'harga_jual'   => 50000,
                'stok'         => 100,
                'stok_minimum' => 20,
                'kondisi'      => 'baik',
                'satuan'       => 'rim',
            ],
            [
                'kode_barang'  => 'BRG-00005',
                'nama_barang'  => 'Printer HP LaserJet M1132',
                'kategori_id'  => 1,
                'supplier_id'  => 1,
                'lokasi_id'    => 1,
                'merk'         => 'HP',
                'spesifikasi'  => 'Laser monokrom, 18 ppm',
                'harga_beli'   => 1800000,
                'harga_jual'   => 2000000,
                'stok'         => 3,
                'stok_minimum' => 1,
                'kondisi'      => 'baik',
                'satuan'       => 'unit',
            ],
            [
                'kode_barang'  => 'BRG-00006',
                'nama_barang'  => 'Meja Kerja Staf',
                'kategori_id'  => 2,
                'supplier_id'  => 2,
                'lokasi_id'    => 1,
                'merk'         => 'Olympic',
                'spesifikasi'  => '120x60x75 cm, material kayu MDF',
                'harga_beli'   => 650000,
                'harga_jual'   => 750000,
                'stok'         => 15,
                'stok_minimum' => 3,
                'kondisi'      => 'baik',
                'satuan'       => 'unit',
            ],
            [
                'kode_barang'  => 'BRG-00007',
                'nama_barang'  => 'Whiteboard 120x80cm',
                'kategori_id'  => 3,
                'supplier_id'  => 3,
                'lokasi_id'    => 3,
                'merk'         => 'Eagle',
                'spesifikasi'  => 'Whiteboard magnetic 120x80cm, frame alumunium',
                'harga_beli'   => 350000,
                'harga_jual'   => 400000,
                'stok'         => 8,
                'stok_minimum' => 2,
                'kondisi'      => 'baik',
                'satuan'       => 'unit',
            ],
            [
                'kode_barang'  => 'BRG-00008',
                'nama_barang'  => 'UPS APC BX1100CI',
                'kategori_id'  => 1,
                'supplier_id'  => 1,
                'lokasi_id'    => 2,
                'merk'         => 'APC',
                'spesifikasi'  => '1100VA, 8 outlet',
                'harga_beli'   => 1100000,
                'harga_jual'   => 1250000,
                'stok'         => 4,
                'stok_minimum' => 1,
                'kondisi'      => 'baik',
                'satuan'       => 'unit',
            ],
        ];

        foreach ($barangs as $brg) {
            Barang::create($brg);
        }

        // Seed Barang Masuk (data 30 hari terakhir)
        $adminUser   = User::where('email', 'admin@kazuinvent.test')->first();
        $petugasUser = User::where('email', 'petugas@kazuinvent.test')->first();

        $barangMasuks = [
            ['barang_id' => 1, 'supplier_id' => 1, 'jumlah' => 5,  'harga_satuan' => 8500000, 'hari' => 28],
            ['barang_id' => 2, 'supplier_id' => 1, 'jumlah' => 3,  'harga_satuan' => 3200000, 'hari' => 20],
            ['barang_id' => 4, 'supplier_id' => 3, 'jumlah' => 50, 'harga_satuan' => 45000,   'hari' => 15],
            ['barang_id' => 5, 'supplier_id' => 1, 'jumlah' => 2,  'harga_satuan' => 1800000, 'hari' => 10],
            ['barang_id' => 3, 'supplier_id' => 2, 'jumlah' => 10, 'harga_satuan' => 1200000, 'hari' => 5],
            ['barang_id' => 6, 'supplier_id' => 2, 'jumlah' => 8,  'harga_satuan' => 650000,  'hari' => 3],
            ['barang_id' => 1, 'supplier_id' => 1, 'jumlah' => 2,  'harga_satuan' => 8700000, 'hari' => 1],
            ['barang_id' => 8, 'supplier_id' => 1, 'jumlah' => 3,  'harga_satuan' => 1100000, 'hari' => 0],
        ];

        foreach ($barangMasuks as $i => $bm) {
            \App\Models\BarangMasuk::create([
                'no_transaksi'  => 'BMK-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'barang_id'     => $bm['barang_id'],
                'supplier_id'   => $bm['supplier_id'],
                'user_id'       => ($i % 2 === 0) ? $adminUser->id : $petugasUser->id,
                'tanggal_masuk' => now()->subDays($bm['hari'])->format('Y-m-d'),
                'jumlah'        => $bm['jumlah'],
                'harga_satuan'  => $bm['harga_satuan'],
                'total_harga'   => $bm['jumlah'] * $bm['harga_satuan'],
                'keterangan'    => 'Pengadaan rutin barang inventaris',
            ]);
        }

        // Seed Barang Keluar
        $barangKeluars = [
            ['barang_id' => 3, 'jumlah' => 2,  'hari' => 25, 'keterangan' => 'Kebutuhan ruang kerja baru'],
            ['barang_id' => 4, 'jumlah' => 10, 'hari' => 18, 'keterangan' => 'Distribusi ATK ke divisi keuangan'],
            ['barang_id' => 2, 'jumlah' => 1,  'hari' => 12, 'keterangan' => 'Pinjam untuk presentasi external'],
            ['barang_id' => 6, 'jumlah' => 3,  'hari' => 7,  'keterangan' => 'Relokasi ke kantor cabang'],
            ['barang_id' => 4, 'jumlah' => 5,  'hari' => 2,  'keterangan' => 'Distribusi ATK ke divisi HRD'],
        ];

        foreach ($barangKeluars as $i => $bk) {
            \App\Models\BarangKeluar::create([
                'no_transaksi'   => 'BKL-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'barang_id'      => $bk['barang_id'],
                'user_id'        => $adminUser->id,
                'tanggal_keluar' => now()->subDays($bk['hari'])->format('Y-m-d'),
                'jumlah'         => $bk['jumlah'],
                'keterangan'     => $bk['keterangan'],
                'tujuan'         => 'Internal',
            ]);
            Barang::find($bk['barang_id'])?->decrement('stok', $bk['jumlah']);
        }

        // Seed Peminjaman
        $peminjamUser = User::where('email', 'user@kazuinvent.test')->first();
        $peminjamans = [
            ['no' => 'PJM-00001', 'status' => 'selesai',    'hari' => 20, 'barang_id' => 2, 'jumlah' => 1],
            ['no' => 'PJM-00002', 'status' => 'dipinjam',   'hari' => 10, 'barang_id' => 7, 'jumlah' => 2],
            ['no' => 'PJM-00003', 'status' => 'menunggu',   'hari' => 3,  'barang_id' => 1, 'jumlah' => 1],
            ['no' => 'PJM-00004', 'status' => 'ditolak',    'hari' => 1,  'barang_id' => 5, 'jumlah' => 1],
        ];

        foreach ($peminjamans as $pjm) {
            $peminjaman = \App\Models\Peminjaman::create([
                'no_peminjaman' => $pjm['no'],
                'user_id'       => $peminjamUser->id,
                'approved_by'   => in_array($pjm['status'], ['disetujui', 'dikembalikan', 'selesai']) ? $adminUser->id : null,
                'status'        => $pjm['status'],
                'keperluan'     => 'Keperluan pekerjaan',
            ]);

            \App\Models\PeminjamanItem::create([
                'peminjaman_id'          => $peminjaman->id,
                'barang_id'              => $pjm['barang_id'],
                'jumlah'                 => $pjm['jumlah'],
                'tanggal_pinjam'         => now()->subDays($pjm['hari'])->format('Y-m-d'),
                'tanggal_kembali'        => now()->subDays($pjm['hari'])->addDays(7)->format('Y-m-d'),
                'tanggal_kembali_aktual' => $pjm['status'] === 'dikembalikan' ? now()->subDays($pjm['hari'])->addDays(5)->format('Y-m-d') : null,
            ]);
        }

        // Seed Audit Logs
        $auditLogs = [
            ['event' => 'create', 'description' => 'Barang baru ditambahkan: Laptop Dell Latitude 5420 (BRG-00001)', 'jam' => 72],
            ['event' => 'create', 'description' => 'Barang masuk dicatat: BMK-00001 - 5 unit Laptop Dell', 'jam' => 60],
            ['event' => 'create', 'description' => 'Peminjaman baru dibuat: PJM-00001 oleh Budi Santoso', 'jam' => 48],
            ['event' => 'update', 'description' => 'Peminjaman PJM-00001 disetujui oleh Admin Inventaris', 'jam' => 36],
            ['event' => 'update', 'description' => 'Peminjaman PJM-00001 dikembalikan', 'jam' => 24],
            ['event' => 'create', 'description' => 'Barang masuk dicatat: BMK-00003 - 50 rim Kertas HVS A4', 'jam' => 12],
        ];

        foreach ($auditLogs as $log) {
            \App\Models\AuditLog::create([
                'user_id'     => $adminUser->id,
                'event'       => $log['event'],
                'description' => $log['description'],
                'created_at'  => now()->subHours($log['jam']),
                'updated_at'  => now()->subHours($log['jam']),
            ]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('');
        $this->command->info('Default accounts:');
        $this->command->info('  Super Admin    : superadmin@kazuinvent.test / password');
        $this->command->info('  Admin          : admin@kazuinvent.test / password');
        $this->command->info('  Petugas Gudang : petugas@kazuinvent.test / password');
        $this->command->info('  Pimpinan       : pimpinan@kazuinvent.test / password');
        $this->command->info('  User           : user@kazuinvent.test / password');
    }
}
