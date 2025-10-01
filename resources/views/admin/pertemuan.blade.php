@extends('layouts.admin')

@section('title', 'Pertemuan - Admin SiAbsen')
@section('page-title', 'Manajemen Pertemuan')
@section('page-description', 'Kelola jadwal pertemuan dan rencana perkuliahan (1-16 pertemuan)')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Pertemuan</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['total_pertemuan'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Pertemuan Selesai</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['pertemuan_selesai'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Sedang Berlangsung</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['pertemuan_berlangsung'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Rata-rata Kehadiran</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['rata_rata_kehadiran'] }}%</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Actions Bar -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div class="flex flex-col sm:flex-row gap-4">
        <button onclick="openCreateModal()" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Buat Pertemuan</span>
        </button>
        <button onclick="bulkSchedule()" class="bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 00-2 2v2a2 2 0 002 2m14-4V7a2 2 0 00-2-2H5a2 2 0 00-2 2v2"/>
            </svg>
            <span>Jadwal 16 Pertemuan</span>
        </button>
        <button class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-6 py-3 rounded-lg font-medium transition-all duration-300 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Export Jadwal</span>
        </button>
    </div>
    
    <div class="flex items-center space-x-4">
        <select class="border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option>Semua Mata Kuliah</option>
            <option>Algoritma Pemrograman</option>
            <option>Basis Data</option>
            <option>Web Programming</option>
            <option>Machine Learning</option>
        </select>
        <select class="border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option>Semua Status</option>
            <option>Selesai</option>
            <option>Berlangsung</option>
            <option>Terjadwal</option>
        </select>
    </div>
</div>

<!-- Pertemuan Table -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="text-left py-4 px-4 font-semibold text-slate-700">Pertemuan</th>
                        <th class="text-left py-4 px-4 font-semibold text-slate-700">Mata Kuliah</th>
                        <th class="text-left py-4 px-4 font-semibold text-slate-700">Tanggal & Waktu</th>
                        <th class="text-left py-4 px-4 font-semibold text-slate-700">Materi</th>
                        <th class="text-left py-4 px-4 font-semibold text-slate-700">Kehadiran</th>
                        <th class="text-left py-4 px-4 font-semibold text-slate-700">Status</th>
                        <th class="text-left py-4 px-4 font-semibold text-slate-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['pertemuan'] as $pertemuan)
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors duration-200">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                    <span class="text-white font-bold text-sm">{{ $pertemuan['pertemuan'] }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-800">Pertemuan {{ $pertemuan['pertemuan'] }}</p>
                                    <p class="text-xs text-slate-500">ID: {{ $pertemuan['id'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <div>
                                <p class="font-medium text-slate-800">{{ $pertemuan['mata_kuliah'] }}</p>
                                <p class="text-sm text-slate-500">Semester Ganjil 2024</p>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <div>
                                <p class="font-medium text-slate-800">{{ date('d M Y', strtotime($pertemuan['tanggal'])) }}</p>
                                <p class="text-sm text-slate-500">{{ $pertemuan['waktu'] }}</p>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <p class="text-slate-800">{{ $pertemuan['materi'] }}</p>
                        </td>
                        <td class="py-4 px-4">
                            @if($pertemuan['status'] !== 'Terjadwal')
                            <div>
                                <p class="font-medium text-slate-800">{{ $pertemuan['kehadiran'] }}</p>
                                @php
                                    $parts = explode('/', $pertemuan['kehadiran']);
                                    $hadir = (int)$parts[0];
                                    $total = (int)$parts[1];
                                    $percentage = $total > 0 ? ($hadir / $total) * 100 : 0;
                                @endphp
                                <div class="w-full bg-slate-200 rounded-full h-2 mt-1">
                                    <div class="bg-gradient-to-r from-green-400 to-green-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                            @else
                            <span class="text-slate-400">Belum dimulai</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                {{ $pertemuan['status'] === 'Selesai' ? 'bg-green-100 text-green-700' : 
                                   ($pertemuan['status'] === 'Berlangsung' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }}">
                                {{ $pertemuan['status'] }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-2">
                                @if($pertemuan['status'] === 'Terjadwal')
                                <button onclick="startClass({{ $pertemuan['id'] }})" class="text-green-600 hover:text-green-800 transition-colors duration-200" title="Mulai Kelas">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </button>
                                @elseif($pertemuan['status'] === 'Berlangsung')
                                <button onclick="goToAbsensi({{ $pertemuan['id'] }})" class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="Kelola Absensi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </button>
                                @else
                                <button onclick="viewReport({{ $pertemuan['id'] }})" class="text-purple-600 hover:text-purple-800 transition-colors duration-200" title="Lihat Laporan">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </button>
                                @endif
                                
                                <button onclick="editPertemuan({{ $pertemuan['id'] }})" class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                
                                <button onclick="deletePertemuan({{ $pertemuan['id'] }})" class="text-red-600 hover:text-red-800 transition-colors duration-200" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Meeting Modal -->
<div id="createModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-800">Buat Pertemuan Baru</h3>
            <button onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Mata Kuliah</label>
                <select class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option>Pilih Mata Kuliah</option>
                    <option>Algoritma Pemrograman</option>
                    <option>Basis Data</option>
                    <option>Web Programming</option>
                    <option>Machine Learning</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Pertemuan Ke-</label>
                <select class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @for($i = 1; $i <= 16; $i++)
                    <option value="{{ $i }}">Pertemuan {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal</label>
                <input type="date" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Waktu Mulai</label>
                    <input type="time" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Waktu Selesai</label>
                    <input type="time" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Materi Perkuliahan</label>
                <input type="text" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Contoh: Sorting Algorithms">
            </div>
            <div class="flex space-x-4 pt-4">
                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                    Buat Pertemuan
                </button>
                <button type="button" onclick="closeCreateModal()" class="flex-1 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
    document.getElementById('createModal').classList.add('flex');
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
    document.getElementById('createModal').classList.remove('flex');
}

function bulkSchedule() {
    if (confirm('Apakah Anda ingin membuat jadwal 16 pertemuan sekaligus untuk mata kuliah yang dipilih?')) {
        alert('Berhasil membuat jadwal 16 pertemuan! Silakan periksa dan sesuaikan jadwal sesuai kebutuhan.');
    }
}

function startClass(id) {
    if (confirm('Mulai pertemuan sekarang? Status akan berubah menjadi "Berlangsung" dan absensi akan terbuka.')) {
        alert('Pertemuan dimulai! Mahasiswa sekarang dapat melakukan absensi.');
    }
}

function goToAbsensi(id) {
    window.location.href = '{{ route("admin.absensi") }}';
}

function viewReport(id) {
    alert('Lihat laporan pertemuan dengan ID: ' + id);
}

function editPertemuan(id) {
    alert('Edit pertemuan dengan ID: ' + id);
}

function deletePertemuan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pertemuan ini?')) {
        alert('Pertemuan dengan ID: ' + id + ' telah dihapus');
    }
}
</script>
@endsection