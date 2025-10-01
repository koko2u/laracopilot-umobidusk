@extends('layouts.admin')

@section('title', 'Manajemen Mahasiswa')
@section('page-title', 'Manajemen Mahasiswa')
@section('page-description', 'Kelola data mahasiswa dan informasi akademik')

@section('content')
<div class="space-y-6">
    <!-- Header dengan tombol tambah -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">Daftar Mahasiswa</h2>
            <p class="text-slate-600">Total: {{ count($mahasiswa) }} mahasiswa terdaftar</p>
        </div>
        <button id="btnTambahMahasiswa" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
            <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah Mahasiswa
        </button>
    </div>

    <!-- Tabel Mahasiswa -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800">Data Mahasiswa</h3>
                <div class="flex items-center space-x-3">
                    <input type="text" id="searchMahasiswa" placeholder="Cari mahasiswa..." class="px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <select id="filterJurusan" class="px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Jurusan</option>
                        @foreach($jurusan as $j)
                        <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama Mahasiswa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Jurusan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Semester</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mahasiswaTableBody" class="bg-white divide-y divide-slate-200">
                    @foreach($mahasiswa as $mhs)
                    <tr class="hover:bg-slate-50 mahasiswa-row" data-jurusan="{{ $mhs['jurusan'] }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-slate-900">{{ $mhs['nim'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-semibold text-sm">{{ substr($mhs['nama'], 0, 1) }}</span>
                                </div>
                                <span class="text-sm font-medium text-slate-900 mahasiswa-nama">{{ $mhs['nama'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-slate-600">{{ $mhs['jurusan'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-slate-600">{{ $mhs['semester'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $mhs['status'] == 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $mhs['status'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button class="text-blue-600 hover:text-blue-900 font-semibold">Edit</button>
                            <button class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Mahasiswa -->
<div id="modalTambahMahasiswa" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
        <div class="p-6 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-semibold text-slate-800">Tambah Mahasiswa Baru</h3>
                <button id="btnCloseModal" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <form id="formTambahMahasiswa" class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nim" class="block text-sm font-medium text-slate-700 mb-2">NIM *</label>
                    <input type="text" id="nim" name="nim" required class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan NIM">
                </div>
                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap *</label>
                    <input type="text" id="nama" name="nama" required class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan nama lengkap">
                </div>
                <div>
                    <label for="jurusan" class="block text-sm font-medium text-slate-700 mb-2">Jurusan *</label>
                    <select id="jurusan" name="jurusan" required class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Jurusan</option>
                        @foreach($jurusan as $j)
                        <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="semester" class="block text-sm font-medium text-slate-700 mb-2">Semester *</label>
                    <select id="semester" name="semester" required class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Semester</option>
                        @for($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}">Semester {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan email">
                </div>
                <div>
                    <label for="telepon" class="block text-sm font-medium text-slate-700 mb-2">No. Telepon</label>
                    <input type="text" id="telepon" name="telepon" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan nomor telepon">
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-200">
                <button type="button" id="btnBatalTambah" class="px-6 py-3 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Mahasiswa
                </button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Modal Controls
    $('#btnTambahMahasiswa').click(function() {
        $('#modalTambahMahasiswa').removeClass('hidden').addClass('flex');
    });

    $('#btnCloseModal, #btnBatalTambah').click(function() {
        $('#modalTambahMahasiswa').addClass('hidden').removeClass('flex');
        $('#formTambahMahasiswa')[0].reset();
    });

    // Form Submit
    $('#formTambahMahasiswa').submit(function(e) {
        e.preventDefault();
        
        const formData = {
            nim: $('#nim').val(),
            nama: $('#nama').val(),
            jurusan: $('#jurusan').val(),
            semester: $('#semester').val(),
            email: $('#email').val(),
            telepon: $('#telepon').val()
        };

        $.ajax({
            url: "{{ route('admin.mahasiswa.store') }}",
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        confirmButtonColor: '#3B82F6'
                    }).then(() => {
                        // Add to table
                        const newRow = `
                            <tr class="hover:bg-slate-50 mahasiswa-row" data-jurusan="${formData.jurusan}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-slate-900">${formData.nim}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white font-semibold text-sm">${formData.nama.charAt(0)}</span>
                                        </div>
                                        <span class="text-sm font-medium text-slate-900 mahasiswa-nama">${formData.nama}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-slate-600">${formData.jurusan}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-slate-600">${formData.semester}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <button class="text-blue-600 hover:text-blue-900 font-semibold">Edit</button>
                                    <button class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                                </td>
                            </tr>
                        `;
                        $('#mahasiswaTableBody').prepend(newRow);
                        
                        // Close modal and reset form
                        $('#modalTambahMahasiswa').addClass('hidden').removeClass('flex');
                        $('#formTambahMahasiswa')[0].reset();
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Terjadi kesalahan saat menyimpan data.',
                    confirmButtonColor: '#EF4444'
                });
            }
        });
    });

    // Search functionality
    $('#searchMahasiswa').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.mahasiswa-row').each(function() {
            const nama = $(this).find('.mahasiswa-nama').text().toLowerCase();
            const nim = $(this).find('td:first-child span').text().toLowerCase();
            
            if (nama.includes(searchTerm) || nim.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Filter functionality
    $('#filterJurusan').change(function() {
        const selectedJurusan = $(this).val();
        
        $('.mahasiswa-row').each(function() {
            if (selectedJurusan === '' || $(this).data('jurusan') === selectedJurusan) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
});
</script>
@endsection