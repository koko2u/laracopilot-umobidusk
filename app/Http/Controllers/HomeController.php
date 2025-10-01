<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'university_name' => 'Universitas Digital Indonesia',
            'system_name' => 'SiAbsen - Sistem Absensi Mahasiswa',
            'features' => [
                [
                    'title' => 'Absensi Digital',
                    'description' => 'Sistem absensi modern dengan teknologi barcode scanning untuk kemudahan dan akurasi',
                    'icon' => 'qr-code'
                ],
                [
                    'title' => 'Import Excel',
                    'description' => 'Kemudahan input data mahasiswa melalui import file Excel untuk efisiensi waktu',
                    'icon' => 'document-spreadsheet'
                ],
                [
                    'title' => 'Laporan Lengkap',
                    'description' => 'Laporan kehadiran komprehensif dengan export Excel untuk analisis mendalam',
                    'icon' => 'chart-bar'
                ],
                [
                    'title' => 'Real-time Tracking',
                    'description' => 'Monitoring kehadiran mahasiswa secara real-time untuk setiap pertemuan',
                    'icon' => 'clock'
                ]
            ],
            'stats' => [
                'total_dosen' => '150+',
                'total_mahasiswa' => '5000+',
                'mata_kuliah' => '300+',
                'tingkat_akurasi' => '99.8%'
            ]
        ];

        return view('welcome', compact('data'));
    }
}