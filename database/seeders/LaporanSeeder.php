<?php

namespace Database\Seeders;

use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $laporanData = [
            [
                'nama_produk' => 'Kamera Canon EOS 90D',
                'kategori' => 'Kamera',
                'jumlah' => 2,
                'harga' => 150000,
                'tanggal' => Carbon::now()->subDays(5)->format('Y-m-d'),
            ],
            [
                'nama_produk' => 'Kamera Sony A7 III',
                'kategori' => 'Kamera',
                'jumlah' => 1,
                'harga' => 250000,
                'tanggal' => Carbon::now()->subDays(4)->format('Y-m-d'),
            ],
            [
                'nama_produk' => 'Lensa Sony FE 24-70mm f/2.8 GM',
                'kategori' => 'Lensa',
                'jumlah' => 1,
                'harga' => 200000,
                'tanggal' => Carbon::now()->subDays(3)->format('Y-m-d'),
            ],
            [
                'nama_produk' => 'Tripod Manfrotto MT055CXPRO4',
                'kategori' => 'Aksesoris',
                'jumlah' => 3,
                'harga' => 50000,
                'tanggal' => Carbon::now()->subDays(2)->format('Y-m-d'),
            ],
            [
                'nama_produk' => 'Gimbal DJI Ronin-S',
                'kategori' => 'Aksesoris',
                'jumlah' => 1,
                'harga' => 100000,
                'tanggal' => Carbon::now()->subDays(1)->format('Y-m-d'),
            ],
            [
                'nama_produk' => 'Microphone Rode VideoMic Pro+',
                'kategori' => 'Audio',
                'jumlah' => 2,
                'harga' => 75000,
                'tanggal' => Carbon::now()->format('Y-m-d'),
            ],
            [
                'nama_produk' => 'Drone DJI Mavic 2 Pro',
                'kategori' => 'Drone',
                'jumlah' => 1,
                'harga' => 350000,
                'tanggal' => Carbon::now()->subDays(7)->format('Y-m-d'),
            ],
            [
                'nama_produk' => 'Flash Godox V1',
                'kategori' => 'Lighting',
                'jumlah' => 4,
                'harga' => 40000,
                'tanggal' => Carbon::now()->subDays(6)->format('Y-m-d'),
            ],
        ];

        foreach ($laporanData as $data) {
            Laporan::updateOrCreate(
                [
                    'nama_produk' => $data['nama_produk'],
                    'tanggal' => $data['tanggal'],
                ],
                [
                    'kategori' => $data['kategori'],
                    'jumlah' => $data['jumlah'],
                    'harga' => $data['harga'],
                ]
            );
        }
    }
}
