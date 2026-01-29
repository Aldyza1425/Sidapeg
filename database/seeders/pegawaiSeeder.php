<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PegawaiSeeder extends Seeder
{
    public function run()
    {
        DB::table('pegawai')->insert([
            [
                'nip' => '198302032005011001',
                'nama_lengkap' => 'Ahmad Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1983-02-03',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'no_hp' => '081234567890',
                'email' => 'ahmad.santoso@company.com',
                'jabatan' => 'Manager IT',
                'unit_kerja' => 'Teknologi Informasi',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2020-01-15',
                'foto' => 'default.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '199005152010021002',
                'nama_lengkap' => 'Siti Rahayu',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1990-05-15',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'no_hp' => '082345678901',
                'email' => 'siti.rahayu@company.com',
                'jabatan' => 'Staff Administrasi',
                'unit_kerja' => 'HRD',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2018-03-20',
                'foto' => 'default.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198811202015031003',
                'nama_lengkap' => 'Budi Pratama',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1988-11-20',
                'alamat' => 'Jl. Gatot Subroto No. 78, Surabaya',
                'no_hp' => '083456789012',
                'email' => 'budi.pratama@company.com',
                'jabatan' => 'Supervisor',
                'unit_kerja' => 'Produksi',
                'status_pegawai' => 'ASN',
                'tanggal_masuk' => '2019-07-10',
                'foto' => 'default.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
