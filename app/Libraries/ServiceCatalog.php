<?php

namespace App\Libraries;

class ServiceCatalog
{
    public static function all(): array
    {
        return [
            'cctv' => [
                'name'        => 'CCTV & Keamanan',
                'short'       => 'Pantau area penting dengan sistem kamera yang andal dan mudah diakses.',
                'description' => 'Perencanaan titik kamera, pemasangan, konfigurasi NVR/DVR, dan akses pantau jarak jauh.',
                'icon'        => 'eye',
            ],
            'solar-panel' => [
                'name'        => 'Solar Panel',
                'short'       => 'Manfaatkan energi surya dengan sistem yang dirancang sesuai kebutuhan.',
                'description' => 'Konsultasi kapasitas, pemasangan panel, inverter, dan pemeriksaan sistem.',
                'icon'        => 'sun',
            ],
            'videotron' => [
                'name'        => 'Videotron & LED Display',
                'short'       => 'Tampilkan informasi dan pesan visual dengan layar LED yang menarik.',
                'description' => 'Instalasi layar LED indoor maupun outdoor, konfigurasi controller, dan pengujian.',
                'icon'        => 'screen',
            ],
            'mesin-antrian' => [
                'name'        => 'Mesin Antrian',
                'short'       => 'Atur alur layanan agar lebih tertib dan nyaman bagi pengunjung.',
                'description' => 'Penyediaan dan pemasangan mesin tiket, display nomor, serta sistem pemanggil.',
                'icon'        => 'queue',
            ],
            'jaringan' => [
                'name'        => 'Jaringan Lokal',
                'short'       => 'Bangun koneksi lokal yang stabil untuk kantor, toko, dan ruang usaha.',
                'description' => 'Penarikan kabel, pemasangan access point, konfigurasi router, dan perapian rack.',
                'icon'        => 'network',
            ],
        ];
    }
}
