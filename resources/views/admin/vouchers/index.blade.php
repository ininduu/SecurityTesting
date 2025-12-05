<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Voucher List') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="flex justify-between items-center mb-4">
                    
                    <a href="{{ route('admin.vouchers.create') }}" 
                    class="inline-flex items-center px-4 py-2" 
                    style="background-color: #28a745; color: white; border-radius: 0.375rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); transition: background-color 0.3s;">
                        Create
                    </a>

                    <div class="flex gap-4"> 
                        
                        <form id="reset-all-form" action="{{ route('admin.vouchers.reset.all') }}" method="POST">
                            @csrf
                            <button type="button" id="reset-all-btn"
                                    class="inline-flex items-center px-4 py-2" 
                                    style="background-color: #17a2b8; color: white; border-radius: 0.375rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); transition: background-color 0.3s;">
                                Reset All
                            </button>
                        </form>
                    
                        <a href="{{ route('admin.dashboard') }}" 
                            class="inline-flex items-center px-4 py-2" 
                            style="background-color: #6c757d; color: white; border-radius: 0.375rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); transition: background-color 0.3s;">
                            Kembali
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="px-6 py-3 text-left">Siswa</th>
                                <th class="px-6 py-3 text-left">Saldo</th>
                                <th class="px-6 py-3 text-left">Sisa Saldo</th>
                                <th class="px-6 py-3 text-left">Tanggal Berlaku</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 text-sm divide-y divide-gray-200">
                            @foreach ($vouchers as $voucher)
                                <tr>
                                    <td class="px-6 py-4">{{ $voucher->siswa->nama_siswa }}</td>
                                    <td class="px-6 py-4">{{ number_format($voucher->saldo, 2) }}</td>
                                    <td class="px-6 py-4">{{ number_format($voucher->sisa_saldo, 2) }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($voucher->tanggal_berlaku)->format('d-m-Y') }}</td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            
                                            <a href="{{ route('admin.vouchers.show', $voucher) }}" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium" 
                                                style="background-color: #007bff; color: white; border-radius: 0.375rem;">
                                                Lihat
                                            </a>
                                            <a href="{{ route('admin.vouchers.edit', $voucher) }}" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium" 
                                                style="background-color: #ffc107; color: white; border-radius: 0.375rem;">
                                                Edit
                                            </a>
                                            
                                            <form id="delete-form-{{ $voucher->id }}" action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" class="inline-block delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        class="inline-flex items-center px-2 py-1 delete-btn text-xs font-medium" 
                                                        data-id="{{ $voucher->id }}"
                                                        data-siswa="{{ $voucher->siswa->nama_siswa }}"
                                                        style="background-color: #dc3545; color: white; border-radius: 0.375rem;">
                                                    Hapus
                                                </button>
                                            </form>
                                            
                                            <form id="reset-form-{{ $voucher->id }}" action="{{ route('admin.vouchers.reset', $voucher) }}" method="POST" class="inline-block reset-form">
                                                @csrf
                                                <button type="button" 
                                                        class="inline-flex items-center px-2 py-1 reset-btn text-xs font-medium" 
                                                        data-id="{{ $voucher->id }}"
                                                        data-siswa="{{ $voucher->siswa->nama_siswa }}"
                                                        style="background-color: #17a2b8; color: white; border-radius: 0.375rem;">
                                                    Reset
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            const resetAllBtn = document.getElementById('reset-all-btn');
            const resetAllForm = document.getElementById('reset-all-form');

            if (resetAllBtn) {
                resetAllBtn.addEventListener('click', function () {
                    Swal.fire({
                        title: 'Konfirmasi Reset Semua',
                        text: "Apakah Anda yakin ingin mengatur ulang semua saldo voucher ke saldo awal mereka? Tindakan ini tidak dapat dibatalkan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#17a2b8', 
                        cancelButtonColor: '#6c757d', 
                        confirmButtonText: 'Ya, Reset Semua!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Memproses...',
                                text: 'Mohon tunggu sebentar.',
                                didOpen: () => {
                                    Swal.showLoading();
                                    resetAllForm.submit();
                                }
                            });
                        }
                    })
                });
            }

            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const voucherId = this.getAttribute('data-id');
                    const siswaName = this.getAttribute('data-siswa');
                    const form = document.getElementById(`delete-form-${voucherId}`);

                    Swal.fire({
                        title: 'Konfirmasi Penghapusan',
                        text: `Yakin ingin menghapus voucher milik siswa ${siswaName}? Tindakan ini tidak dapat dibatalkan.`,
                        icon: 'error', 
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545', 
                        cancelButtonColor: '#6c757d', 
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Menghapus...',
                                text: 'Mohon tunggu sebentar.',
                                didOpen: () => {
                                    Swal.showLoading();
                                    form.submit();
                                }
                            });
                        }
                    })
                });
            });

            document.querySelectorAll('.reset-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const voucherId = this.getAttribute('data-id');
                    const siswaName = this.getAttribute('data-siswa');
                    const form = document.getElementById(`reset-form-${voucherId}`);

                    Swal.fire({
                        title: 'Konfirmasi Reset Saldo',
                        text: `Yakin ingin mengatur ulang saldo voucher milik siswa ${siswaName} ke saldo awal?`,
                        icon: 'warning', 
                        showCancelButton: true,
                        confirmButtonColor: '#17a2b8', 
                        cancelButtonColor: '#6c757d', 
                        confirmButtonText: 'Ya, Reset Saldo!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Memproses...',
                                text: 'Mohon tunggu sebentar.',
                                didOpen: () => {
                                    Swal.showLoading();
                                    form.submit();
                                }
                            });
                        }
                    })
                });
            });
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
    </style>
    
    <footer class="bg-gray-800 text-white text-center py-6 fixed-footer">
        <div class="container mx-auto">
            <p class="text-sm">© 2024 Kelompok 2. All Rights Reserved.</p>
            <p class="text-sm">Alamat: Jl. Serayu, Kota Madiun, Jawa Timur</p>
            <p class="text-sm">Telepon: (021) 123-4567 | Email: pensis@kelompok7.com</p>
        </div>
    </footer>
</x-app-layout>