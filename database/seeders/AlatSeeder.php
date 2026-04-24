<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $equipment = [
            [
                'nama_alat' => 'Kamera Canon EOS 90D',
                'kategori' => 'Kamera',
                'stok' => 5,
                'status' => 'Tersedia',
                'deskripsi' => 'Kamera DSLR dengan sensor 32.5MP APS-C CMOS.',
            ],
            [
                'nama_alat' => 'Kamera Sony A7 III',
                'kategori' => 'Kamera',
                'stok' => 3,
                'status' => 'Tersedia',
                'deskripsi' => 'Kamera Mirrorless Full-frame dengan fitur video 4K.',
            ],
            [
                'nama_alat' => 'Lensa Sony FE 24-70mm f/2.8 GM',
                'kategori' => 'Lensa',
                'stok' => 2,
                'status' => 'Tersedia',
                'deskripsi' => 'Lensa zoom standar profesional untuk sistem mirrorless Sony.',
            ],
            [
                'nama_alat' => 'Lensa Canon EF 50mm f/1.8 STM',
                'kategori' => 'Lensa',
                'stok' => 10,
                'status' => 'Tersedia',
                'deskripsi' => 'Lensa prime compact yang ideal untuk potret.',
            ],
            [
                'nama_alat' => 'Tripod Manfrotto MT055CXPRO4',
                'kategori' => 'Aksesoris',
                'stok' => 8,
                'status' => 'Tersedia',
                'deskripsi' => 'Tripod serat karbon 4-bagian yang sangat stabil.',
            ],
            [
                'nama_alat' => 'Gimbal DJI Ronin-S',
                'kategori' => 'Aksesoris',
                'stok' => 4,
                'status' => 'Tersedia',
                'deskripsi' => 'Stabilizer tiga sumbu untuk kamera DSLR dan mirrorless.',
            ],
            [
                'nama_alat' => 'Microphone Rode VideoMic Pro+',
                'kategori' => 'Audio',
                'stok' => 6,
                'status' => 'Tersedia',
                'deskripsi' => 'Shotgun microphone on-camera untuk rekaman audio berkualitas tinggi.',
            ],
            [
                'nama_alat' => 'Zoom H6 Handy Recorder',
                'kategori' => 'Audio',
                'stok' => 3,
                'status' => 'Tersedia',
                'deskripsi' => 'Perekam audio portabel enam trek dengan sistem kapsul yang dapat ditukar.',
            ],
            [
                'nama_alat' => 'Flash Godox V1',
                'kategori' => 'Lighting',
                'stok' => 7,
                'status' => 'Tersedia',
                'deskripsi' => 'Flash round head dengan distribusi cahaya yang lembut dan merata.',
            ],
            [
                'nama_alat' => 'Aputure 120D Mark II',
                'kategori' => 'Lighting',
                'stok' => 2,
                'status' => 'Tersedia',
                'deskripsi' => 'Lampu LED daylight yang sangat terang untuk produksi video.',
            ],
            [
                'nama_alat' => 'Drone DJI Mavic 2 Pro',
                'kategori' => 'Drone',
                'stok' => 2,
                'status' => 'Tersedia',
                'deskripsi' => 'Drone lipat dengan kamera Hasselblad L1D-20c.',
            ],
            [
                'nama_alat' => 'Baterai Sony NP-FZ100',
                'kategori' => 'Aksesoris',
                'stok' => 15,
                'status' => 'Tersedia',
                'deskripsi' => 'Baterai isi ulang kapasitas tinggi untuk kamera Sony Alpha.',
            ],
        ];

        foreach ($equipment as $item) {
            $kategori = Kategori::where('nama_kategori', $item['kategori'])->first();

            if ($kategori) {
                Alat::updateOrCreate(
                    ['nama_alat' => $item['nama_alat']],
                    [
                        'id_kategori' => $kategori->id_kategori,
                        'stok' => $item['stok'],
                        'status' => $item['status'],
                        'deskripsi' => $item['deskripsi'],
                        'gambar' => null,
                    ]
                );
            }
        }
    }
}
