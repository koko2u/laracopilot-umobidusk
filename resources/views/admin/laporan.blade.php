@extends('layouts.admin')

@section('title', 'Laporan Absensi')
@section('page-title', 'Laporan Absensi')
@section('page-description', 'Lihat dan unduh laporan kehadiran mahasiswa')

@section('content')
<div class="space-y-6">
    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h2 class="text-xl font-semibold text-slate-800 mb-4">Filter Laporan</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Mata Kuliah</label>
                <select id="filterMatakuliah" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Mata Kuliah</option>
                    @foreach($matakuliah as $mk)
                    <option value="{{ $mk['id'] }}">{{ $mk['nama'] }} ({{ $mk['kode'] }})</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Periode</label>
                <select id="filterPeriode" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Pertemuan</option>
                    <option value="month">Bulan Ini</option>
                    <option value="week">Minggu Ini</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button id="btnTampilkanLaporan" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Tampilkan Laporan
                </button>
            </div>
        </div>
    </div>

    <!-- Laporan Section -->
    <div id="laporanSection" class="hidden">
        <!-- Header Laporan -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 mb-6">
            <div class="flex items-center justify-between">
                <div id="laporanHeader">
                    <!-- Header info will be loaded here -->
                </div>
                <div class="flex space-x-3">
                    <button id="btnExportExcel" class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export Excel
                    </button>
                    <button id="btnPrint" class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistik Summary -->
        <div id="statistikSection" class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <!-- Stats cards will be loaded here -->
        </div>

        <!-- Tabel Laporan -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">Detail Kehadiran Mahasiswa</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table id="laporanTable" class="w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase">NIM</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase">Nama Mahasiswa</th>
                            <th id="pertemuanHeaders" class="px-6 py-4 text-center text-xs font-medium text-slate-500 uppercase">
                                <!-- Pertemuan headers will be loaded here -->
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-medium text-slate-500 uppercase">Total Hadir</th>
                            <th class="px-6 py-4 text-center text-xs font-medium text-slate-500 uppercase">Total Alpha</th>
                            <th class="px-6 py-4 text-center text-xs font-medium text-slate-500 uppercase">Total Izin</th>
                            <th class="px-6 py-4 text-center text-xs font-medium text-slate-500 uppercase">Total Sakit</th>
                            <th class="px-6 py-4 text-center text-xs font-medium text-slate-500 uppercase">Persentase</th>
                        </tr>
                    </thead>
                    <tbody id="laporanTableBody">
                        <!-- Data will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let selectedMatakuliah = null;

    // Tampilkan Laporan
    $('#btnTampilkanLaporan').click(function() {
        selectedMatakuliah = $('#filterMatakuliah').val();
        
        if (!selectedMatakuliah) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: 'Mohon pilih mata kuliah terlebih dahulu.',
                confirmButtonColor: '#F59E0B'
            });
            return;
        }

        loadLaporan(selectedMatakuliah);
    });

    // Load Laporan Data
    function loadLaporan(matakuliahId) {
        $.get(`/admin/laporan/absensi/${matakuliahId}`, function(data) {
            // Update header
            $('#laporanHeader').html(`
                <div>
                    <h2 class="text-xl font-semibold text-slate-800">${data.matakuliah.nama}</h2>
                    <p class="text-slate-600">${data.matakuliah.kode} - ${data.matakuliah.dosen}</p>
                    <p class="text-sm text-slate-500">${data.matakuliah.sks} SKS</p>
                </div>
            `);

            // Update statistik
            const totalMahasiswa = data.mahasiswa.length;
            const avgPersentase = data.mahasiswa.reduce((sum, mhs) => sum + mhs.persentase, 0) / totalMahasiswa;
            const hadirTinggi = data.mahasiswa.filter(mhs => mhs.persentase >= 80).length;
            const perluPerhatian = data.mahasiswa.filter(mhs => mhs.persentase < 75).length;

            $('#statistikSection').html(`
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Total Mahasiswa</p>
                            <p class="text-3xl font-bold text-slate-800">${totalMahasiswa}</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Rata-rata Kehadiran</p>
                            <p class="text-3xl font-bold text-emerald-600">${avgPersentase.toFixed(1)}%</p>
                        </div>
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Kehadiran Baik</p>
                            <p class="text-3xl font-bold text-green-600">${hadirTinggi}</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Perlu Perhatian</p>
                            <p class="text-3xl font-bold text-red-600">${perluPerhatian}</p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            `);

            // Build pertemuan headers
            const maxPertemuan = Math.max(...data.mahasiswa.map(mhs => mhs.absensi.length));
            let pertemuanHeaders = '';
            for (let i = 1; i <= maxPertemuan; i++) {
                pertemuanHeaders += `<th class="px-3 py-4 text-center text-xs font-medium text-slate-500 uppercase">P${i}</th>`;
            }
            $('#pertemuanHeaders').html(pertemuanHeaders);

            // Build table body
            let tableBody = '';
            data.mahasiswa.forEach(function(mahasiswa) {
                let absensiCells = '';
                mahasiswa.absensi.forEach(function(abs) {
                    const statusClass = abs.status === 'Hadir' ? 'bg-green-100 text-green-800' :
                                      abs.status === 'Alpha' ? 'bg-red-100 text-red-800' :
                                      abs.status === 'Izin' ? 'bg-yellow-100 text-yellow-800' :
                                      'bg-blue-100 text-blue-800';
                    
                    const statusText = abs.status === 'Hadir' ? 'H' :
                                     abs.status === 'Alpha' ? 'A' :
                                     abs.status === 'Izin' ? 'I' : 'S';
                    
                    absensiCells += `<td class="px-3 py-4 text-center">
                        <span class="inline-block w-8 h-8 rounded-full ${statusClass} flex items-center justify-center text-xs font-semibold">${statusText}</span>
                    </td>`;
                });

                const persentaseClass = mahasiswa.persentase >= 80 ? 'text-green-600' :
                                      mahasiswa.persentase >= 75 ? 'text-yellow-600' : 'text-red-600';

                tableBody += `
                    <tr class="border-b border-slate-100 hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <span class="font-medium text-slate-900">${mahasiswa.nim}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-semibold text-xs">${mahasiswa.nama.charAt(0)}</span>
                                </div>
                                <span class="text-slate-900">${mahasiswa.nama}</span>
                            </div>
                        </td>
                        ${absensiCells}
                        <td class="px-6 py-4 text-center font-semibold text-green-600">${mahasiswa.total_hadir}</td>
                        <td class="px-6 py-4 text-center font-semibold text-red-600">${mahasiswa.total_alpha}</td>
                        <td class="px-6 py-4 text-center font-semibold text-yellow-600">${mahasiswa.total_izin}</td>
                        <td class="px-6 py-4 text-center font-semibold text-blue-600">${mahasiswa.total_sakit}</td>
                        <td class="px-6 py-4 text-center font-bold ${persentaseClass}">${mahasiswa.persentase}%</td>
                    </tr>
                `;
            });
            $('#laporanTableBody').html(tableBody);

            // Show laporan section
            $('#laporanSection').removeClass('hidden');
        });
    }

    // Export Excel
    $('#btnExportExcel').click(function() {
        if (selectedMatakuliah) {
            Swal.fire({
                icon: 'info',
                title: 'Mengunduh...',
                text: 'File Excel sedang dipersiapkan.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = `/admin/laporan/export/${selectedMatakuliah}`;
            });
        }
    });

    // Print
    $('#btnPrint').click(function() {
        window.print();
    });
});

// Print styles
const printStyles = `
    <style media="print">
        body * { visibility: hidden; }
        #laporanSection, #laporanSection * { visibility: visible; }
        #laporanSection { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
    </style>
`;
document.head.insertAdjacentHTML('beforeend', printStyles);
</script>
@endsection