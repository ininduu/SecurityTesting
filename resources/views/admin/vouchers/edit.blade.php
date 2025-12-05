<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Voucher Edit') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg p-6">
                <form id="edit-voucher-form" action="{{ route('admin.vouchers.update', $voucher) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="siswa_id" class="block text-gray-700 font-medium mb-2">Select Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-control w-full p-2 border rounded" required>
                            @foreach ($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ $siswa->id == $voucher->siswa_id ? 'selected' : '' }}>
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
                        <input type="number" name="saldo" id="saldo" class="form-control w-full p-2 border rounded" value="{{ $voucher->saldo }}" required>
                        @error('saldo')
                            <div class="text-red-500 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="tanggal_berlaku" class="block text-gray-700 font-medium mb-2">Voucher Expiry Date</label>
                        <input type="date" name="tanggal_berlaku" id="tanggal_berlaku" class="form-control w-full p-2 border rounded" value="{{ \Carbon\Carbon::parse($voucher->tanggal_berlaku)->format('Y-m-d') }}" required>
                        @error('tanggal_berlaku')
                            <div class="text-red-500 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex gap-4 mt-6"> 
                        
                        <button type="submit" class="btn-update-voucher px-6 py-2 flex items-center gap-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <span>Update</span>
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
            const form = document.getElementById('edit-voucher-form');

            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Konfirmasi Perubahan',
                    text: "Apakah Anda yakin ingin menyimpan perubahan pada voucher ini? Data akan diperbarui.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4CAF50',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan Perubahan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Memproses...',
                            text: 'Mohon tunggu sebentar saat data disimpan.',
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
        
        .btn-update-voucher {
            background-color: #4CAF50;
            color: white;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-update-voucher:hover {
            background-color: #45a049;
        }

        .btn-back-to-list {
            background-color: #f44336;
            color: white;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-back-to-list:hover {
            background-color: #e53935;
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