<?php

namespace Database\Seeders;

use App\Enums\KondisiBuku;
use App\Enums\StatusSiswa;
use App\Enums\StatusPeminjaman;
use App\Enums\UserRole;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. ADMIN
        // =============================================
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email'        => 'admin@perpustakaan.com',
                'password'     => Hash::make('password'),
                'role'         => UserRole::Admin,
                'nama_lengkap' => 'Administrator',
                'telepon'      => '081234567890',
                'alamat'       => 'Jl. Sekolah No. 1, Purwokerto',
            ]
        );

        // =============================================
        // 2. KATEGORI
        // =============================================
        $kategoris = ['Fiksi', 'Non-Fiksi', 'Sains', 'Sejarah', 'Teknologi', 'Sastra', 'Agama', 'Biografi'];
        foreach ($kategoris as $nama) {
            Kategori::firstOrCreate(
                ['nama_kategori' => $nama],
                ['deskripsi' => "Koleksi buku kategori {$nama}"]
            );
        }

        // =============================================
        // 3. BUKU (12 buku dengan stok bervariasi)
        // =============================================
        $bukuData = [
            ['BK-001', 'Laskar Pelangi',          'Andrea Hirata',         'Bentang Pustaka', 2005, 'Fiksi',      '978-979-1227-00-1', 529, 8,  'A1'],
            ['BK-002', 'Bumi Manusia',             'Pramoedya Ananta Toer', 'Hasta Mitra',     1980, 'Sastra',     '978-979-407-313-3', 535, 5,  'A2'],
            ['BK-003', 'Sapiens',                  'Yuval Noah Harari',     'KPG',             2011, 'Sejarah',    '978-602-424-430-5', 443, 6,  'B1'],
            ['BK-004', 'Clean Code',               'Robert C. Martin',      'Prentice Hall',   2008, 'Teknologi',  '978-0-13-235088-4', 431, 4,  'C1'],
            ['BK-005', 'Atomic Habits',            'James Clear',           'Penguin',         2018, 'Non-Fiksi',  '978-0-7352-1129-2', 320, 10, 'B2'],
            ['BK-006', 'Harry Potter',             'J.K. Rowling',          'Gramedia',        1997, 'Fiksi',      '978-979-22-0951-1', 309, 7,  'A3'],
            ['BK-007', 'Fisika Dasar',             'Halliday',              'Erlangga',        2010, 'Sains',      '978-979-099-123-4', 800, 3,  'D1'],
            ['BK-008', 'Biografi Soekarno',        'Cindy Adams',           'Gunung Agung',    1966, 'Biografi',   null,                400, 3,  'E1'],
            ['BK-009', 'Pemrograman Web Dasar',    'Budi Raharjo',          'Informatika',     2020, 'Teknologi',  '978-602-1514-23-1', 350, 5,  'C2'],
            ['BK-010', 'Akuntansi Dasar',          'Soemarso S.R.',         'Salemba Empat',   2018, 'Non-Fiksi',  '978-979-061-234-5', 420, 6,  'B3'],
            ['BK-011', 'Desain Grafis Modern',     'Andi Sunyoto',          'Andi Publisher',  2019, 'Teknologi',  '978-979-29-5678-2', 280, 4,  'C3'],
            ['BK-012', 'Jaringan Komputer',        'Forouzan',              'McGraw-Hill',     2017, 'Teknologi',  '978-0-07-338314-5', 890, 3,  'C4'],
        ];

        foreach ($bukuData as [$kode, $judul, $penulis, $penerbit, $tahun, $kategori, $isbn, $halaman, $stok, $rak]) {
            Buku::firstOrCreate(
                ['kode_buku' => $kode],
                compact('judul', 'penulis', 'penerbit', 'kategori', 'isbn', 'stok') + [
                    'tahun_terbit'   => $tahun,
                    'jumlah_halaman' => $halaman,
                    'lokasi_rak'     => $rak,
                ]
            );
        }

        // =============================================
        // 4. PENGATURAN DEFAULT
        // =============================================
        $pengaturans = [
            ['denda_per_hari',      '1000',  'Denda keterlambatan per hari (Rp)'],
            ['denda_flat',          '5000',  'Denda flat saat terlambat (Rp), dikenakan sekali'],
            ['denda_rusak',         '10000', 'Denda tambahan jika buku rusak (Rp)'],
            ['denda_hilang',        '50000', 'Denda tambahan jika buku hilang (Rp)'],
            ['maks_hari_pinjam',    '7',     'Maksimal hari peminjaman'],
            ['maks_buku_per_siswa', '3',     'Maksimal buku dipinjam per siswa'],
        ];
        foreach ($pengaturans as [$kunci, $nilai, $deskripsi]) {
            \App\Models\Pengaturan::firstOrCreate(
                ['kunci' => $kunci],
                ['nilai' => $nilai, 'deskripsi' => $deskripsi]
            );
        }

        // =============================================
        // 5. SISWA (10 siswa, berbagai jurusan & status)
        // =============================================
        $siswaData = [
            // [username, email, nama, nis, kelas, jurusan, tgl_lahir, status_siswa]
            ['siswa1',  'siswa1@sekolah.com',  'Budi Santoso',       '2024001', 'X PPLG 1',      'PPLG',      '2007-05-10', 'aktif'],
            ['siswa2',  'siswa2@sekolah.com',  'Siti Rahayu',        '2024002', 'X AKL 1',       'AKL',       '2007-08-15', 'aktif'],
            ['siswa3',  'siswa3@sekolah.com',  'Ahmad Fauzi',        '2024003', 'XI PPLG 1',     'PPLG',      '2006-03-20', 'aktif'],
            ['siswa4',  'siswa4@sekolah.com',  'Dewi Lestari',       '2024004', 'XI Pemasaran 1','Pemasaran', '2006-11-25', 'aktif'],
            ['siswa5',  'siswa5@sekolah.com',  'Rizky Pratama',      '2024005', 'XII TJKT 1',    'TJKT',      '2005-07-12', 'aktif'],
            ['siswa6',  'siswa6@sekolah.com',  'Anisa Putri',        '2024006', 'X DKV 1',       'DKV',       '2007-02-28', 'aktif'],
            ['siswa7',  'siswa7@sekolah.com',  'Fajar Nugroho',      '2024007', 'XI AKL 2',      'AKL',       '2006-09-14', 'aktif'],
            ['siswa8',  'siswa8@sekolah.com',  'Maya Sari',          '2024008', 'XII Pemasaran 1','Pemasaran','2005-12-03', 'aktif'],
            ['siswa9',  'siswa9@sekolah.com',  'Doni Setiawan',      '2023001', 'XII PPLG 2',    'PPLG',      '2005-04-17', 'lulus'],
            ['siswa10', 'siswa10@sekolah.com', 'Rina Wulandari',     '2023002', 'XII DKV 1',     'DKV',       '2005-06-22', 'keluar'],
        ];

        $users = [];
        foreach ($siswaData as [$username, $email, $nama, $nis, $kelas, $jurusan, $tglLahir, $statusSiswa]) {
            $user = User::firstOrCreate(
                ['username' => $username],
                [
                    'email'        => $email,
                    'password'     => Hash::make('password'),
                    'role'         => UserRole::Siswa,
                    'nama_lengkap' => $nama,
                ]
            );

            if (!$user->siswa) {
                $user->siswa()->create([
                    'nis'           => $nis,
                    'kelas'         => $kelas,
                    'jurusan'       => $jurusan,
                    'tanggal_lahir' => $tglLahir,
                    'status'        => StatusSiswa::from($statusSiswa),
                ]);
            }

            $users[$username] = $user;
        }

        // =============================================
        // 6. PEMINJAMAN & PENGEMBALIAN (berbagai kondisi)
        // =============================================

        $buku = fn(string $kode) => Buku::where('kode_buku', $kode)->first();
        $siswa = fn(string $username) => User::where('username', $username)->first()->siswa;

        // --- KONDISI 1: Dipinjam (aktif, belum lewat batas) ---
        $this->buatPeminjaman('PMJ-001', $siswa('siswa1'), $buku('BK-001'), $admin,
            now()->subDays(2), now()->addDays(5), 'dipinjam');

        $this->buatPeminjaman('PMJ-002', $siswa('siswa2'), $buku('BK-004'), $admin,
            now()->subDays(1), now()->addDays(6), 'dipinjam');

        $this->buatPeminjaman('PMJ-003', $siswa('siswa3'), $buku('BK-009'), $admin,
            now()->subDays(3), now()->addDays(4), 'dipinjam');

        // --- KONDISI 2: Terlambat (lewat batas, belum dikembalikan) ---
        $this->buatPeminjaman('PMJ-004', $siswa('siswa4'), $buku('BK-002'), $admin,
            now()->subDays(14), now()->subDays(7), 'terlambat');

        $this->buatPeminjaman('PMJ-005', $siswa('siswa5'), $buku('BK-003'), $admin,
            now()->subDays(20), now()->subDays(13), 'terlambat', 'Siswa tidak bisa dihubungi');

        // --- KONDISI 3: Dikembalikan tepat waktu, kondisi baik ---
        $p6 = $this->buatPeminjaman('PMJ-006', $siswa('siswa1'), $buku('BK-005'), $admin,
            now()->subDays(10), now()->subDays(3), 'dikembalikan',
            null, now()->subDays(4));

        if ($p6 && !$p6->pengembalian) {
            Pengembalian::create([
                'peminjaman_id'          => $p6->id,
                'admin_id'               => $admin->id,
                'tanggal_kembali_aktual' => now()->subDays(4),
                'keterlambatan'          => 0,
                'denda_dibayar'          => 0,
                'kondisi_buku'           => KondisiBuku::Baik,
            ]);
        }

        // --- KONDISI 4: Dikembalikan terlambat, kondisi baik ---
        $p7 = $this->buatPeminjaman('PMJ-007', $siswa('siswa2'), $buku('BK-006'), $admin,
            now()->subDays(20), now()->subDays(13), 'dikembalikan',
            null, now()->subDays(10));

        if ($p7 && !$p7->pengembalian) {
            $telat = 3;
            $denda = 5000 + ($telat * 1000); // flat + per hari
            Pengembalian::create([
                'peminjaman_id'          => $p7->id,
                'admin_id'               => $admin->id,
                'tanggal_kembali_aktual' => now()->subDays(10),
                'keterlambatan'          => $telat,
                'denda_dibayar'          => $denda,
                'kondisi_buku'           => KondisiBuku::Baik,
            ]);
            $p7->update(['denda' => $denda]);
        }

        // --- KONDISI 5: Dikembalikan, kondisi rusak ---
        $p8 = $this->buatPeminjaman('PMJ-008', $siswa('siswa3'), $buku('BK-007'), $admin,
            now()->subDays(15), now()->subDays(8), 'dikembalikan',
            null, now()->subDays(7));

        if ($p8 && !$p8->pengembalian) {
            $denda = 10000; // denda rusak saja, tidak terlambat
            Pengembalian::create([
                'peminjaman_id'          => $p8->id,
                'admin_id'               => $admin->id,
                'tanggal_kembali_aktual' => now()->subDays(7),
                'keterlambatan'          => 0,
                'denda_dibayar'          => $denda,
                'kondisi_buku'           => KondisiBuku::Rusak,
                'catatan'                => 'Sampul buku sobek',
            ]);
            $p8->update(['denda' => $denda]);
        }

        // --- KONDISI 6: Dikembalikan terlambat + kondisi hilang ---
        $p9 = $this->buatPeminjaman('PMJ-009', $siswa('siswa6'), $buku('BK-008'), $admin,
            now()->subDays(30), now()->subDays(23), 'dikembalikan',
            'Buku dilaporkan hilang', now()->subDays(15));

        if ($p9 && !$p9->pengembalian) {
            $telat = 8;
            $denda = 5000 + ($telat * 1000) + 50000; // flat + per hari + hilang
            Pengembalian::create([
                'peminjaman_id'          => $p9->id,
                'admin_id'               => $admin->id,
                'tanggal_kembali_aktual' => now()->subDays(15),
                'keterlambatan'          => $telat,
                'denda_dibayar'          => $denda,
                'kondisi_buku'           => KondisiBuku::Hilang,
                'catatan'                => 'Buku hilang, siswa membayar denda penuh',
            ]);
            $p9->update(['denda' => $denda]);
        }

        // --- KONDISI 7: Menunggu persetujuan admin ---
        $this->buatPeminjaman('PMJ-010', $siswa('siswa7'), $buku('BK-010'), $admin,
            now(), now()->addDays(7), 'menunggu');

        $this->buatPeminjaman('PMJ-011', $siswa('siswa8'), $buku('BK-011'), $admin,
            now(), now()->addDays(7), 'menunggu');

        // --- KONDISI 8: Ditolak admin ---
        $this->buatPeminjaman('PMJ-012', $siswa('siswa4'), $buku('BK-012'), $admin,
            now()->subDays(1), now()->addDays(6), 'ditolak',
            'Siswa masih memiliki denda yang belum dibayar');

        // --- KONDISI 9: Riwayat panjang siswa aktif (siswa1 punya 3 transaksi) ---
        $p13 = $this->buatPeminjaman('PMJ-013', $siswa('siswa1'), $buku('BK-003'), $admin,
            now()->subDays(40), now()->subDays(33), 'dikembalikan',
            null, now()->subDays(34));

        if ($p13 && !$p13->pengembalian) {
            Pengembalian::create([
                'peminjaman_id'          => $p13->id,
                'admin_id'               => $admin->id,
                'tanggal_kembali_aktual' => now()->subDays(34),
                'keterlambatan'          => 0,
                'denda_dibayar'          => 0,
                'kondisi_buku'           => KondisiBuku::Baik,
            ]);
        }
    }

    private function buatPeminjaman(
        string $kode,
        ?Siswa $siswa,
        ?Buku $buku,
        User $admin,
        $tglPinjam,
        $batasPengembalian,
        string $status,
        ?string $catatan = null,
        $tglKembali = null
    ): ?Peminjaman {
        if (!$siswa || !$buku) return null;
        if (Peminjaman::where('kode_peminjaman', $kode)->exists()) {
            return Peminjaman::where('kode_peminjaman', $kode)->first();
        }

        // Kurangi stok hanya untuk yang dipinjam/terlambat
        if (in_array($status, ['dipinjam', 'terlambat'])) {
            if ($buku->stok > 0) {
                $buku->decrement('stok');
            }
        }

        return Peminjaman::create([
            'kode_peminjaman'    => $kode,
            'siswa_id'           => $siswa->id,
            'buku_id'            => $buku->id,
            'admin_id'           => $admin->id,
            'tanggal_pinjam'     => $tglPinjam,
            'batas_pengembalian' => $batasPengembalian,
            'tanggal_kembali'    => $tglKembali,
            'status'             => StatusPeminjaman::from($status),
            'catatan'            => $catatan,
            'denda'              => 0,
        ]);
    }
}
