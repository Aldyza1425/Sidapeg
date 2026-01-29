<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pegawai;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear existing data
        User::truncate();
        Pegawai::truncate();

        // ===========================================
        // CREATE ADMIN USER (Simplified)
        // ===========================================
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@sidapeg.com',
            'password' => 'password123',  // Will be auto-hashed by model
            'foto' => 'default.png',
        ]);

        // ===========================================
        // CREATE SAMPLE PEGAWAI DATA
        // ===========================================

        $pegawaiData = [
            // Bidang Teknologi Informasi
            [
                'nip' => '198302032001',
                'nama_lengkap' => 'Jeandra Nanaz',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1983-02-03',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'no_hp' => '081234567890',
                'email' => 'jeandra.nanaz@sidapeg.com',
                'jabatan' => 'Kepala Bidang IT',
                'unit_kerja' => 'Bidang Teknologi Informasi',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2020-01-15',
                'foto' => 'default.png',
            ],
            [
                'nip' => '199105102002',
                'nama_lengkap' => 'Rina Melati',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1991-05-10',
                'alamat' => 'Jl. Asia Afrika No. 45, Bandung',
                'no_hp' => '081223344556',
                'email' => 'rina.melati@sidapeg.com',
                'jabatan' => 'Staff IT',
                'unit_kerja' => 'Bidang Teknologi Informasi',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2021-03-20',
                'foto' => 'default.png',
            ],
            [
                'nip' => '199508152003',
                'nama_lengkap' => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1995-08-15',
                'alamat' => 'Jl. Tunjungan No. 78, Surabaya',
                'no_hp' => '081334455667',
                'email' => 'budi.santoso@sidapeg.com',
                'jabatan' => 'Programmer',
                'unit_kerja' => 'Bidang Teknologi Informasi',
                'status_pegawai' => 'Non ASN',
                'tanggal_masuk' => '2022-06-10',
                'foto' => 'default.png',
            ],
            // Bidang Sumber Daya Manusia
            [
                'nip' => '199005152004',
                'nama_lengkap' => 'Ahmad Fauzi',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '1990-05-15',
                'alamat' => 'Jl. Pemuda No. 56, Semarang',
                'no_hp' => '081298765432',
                'email' => 'ahmad.fauzi@sidapeg.com',
                'jabatan' => 'Manager HRD',
                'unit_kerja' => 'Bidang Sumber Daya Manusia',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2019-03-20',
                'foto' => 'default.png',
            ],
            [
                'nip' => '199310202005',
                'nama_lengkap' => 'Sari Dewi',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1993-10-20',
                'alamat' => 'Jl. Malioboro No. 12, Yogyakarta',
                'no_hp' => '081345678901',
                'email' => 'sari.dewi@sidapeg.com',
                'jabatan' => 'Staff Recruitment',
                'unit_kerja' => 'Bidang Sumber Daya Manusia',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2020-07-15',
                'foto' => 'default.png',
            ],
            // Bidang Keuangan
            [
                'nip' => '199512102007',
                'nama_lengkap' => 'Siti Aminah',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1995-12-10',
                'alamat' => 'Jl. Darmo No. 89, Surabaya',
                'no_hp' => '081277788899',
                'email' => 'siti.aminah@sidapeg.com',
                'jabatan' => 'Kepala Keuangan',
                'unit_kerja' => 'Bidang Keuangan',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2021-06-10',
                'foto' => 'default.png',
            ],
            [
                'nip' => '199704052008',
                'nama_lengkap' => 'Joko Widodo',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Solo',
                'tanggal_lahir' => '1997-04-05',
                'alamat' => 'Jl. Slamet Riyadi No. 23, Solo',
                'no_hp' => '081388899900',
                'email' => 'joko.widodo@sidapeg.com',
                'jabatan' => 'Akuntan',
                'unit_kerja' => 'Bidang Keuangan',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2022-02-28',
                'foto' => 'default.png',
            ],
            // Bidang Operasional
            [
                'nip' => '198811302010',
                'nama_lengkap' => 'Hendra Gunawan',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Bali',
                'tanggal_lahir' => '1988-11-30',
                'alamat' => 'Jl. Legian No. 11, Bali',
                'no_hp' => '081500011122',
                'email' => 'hendra.gunawan@sidapeg.com',
                'jabatan' => 'Manager Operasional',
                'unit_kerja' => 'Bidang Operasional',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2018-09-15',
                'foto' => 'default.png',
            ],
            [
                'nip' => '199206252011',
                'nama_lengkap' => 'Linda Sari',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Makassar',
                'tanggal_lahir' => '1992-06-25',
                'alamat' => 'Jl. Urip Sumoharjo No. 45, Makassar',
                'no_hp' => '081611122233',
                'email' => 'linda.sari@sidapeg.com',
                'jabatan' => 'Supervisor Operasional',
                'unit_kerja' => 'Bidang Operasional',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2019-11-20',
                'foto' => 'default.png',
            ],
            // Bidang Pemasaran
            [
                'nip' => '199403182013',
                'nama_lengkap' => 'Maya Indah',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Palembang',
                'tanggal_lahir' => '1994-03-18',
                'alamat' => 'Jl. Jend. Sudirman No. 33, Palembang',
                'no_hp' => '081833344455',
                'email' => 'maya.indah@sidapeg.com',
                'jabatan' => 'Marketing Manager',
                'unit_kerja' => 'Bidang Pemasaran',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2020-04-12',
                'foto' => 'default.png',
            ],
        ];

        foreach ($pegawaiData as $pegawai) {
            Pegawai::create($pegawai);
        }

        // ===========================================
        // SUMMARY OUTPUT
        // ===========================================
        $this->command->info('===========================================');
        $this->command->info('DATABASE SEEDER BERHASIL DIEKSEKUSI!');
        $this->command->info('===========================================');
        $this->command->info('Total Users: ' . User::count());
        $this->command->info('Total Pegawai: ' . Pegawai::count());
        $this->command->info('ASN Pegawai: ' . Pegawai::where('status_pegawai', 'ASN')->count());
        $this->command->info('Non ASN Pegawai: ' . Pegawai::where('status_pegawai', 'Non ASN')->count());
        $this->command->info('===========================================');
        $this->command->info('TEST CREDENTIALS:');
        $this->command->info('Admin: admin / password123');
        $this->command->info('===========================================');
    }
}
