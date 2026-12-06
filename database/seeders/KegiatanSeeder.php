<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Kegiatan;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::where('username', 'admin')->firstOrFail();

        Kegiatan::firstOrCreate(
            ['nama_kegiatan' => 'River Tubing Kaliurang'],
            [
                'id_admin' => $admin->id_admin,
                'deskripsi' => 'Menikmati pengalaman menyusuri sungai dengan aktivitas river tubing.',
                'harga' => 150000,
                'lokasi' => 'Kaliurang, Sleman',
                'status_kegiatan' => 'aktif'
            ]
        );

        Kegiatan::firstOrCreate(
            ['nama_kegiatan' => 'Caving Goa Pindul'],
            [
                'id_admin' => $admin->id_admin,
                'deskripsi' => 'Menjelajahi keindahan gua dan sungai bawah tanah.',
                'harga' => 100000,
                'lokasi' => 'Gunungkidul, Yogyakarta',
                'status_kegiatan' => 'aktif'
            ]
        );

        Kegiatan::firstOrCreate(
            ['nama_kegiatan' => 'Camping Alam'],
            [
                'id_admin' => $admin->id_admin,
                'deskripsi' => 'Menikmati suasana alam melalui pengalaman berkemah.',
                'harga' => 200000,
                'lokasi' => 'Yogyakarta',
                'status_kegiatan' => 'nonaktif'
            ]
        );
    }
}