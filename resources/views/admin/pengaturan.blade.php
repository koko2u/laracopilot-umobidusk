@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')
@section('page-description', 'Konfigurasi dan pengaturan sistem absensi')

@section('content')
<div class="space-y-6">
    <!-- Pengaturan Umum -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-slate-800">Pengaturan Umum</h2>
            <button id="btnSimpanPengaturan" class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Pengaturan
            </button>
        </div>

        <form id="formPengaturan" class="space-y-8">
            <!-- Informasi Institusi -->
            <div>
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                    </svg>
                    Informasi Institusi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama_institusi" class="block text-sm font-medium text-slate-700 mb-2">Nama Institusi</label>
                        <input type="text" id="nama_institusi" name="nama_institusi" value="{{ $settings['nama_institusi'] }}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="website" class="block text-sm font-medium text-slate-700 mb-2">Website</label>
                        <input type="url" id="website" name="website" value="{{ $settings['website'] }}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label for="alamat" class="block text-sm font-medium text-slate-700 mb-2">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $settings['alamat'] }}</textarea>
                    </div>
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-slate-700 mb-2">Telepon</label>
                        <input type="text" id="telepon" name="telepon" value="{{ $settings['telepon'] }}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ $settings['email'] }}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Pengaturan Akademik -->
            <div class="border-t border-slate-200 pt-8">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Pengaturan Akademik
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="tahun_akademik" class="block text-sm font-medium text-slate-700 mb-2">Tahun Akademik</label>
                        <input type="text" id="tahun_akademik" name="tahun_akademik" value="{{ $settings['tahun_akademik'] }}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="semester" class="block text-sm font-medium text-slate-700 mb-2">Semester</label>
                        <select id="semester" name="semester" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Ganjil" {{ $settings['semester'] == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ $settings['semester'] == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <div>
                        <label for="batas_alpha" class="block text-sm font-medium text-slate-700 mb-2">Batas Alpha</label>
                        <input type="number" id="batas_alpha" name="batas_alpha" value="{{ $settings['batas_alpha'] }}" min="1" max="10" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Pengaturan Waktu -->
            <div class="border-t border-slate-200 pt-8">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Pengaturan Waktu
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="jam_masuk" class="block text-sm font-medium text-slate-700 mb-2">Jam Masuk</label>
                        <input type="time" id="jam_masuk" name="jam_masuk" value="{{ $settings['jam_masuk'] }}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="jam_keluar" class="block text-sm font-medium text-slate-700 mb-2">Jam Keluar</label>
                        <input type="time" id="jam_keluar" name="jam_keluar" value="{{ $settings['jam_keluar'] }}" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Pengaturan Notifikasi -->
            <div class="border-t border-slate-200 pt-8">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM9 7H4l5-5v5zm6 0h5l-5-5v5zM9 17H4l5 5v-5z"/>
                    </svg>
                    Pengaturan Notifikasi
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-slate-800">Email Notification</h4>
                            <p class="text-sm text-slate-600">Kirim notifikasi melalui email</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="email_notification" name="email_notification" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-slate-800">SMS Notification</h4>
                            <p class="text-sm text-slate-600">Kirim notifikasi melalui SMS</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="sms_notification" name="sms_notification" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-slate-800">Auto Backup</h4>
                            <p class="text-sm text-slate-600">Backup otomatis data sistem</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="auto_backup" name="auto_backup" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Backup & Restore -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Backup Data -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                </svg>
                Backup Data
            </h3>
            <p class="text-slate-600 mb-4">Buat backup data sistem untuk keamanan</p>
            <button id="btnBackup" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                </svg>
                Backup Sekarang
            </button>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Informasi Sistem
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-slate-600">Versi Sistem:</span>
                    <span class="font-semibold text-slate-800">v2.1.0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Laravel Version:</span>
                    <span class="font-semibold text-slate-800">10.x</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">PHP Version:</span>
                    <span class="font-semibold text-slate-800">8.2</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Last Update:</span>
                    <span class="font-semibold text-slate-800">{{ date('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Simpan Pengaturan
    $('#btnSimpanPengaturan').click(function() {
        const formData = {
            nama_institusi: $('#nama_institusi').val(),
            alamat: $('#alamat').val(),
            telepon: $('#telepon').val(),
            email: $('#email').val(),
            website: $('#website').val(),
            tahun_akademik: $('#tahun_akademik').val(),
            semester: $('#semester').val(),
            batas_alpha: $('#batas_alpha').val(),
            jam_masuk: $('#jam_masuk').val(),
            jam_keluar: $('#jam_keluar').val(),
            email_notification: $('#email_notification').is(':checked'),
            sms_notification: $('#sms_notification').is(':checked'),
            auto_backup: $('#auto_backup').is(':checked')
        };

        $.ajax({
            url: "{{ route('admin.pengaturan.update') }}",
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        confirmButtonColor: '#10B981'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Terjadi kesalahan saat menyimpan pengaturan.',
                    confirmButtonColor: '#EF4444'
                });
            }
        });
    });

    // Backup Data
    $('#btnBackup').click(function() {
        Swal.fire({
            title: 'Konfirmasi Backup',
            text: 'Apakah Anda yakin ingin membuat backup data?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10B981',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Backup!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Simulasi proses backup
                Swal.fire({
                    title: 'Membuat Backup...',
                    text: 'Mohon tunggu, sistem sedang membuat backup data.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                setTimeout(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Backup Berhasil!',
                        text: 'Data sistem telah berhasil di-backup.',
                        confirmButtonColor: '#10B981'
                    });
                }, 3000);
            }
        });
    });

    // Form validation
    $('#formPengaturan input[required]').on('blur', function() {
        if ($(this).val() === '') {
            $(this).addClass('border-red-500').removeClass('border-slate-300');
        } else {
            $(this).addClass('border-slate-300').removeClass('border-red-500');
        }
    });
});
</script>
@endsection