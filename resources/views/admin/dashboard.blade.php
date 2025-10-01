@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-6">
    <!-- Header Dashboard -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Dashboard Akademik</h1>
            <p class="text-slate-600">Selamat datang di sistem manajemen akademik</p>
            <div class="flex items-center space-x-4 mt-2">
                <span class="text-sm text-slate-500">Semester: {{ $stats['semester_aktif'] }}</span>
                <span class="text-sm text-slate-500">•</span>
                <span class="text-sm text-slate-500">Tahun Akademik: {{ $stats['tahun_akademik'] }}</span>
            </div>
        </div>
        <div class="text-right">
            <div class="text-sm text-slate-500">{{ date('l, d F Y') }}</div>
            <div class="text-lg font-semibold text-slate-800">{{ date('H:i') }} WIB</div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Mahasiswa -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Mahasiswa</p>
                    <p class="text-3xl font-bold text-slate-800">{{ number_format($stats['total_mahasiswa']) }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-600 text-sm font-medium">{{ $stats['mahasiswa_aktif'] }} Aktif</span>
                        <span class="text-slate-400 mx-2">•</span>
                        <span class="text-orange-600 text-sm font-medium">{{ $stats['mahasiswa_cuti'] }} Cuti</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Dosen -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Dosen</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $stats['total_dosen'] }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-600 text-sm font-medium">{{ $stats['dosen_tetap'] }} Tetap</span>
                        <span class="text-slate-400 mx-2">•</span>
                        <span class="text-blue-600 text-sm font-medium">{{ $stats['dosen_kontrak'] }} Kontrak</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Mata Kuliah -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Mata Kuliah</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $stats['total_mata_kuliah'] }}</p>
                    <div class="mt-2">
                        <span class="text-purple-600 text-sm font-medium">Semester Aktif</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Kelas Aktif -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Kelas Aktif</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $stats['total_kelas_aktif'] }}</p>
                    <div class="mt-2">
                        <span class="text-orange-600 text-sm font-medium">Semester Ini</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Mahasiswa per Fakultas -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Distribusi Mahasiswa per Fakultas</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 500px; height: 300px; min-width: 500px;">
                    <canvas id="fakultasChart" width="500" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Kehadiran Bulanan -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Tingkat Kehadiran Bulanan (%)</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 500px; height: 300px; min-width: 500px;">
                    <canvas id="kehadiranChart" width="500" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">Aktivitas Terbaru</h3>
        <div class="space-y-4">
            @foreach($recentActivities as $activity)
            <div class="flex items-center space-x-4 p-4 bg-slate-50 rounded-xl hover:bg-slate-100 transition-colors duration-200">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                    @if($activity['icon'] == 'user-plus')
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    @elseif($activity['icon'] == 'academic-cap')
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        </svg>
                    @elseif($activity['icon'] == 'calendar')
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    @else
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-slate-800 font-medium">{{ $activity['message'] }}</p>
                    <p class="text-slate-500 text-sm">{{ $activity['time'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Grafik Distribusi Mahasiswa per Fakultas
const fakultasCtx = document.getElementById('fakultasChart').getContext('2d');
new Chart(fakultasCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_keys($chartData['mahasiswa_per_fakultas'])) !!},
        datasets: [{
            data: {!! json_encode(array_values($chartData['mahasiswa_per_fakultas'])) !!},
            backgroundColor: [
                '#3B82F6',
                '#10B981',
                '#8B5CF6',
                '#F59E0B',
                '#EF4444'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Grafik Kehadiran Bulanan
const kehadiranCtx = document.getElementById('kehadiranChart').getContext('2d');
new Chart(kehadiranCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_keys($chartData['kehadiran_bulanan'])) !!},
        datasets: [{
            label: 'Tingkat Kehadiran (%)',
            data: {!! json_encode(array_values($chartData['kehadiran_bulanan'])) !!},
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: false,
                min: 80,
                max: 100
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>
@endsection