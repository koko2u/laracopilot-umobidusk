<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Data statistik lengkap untuk dashboard akademik
        $stats = [
            'total_mahasiswa' => 2847,
            'total_dosen' => 156,
            'total_mata_kuliah' => 89,
            'total_kelas_aktif' => 234,
            'mahasiswa_aktif' => 2654,
            'mahasiswa_cuti' => 193,
            'dosen_tetap' => 89,
            'dosen_kontrak' => 67,
            'semester_aktif' => 'Ganjil 2024/2025',
            'tahun_akademik' => '2024/2025'
        ];

        // Data grafik untuk dashboard
        $chartData = [
            'mahasiswa_per_fakultas' => [
                'Teknik' => 856,
                'Ekonomi' => 634,
                'Hukum' => 423,
                'MIPA' => 512,
                'Sosial Politik' => 422
            ],
            'mata_kuliah_per_semester' => [
                'Semester 1' => 12,
                'Semester 2' => 14,
                'Semester 3' => 16,
                'Semester 4' => 18,
                'Semester 5' => 15,
                'Semester 6' => 14
            ],
            'kehadiran_bulanan' => [
                'Januari' => 89,
                'Februari' => 92,
                'Maret' => 88,
                'April' => 94,
                'Mei' => 91,
                'Juni' => 87
            ]
        ];

        // Data aktivitas terbaru
        $recentActivities = [
            [
                'type' => 'registration',
                'message' => 'Mahasiswa baru mendaftar: Ahmad Rizki',
                'time' => '5 menit yang lalu',
                'icon' => 'user-plus'
            ],
            [
                'type' => 'grade',
                'message' => 'Nilai Matematika Dasar telah diinput',
                'time' => '15 menit yang lalu',
                'icon' => 'academic-cap'
            ],
            [
                'type' => 'schedule',
                'message' => 'Jadwal kuliah Fisika diubah ke Ruang 301',
                'time' => '1 jam yang lalu',
                'icon' => 'calendar'
            ],
            [
                'type' => 'payment',
                'message' => 'Pembayaran SPP diterima dari Sarah Putri',
                'time' => '2 jam yang lalu',
                'icon' => 'credit-card'
            ]
        ];

        return view('admin.dashboard', compact('stats', 'chartData', 'recentActivities'));
    }

    public function mahasiswa()
    {
        $mahasiswa = [
            [
                'id' => 1,
                'nim' => '2021001001',
                'nama' => 'Ahmad Rizki Pratama',
                'fakultas' => 'Teknik',
                'jurusan' => 'Informatika',
                'semester' => 6,
                'status' => 'Aktif',
                'ipk' => 3.75,
                'email' => 'ahmad.rizki@email.com',
                'telepon' => '081234567890'
            ],
            [
                'id' => 2,
                'nim' => '2021001002',
                'nama' => 'Sarah Putri Maharani',
                'fakultas' => 'Ekonomi',
                'jurusan' => 'Manajemen',
                'semester' => 4,
                'status' => 'Aktif',
                'ipk' => 3.82,
                'email' => 'sarah.putri@email.com',
                'telepon' => '081234567891'
            ],
            [
                'id' => 3,
                'nim' => '2020001003',
                'nama' => 'Budi Santoso',
                'fakultas' => 'Hukum',
                'jurusan' => 'Ilmu Hukum',
                'semester' => 8,
                'status' => 'Aktif',
                'ipk' => 3.65,
                'email' => 'budi.santoso@email.com',
                'telepon' => '081234567892'
            ],
            [
                'id' => 4,
                'nim' => '2021001004',
                'nama' => 'Diana Sari',
                'fakultas' => 'MIPA',
                'jurusan' => 'Matematika',
                'semester' => 6,
                'status' => 'Cuti',
                'ipk' => 3.58,
                'email' => 'diana.sari@email.com',
                'telepon' => '081234567893'
            ]
        ];

        $stats = [
            'total_mahasiswa' => 2847,
            'mahasiswa_aktif' => 2654,
            'mahasiswa_cuti' => 193,
            'mahasiswa_baru' => 456
        ];

        return view('admin.mahasiswa', compact('mahasiswa', 'stats'));
    }

    public function dosen()
    {
        $dosen = [
            [
                'id' => 1,
                'nidn' => '0123456789',
                'nama' => 'Prof. Dr. Ir. Bambang Sugiarto, M.T.',
                'fakultas' => 'Teknik',
                'bidang_keahlian' => 'Sistem Informasi',
                'status' => 'Tetap',
                'pendidikan' => 'S3',
                'email' => 'bambang.sugiarto@univ.ac.id',
                'telepon' => '081234567894'
            ],
            [
                'id' => 2,
                'nidn' => '0123456790',
                'nama' => 'Dr. Siti Nurhaliza, S.E., M.M.',
                'fakultas' => 'Ekonomi',
                'bidang_keahlian' => 'Manajemen Keuangan',
                'status' => 'Tetap',
                'pendidikan' => 'S3',
                'email' => 'siti.nurhaliza@univ.ac.id',
                'telepon' => '081234567895'
            ],
            [
                'id' => 3,
                'nidn' => '0123456791',
                'nama' => 'Drs. Ahmad Fauzi, M.Hum.',
                'fakultas' => 'Hukum',
                'bidang_keahlian' => 'Hukum Pidana',
                'status' => 'Kontrak',
                'pendidikan' => 'S2',
                'email' => 'ahmad.fauzi@univ.ac.id',
                'telepon' => '081234567896'
            ]
        ];

        $stats = [
            'total_dosen' => 156,
            'dosen_tetap' => 89,
            'dosen_kontrak' => 67,
            'profesor' => 23
        ];

        return view('admin.dosen', compact('dosen', 'stats'));
    }

    public function mataKuliah()
    {
        $mataKuliah = [
            [
                'id' => 1,
                'kode' => 'TI001',
                'nama' => 'Pemrograman Dasar',
                'sks' => 3,
                'semester' => 1,
                'fakultas' => 'Teknik',
                'jurusan' => 'Informatika',
                'dosen_pengampu' => 'Prof. Dr. Ir. Bambang Sugiarto, M.T.',
                'status' => 'Aktif'
            ],
            [
                'id' => 2,
                'kode' => 'EK001',
                'nama' => 'Pengantar Ekonomi',
                'sks' => 3,
                'semester' => 1,
                'fakultas' => 'Ekonomi',
                'jurusan' => 'Manajemen',
                'dosen_pengampu' => 'Dr. Siti Nurhaliza, S.E., M.M.',
                'status' => 'Aktif'
            ],
            [
                'id' => 3,
                'kode' => 'HK001',
                'nama' => 'Pengantar Ilmu Hukum',
                'sks' => 4,
                'semester' => 1,
                'fakultas' => 'Hukum',
                'jurusan' => 'Ilmu Hukum',
                'dosen_pengampu' => 'Drs. Ahmad Fauzi, M.Hum.',
                'status' => 'Aktif'
            ]
        ];

        $stats = [
            'total_mata_kuliah' => 89,
            'mata_kuliah_aktif' => 76,
            'mata_kuliah_wajib' => 54,
            'mata_kuliah_pilihan' => 35
        ];

        return view('admin.mata-kuliah', compact('mataKuliah', 'stats'));
    }

    public function jadwal()
    {
        $jadwal = [
            [
                'id' => 1,
                'mata_kuliah' => 'Pemrograman Dasar',
                'kode' => 'TI001',
                'dosen' => 'Prof. Dr. Ir. Bambang Sugiarto, M.T.',
                'hari' => 'Senin',
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:30',
                'ruang' => 'Lab Komputer 1',
                'kelas' => 'TI-1A',
                'kapasitas' => 30,
                'terisi' => 28
            ],
            [
                'id' => 2,
                'mata_kuliah' => 'Pengantar Ekonomi',
                'kode' => 'EK001',
                'dosen' => 'Dr. Siti Nurhaliza, S.E., M.M.',
                'hari' => 'Selasa',
                'jam_mulai' => '10:30',
                'jam_selesai' => '13:00',
                'ruang' => 'Ruang 201',
                'kelas' => 'MJ-1B',
                'kapasitas' => 40,
                'terisi' => 38
            ]
        ];

        $stats = [
            'total_jadwal' => 234,
            'jadwal_aktif' => 198,
            'ruang_tersedia' => 45,
            'konflik_jadwal' => 3
        ];

        return view('admin.jadwal', compact('jadwal', 'stats'));
    }

    public function nilai()
    {
        $nilai = [
            [
                'id' => 1,
                'nim' => '2021001001',
                'nama_mahasiswa' => 'Ahmad Rizki Pratama',
                'mata_kuliah' => 'Pemrograman Dasar',
                'kode_mk' => 'TI001',
                'semester' => 'Ganjil 2023/2024',
                'nilai_tugas' => 85,
                'nilai_uts' => 78,
                'nilai_uas' => 82,
                'nilai_akhir' => 81.5,
                'grade' => 'B+',
                'status' => 'Lulus'
            ],
            [
                'id' => 2,
                'nim' => '2021001002',
                'nama_mahasiswa' => 'Sarah Putri Maharani',
                'mata_kuliah' => 'Pengantar Ekonomi',
                'kode_mk' => 'EK001',
                'semester' => 'Ganjil 2023/2024',
                'nilai_tugas' => 90,
                'nilai_uts' => 88,
                'nilai_uas' => 92,
                'nilai_akhir' => 90,
                'grade' => 'A-',
                'status' => 'Lulus'
            ]
        ];

        $stats = [
            'total_nilai' => 15678,
            'nilai_diinput' => 14234,
            'menunggu_input' => 1444,
            'rata_rata_ipk' => 3.42
        ];

        return view('admin.nilai', compact('nilai', 'stats'));
    }

    public function laporan()
    {
        $laporan = [
            'akademik' => [
                'total_mahasiswa' => 2847,
                'kelulusan_rate' => 87.5,
                'dropout_rate' => 4.2,
                'rata_rata_ipk' => 3.42
            ],
            'keuangan' => [
                'total_pendapatan' => 15650000000,
                'tunggakan_spp' => 234000000,
                'beasiswa_disalurkan' => 456000000,
                'tingkat_pembayaran' => 92.3
            ],
            'sdm' => [
                'total_dosen' => 156,
                'rasio_dosen_mahasiswa' => '1:18',
                'dosen_bersertifikat' => 89,
                'tingkat_kepuasan' => 4.2
            ]
        ];

        return view('admin.laporan', compact('laporan'));
    }

    public function pengaturan()
    {
        $pengaturan = [
            'umum' => [
                'nama_institusi' => 'Universitas Teknologi Indonesia',
                'alamat' => 'Jl. Pendidikan No. 123, Jakarta',
                'telepon' => '021-1234567',
                'email' => 'info@uti.ac.id',
                'website' => 'www.uti.ac.id'
            ],
            'akademik' => [
                'tahun_akademik_aktif' => '2024/2025',
                'semester_aktif' => 'Ganjil',
                'batas_sks_normal' => 24,
                'batas_sks_maksimal' => 30,
                'nilai_minimum_lulus' => 60
            ],
            'sistem' => [
                'maintenance_mode' => false,
                'backup_otomatis' => true,
                'notifikasi_email' => true,
                'log_aktivitas' => true
            ]
        ];

        return view('admin.pengaturan', compact('pengaturan'));
    }
}