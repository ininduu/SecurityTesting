<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Create New Voucher') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg p-6">
                <form id="create-voucher-form" action="{{ route('admin.vouchers.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="siswa_id" class="block text-gray-700 font-medium mb-2">Select Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-control w-full p-2 border rounded" required>
                            <option value="" disabled selected>Select a student</option>
                            @foreach ($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama_siswa }}
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id')
                            <div class="text-red-500 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="saldo" class="block text-gray-700 font-medium mb-2">Voucher Saldo</label>
                        <input type="number" name="saldo" id="saldo" class="form-control w-full p-2 border rounded" value="{{ old('saldo', 15000) }}" required>
                        @error('saldo')
                            <div class="text-red-500 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="tanggal_berlaku" class="block text-gray-700 font-medium mb-2">Voucher Expiry Date</label>
                        <input type="date" name="tanggal_berlaku" id="tanggal_berlaku" class="form-control w-full p-2 border rounded" value="{{ old('tanggal_berlaku', \Carbon\Carbon::today()->toDateString()) }}" required>
                        @error('tanggal_berlaku')
                            <div class="text-red-500 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex gap-4 mt-6"> 
                        
                        <button type="button" id="submit-voucher-btn" class="btn-create-voucher px-6 py-2 flex items-center gap-2"> 
                            <span>Create</span>
                        </button>
                    
                        <a href="{{ route('admin.vouchers.index') }}" class="inline-flex items-center px-4 py-2 ml-auto" 
                        style="background-color: #6c757d; color: white; border-radius: 0.375rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); transition: background-color 0.3s;">
                            <span>Kembali</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('create-voucher-form');
            const submitBtn = document.getElementById('submit-voucher-btn');
            const siswaIdInput = document.getElementById('siswa_id');
            const saldoInput = document.getElementById('saldo'); 
            const tanggalBerlakuInput = document.getElementById('tanggal_berlaku'); 

            submitBtn.addEventListener('click', function(event) {

                let errorMessage = '';
                let fieldToFocus = null;

                const siswaIdValue = siswaIdInput.value;
                const saldoValue = saldoInput.value.trim();
                const tanggalBerlakuValue = tanggalBerlakuInput.value.trim();

                if (!siswaIdValue || siswaIdValue === "") {
                    errorMessage = 'Kolom "Select Siswa" wajib dipilih.';
                    fieldToFocus = siswaIdInput;
                }
                else if (!saldoValue) {
                    errorMessage = 'Kolom Voucher Saldo wajib diisi.';
                    fieldToFocus = saldoInput;
                }
                else if (parseFloat(saldoValue) <= 0) {
                    errorMessage = 'Voucher Saldo harus bernilai lebih dari 0.';
                    fieldToFocus = saldoInput;
                }
                else if (!tanggalBerlakuValue) {
                    errorMessage = 'Kolom Voucher Expiry Date wajib diisi.';
                    fieldToFocus = tanggalBerlakuInput;
                }

                if (errorMessage) {
                    Swal.fire({
                        title: 'Peringatan',
                        text: errorMessage,
                        icon: 'warning',
                        confirmButtonText: 'Oke',
                        confirmButtonColor: '#f59e0b'
                    }).then(() => {
                        if (fieldToFocus) {
                            fieldToFocus.focus();
                        }
                    });
                    return;
                }
                
                Swal.fire({
                    title: 'Konfirmasi Pembuatan Voucher',
                    text: "Apakah Anda yakin ingin membuat voucher baru dengan data ini?",
                    icon: 'question', 
                    showCancelButton: true,
                    confirmButtonColor: '#4CAF50',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Buat Voucher!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Memproses...',
                            text: 'Mohon tunggu sebentar saat voucher dibuat.',
                            didOpen: () => {
                                Swal.showLoading();
                                form.submit();
                            }
                        });
                    }
                });
            });

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2500 
                });
            @endif
        });
    </script>

    <style>
        .fixed-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 100;
        }

        @media (min-width: 640px) {
            main {
                padding-bottom: 96px !important;
            }
        }
        
        .btn-create-voucher {
            background-color: #4CAF50;
            color: white;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-create-voucher:hover {
            background-color: #45a049;
        }

        .btn-back-to-list {
            background-color: #6c757d;
            color: white;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-back-to-list:hover {
            background-color: #5a6268;
        }
    </style>
    
    <footer class="bg-gray-800 text-white text-center py-6 fixed-footer">
        <div class="container mx-auto">
            <p class="text-sm">© 2024 Kelompok 2. All Rights Reserved.</p>
            <p class="text-sm">Alamat: Jl. Serayu, Kota Madiun, Jawa Timur</p>
            <p class="text-sm">Telepon: (021) 123-4567 | Email: pensis@kelompok7.com</p>
        </div>
    </footer>
</x-app-layout>