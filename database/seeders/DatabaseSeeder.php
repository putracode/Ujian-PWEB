<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Laporan;
use App\Models\Petugas;
use App\Models\Kategori;
use App\Models\Tanggapan;
use App\Models\Masyarakat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun ADMIN
        $adminUser = User::create([
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        Petugas::create([
            'user_id' => $adminUser->id,
            'nama' => 'Administrator Utama',
            'telp' => '081299999999',
        ]);

        // 2. Buat Akun PETUGAS LAPANGAN
        $petugasUser = User::create([
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        $petugas = Petugas::create([
            'user_id' => $petugasUser->id,
            'nama' => 'Budi Lapangan',
            'telp' => '085712345678',
        ]);

        // 3. Buat Akun MASYARAKAT
        $wargaUser = User::create([
            'email' => 'warga@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
        ]);

        $warga = Masyarakat::create([
            'user_id' => $wargaUser->id,
            'nik' => '3201123456780001',
            'nama' => 'Asep Warga',
            'telp' => '089612341234',
            'alamat' => 'Jl. Mawar No. 12, RT 01/RW 02',
        ]);

        // 4. Buat KATEGORI
        $kat1 = Kategori::create(['nama_kategori' => 'Infrastruktur']);
        $kat2 = Kategori::create(['nama_kategori' => 'Kebersihan']);
        $kat3 = Kategori::create(['nama_kategori' => 'Keamanan']);

        // 5. KASUS 1: Laporan Baru (Status: Pending)
        // Belum ada petugas_id karena belum diambil oleh siapapun
        Laporan::create([
            'masyarakat_id' => $warga->id,
            'kategori_id' => $kat1->id,
            'petugas_id' => null,
            'judul' => 'Jalan Berlubang di Depan Pasar',
            'isi_laporan' => 'Mohon segera diperbaiki karena membahayakan pengendara motor.',
            'lokasi' => 'Jl. Pasar Baru, Kec. Cibinong',
            'foto' => null,
            'status' => 'Pending',
        ]);

        // 6. KASUS 2: Laporan Selesai dengan Riwayat Chat (Status: Selesai)
        $laporanChat = Laporan::create([
            'masyarakat_id' => $warga->id,
            'kategori_id' => $kat2->id,
            'petugas_id' => $petugas->id, // Sudah dihandle Budi
            'judul' => 'Sampah Menumpuk di Kali',
            'isi_laporan' => 'Bau menyengat dari tumpukan sampah.',
            'lokasi' => 'Kali Ciliwung Sektor 4',
            'foto' => null,
            'status' => 'Selesai',
        ]);

        // --- SIMULASI CHAT / TANGGAPAN DUA ARAH ---

        // Chat 1: Petugas merespon pertama kali
        Tanggapan::create([
            'laporan_id' => $laporanChat->id,
            'petugas_id' => $petugas->id,   // Yang nulis Petugas
            'masyarakat_id' => null,        // Masyarakat NULL
            'tanggapan' => 'Laporan diterima pak Asep. Tim kami akan segera meluncur ke lokasi sore ini.',
            'created_at' => now()->subHours(5), // Dibuat 5 jam lalu
        ]);

        // Chat 2: Masyarakat membalas
        Tanggapan::create([
            'laporan_id' => $laporanChat->id,
            'petugas_id' => null,           // Petugas NULL
            'masyarakat_id' => $warga->id,  // Yang nulis Masyarakat
            'tanggapan' => 'Baik pak Budi, terima kasih respon cepatnya. Hati-hati jalannya licin.',
            'created_at' => now()->subHours(4), // Dibuat 4 jam lalu
        ]);

        // Chat 3: Petugas menutup kasus dengan bukti
        Tanggapan::create([
            'laporan_id' => $laporanChat->id,
            'petugas_id' => $petugas->id,   // Yang nulis Petugas
            'masyarakat_id' => null,        // Masyarakat NULL
            'tanggapan' => 'Sampah sudah berhasil diangkut menggunakan truk dinas. Laporan saya tutup ya pak.',
            'created_at' => now()->subHours(1), // Dibuat 1 jam lalu
        ]);
    }
}
