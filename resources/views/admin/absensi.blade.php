@extends('layouts.admin')

@section('title', 'Manajemen Absensi')
@section('page-title', 'Manajemen Absensi')
@section('page-description', 'Kelola absensi mahasiswa per mata kuliah dan pertemuan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h2 class="text-xl font-semibold text-slate-800 mb-4">Input Absensi Mahasiswa</h2>
        
        <!-- Step 1: Pilih Mata Kuliah -->
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-3">1. Pilih Mata Kuliah</label>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($matakuliah as $mk)
                    <div class="matakuliah-card border border-slate-200 rounded-lg p-4 hover:border-blue-500 hover:shadow-md transition-all duration-300 cursor-pointer" data-id="{{ $mk['id'] }}">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-semibold text-slate-800">{{ $mk['nama'] }}</h3>
                                <p class="text-sm text-slate-600">{{ $mk['kode'] }}</p>
                                <p class="text-xs text-slate-500 mt-1">{{ $mk['dosen'] }}</p>
                            </div>
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $mk['sks'] }} SKS</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Step 2: Pilih Pertemuan -->
            <div id="pertemuanSection" class="hidden">
                <label class="block text-sm font-medium text-slate-700 mb-3">2. Pilih Pertemuan</label>
                <div id="pertemuanContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Pertemuan cards will be loaded here -->
                </div>
            </div>

            <!-- Step 3: Input Absensi -->
            <div id="absensiSection" class="hidden">
                <label class="block text-sm font-medium text-slate-700 mb-3">3. Input Absensi Mahasiswa</label>
                <div class="bg-slate-50 rounded-lg p-6">
                    <div id="absensiInfo" class="mb-6">
                        <!-- Info mata kuliah dan pertemuan -->
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full bg-white rounded-lg shadow-sm">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">NIM</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Nama Mahasiswa</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 uppercase">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody id="mahasiswaAbsensiTable">
                                <!-- Mahasiswa data will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button id="btnSimpanAbsensi" class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Absensi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let selectedMatakuliah = null;
    let selectedPertemuan = null;

    // Select Mata Kuliah
    $('.matakuliah-card').click(function() {
        $('.matakuliah-card').removeClass('border-blue-500 bg-blue-50');
        $(this).addClass('border-blue-500 bg-blue-50');
        
        selectedMatakuliah = $(this).data('id');
        loadPertemuan(selectedMatakuliah);
        
        $('#pertemuanSection').removeClass('hidden');
        $('#absensiSection').addClass('hidden');
    });

    // Load Pertemuan
    function loadPertemuan(matakuliahId) {
        $.get(`/admin/absensi/pertemuan/${matakuliahId}`, function(data) {
            let html = '';
            data.forEach(function(pertemuan) {
                const statusClass = pertemuan.status === 'Selesai' ? 'bg-green-100 text-green-800' : 
                                  pertemuan.status === 'Berlangsung' ? 'bg-yellow-100 text-yellow-800' : 
                                  'bg-slate-100 text-slate-600';
                
                html += `
                    <div class="pertemuan-card border border-slate-200 rounded-lg p-4 hover:border-emerald-500 hover:shadow-md transition-all duration-300 cursor-pointer" data-id="${pertemuan.id}">
                        <div class="text-center">
                            <h3 class="font-semibold text-slate-800">Pertemuan ${pertemuan.pertemuan}</h3>
                            <p class="text-sm text-slate-600 mt-1">${pertemuan.tanggal}</p>
                            <p class="text-xs text-slate-500 mt-2">${pertemuan.materi}</p>
                            <span class="inline-block mt-3 text-xs px-2 py-1 rounded-full ${statusClass}">${pertemuan.status}</span>
                        </div>
                    </div>
                `;
            });
            $('#pertemuanContainer').html(html);
        });
    }

    // Select Pertemuan
    $(document).on('click', '.pertemuan-card', function() {
        $('.pertemuan-card').removeClass('border-emerald-500 bg-emerald-50');
        $(this).addClass('border-emerald-500 bg-emerald-50');
        
        selectedPertemuan = $(this).data('id');
        loadMahasiswaAbsensi(selectedMatakuliah, selectedPertemuan);
        
        $('#absensiSection').removeClass('hidden');
    });

    // Load Mahasiswa for Absensi
    function loadMahasiswaAbsensi(matakuliahId, pertemuanId) {
        $.get(`/admin/absensi/mahasiswa/${matakuliahId}/${pertemuanId}`, function(data) {
            let html = '';
            data.forEach(function(mahasiswa, index) {
                html += `
                    <tr class="border-b border-slate-100">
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
                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-4">
                                <label class="flex items-center">
                                    <input type="radio" name="absensi_${mahasiswa.id}" value="Hadir" ${mahasiswa.status === 'Hadir' ? 'checked' : ''} class="text-green-600 focus:ring-green-500">
                                    <span class="ml-2 text-sm text-green-600 font-medium">Hadir</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="absensi_${mahasiswa.id}" value="Alpha" ${mahasiswa.status === 'Alpha' ? 'checked' : ''} class="text-red-600 focus:ring-red-500">
                                    <span class="ml-2 text-sm text-red-600 font-medium">Alpha</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="absensi_${mahasiswa.id}" value="Izin" ${mahasiswa.status === 'Izin' ? 'checked' : ''} class="text-yellow-600 focus:ring-yellow-500">
                                    <span class="ml-2 text-sm text-yellow-600 font-medium">Izin</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="absensi_${mahasiswa.id}" value="Sakit" ${mahasiswa.status === 'Sakit' ? 'checked' : ''} class="text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-blue-600 font-medium">Sakit</span>
                                </label>
                            </div>
                        </td>
                    </tr>
                `;
            });
            $('#mahasiswaAbsensiTable').html(html);
            
            // Update info
            const matakuliahName = $('.matakuliah-card.border-blue-500 h3').text();
            const pertemuanInfo = $('.pertemuan-card.border-emerald-500 h3').text();
            const tanggal = $('.pertemuan-card.border-emerald-500 p').first().text();
            
            $('#absensiInfo').html(`
                <div class="bg-white rounded-lg p-4 border border-slate-200">
                    <h4 class="font-semibold text-slate-800">${matakuliahName}</h4>
                    <p class="text-sm text-slate-600">${pertemuanInfo} - ${tanggal}</p>
                </div>
            `);
        });
    }

    // Save Absensi
    $('#btnSimpanAbsensi').click(function() {
        const absensiData = [];
        
        $('#mahasiswaAbsensiTable tr').each(function() {
            const nim = $(this).find('td:first-child span').text();
            const nama = $(this).find('td:nth-child(2) span:last-child').text();
            const status = $(this).find('input[type="radio"]:checked').val();
            
            if (status) {
                absensiData.push({
                    nim: nim,
                    nama: nama,
                    status: status
                });
            }
        });

        if (absensiData.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: 'Mohon pilih status kehadiran untuk semua mahasiswa.',
                confirmButtonColor: '#F59E0B'
            });
            return;
        }

        $.ajax({
            url: "{{ route('admin.absensi.store') }}",
            method: 'POST',
            data: {
                matakuliah_id: selectedMatakuliah,
                pertemuan_id: selectedPertemuan,
                absensi: absensiData
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Reset form
                        $('.matakuliah-card').removeClass('border-blue-500 bg-blue-50');
                        $('.pertemuan-card').removeClass('border-emerald-500 bg-emerald-50');
                        $('#pertemuanSection, #absensiSection').addClass('hidden');
                        selectedMatakuliah = null;
                        selectedPertemuan = null;
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Terjadi kesalahan saat menyimpan absensi.',
                    confirmButtonColor: '#EF4444'
                });
            }
        });
    });
});
</script>
@endsection