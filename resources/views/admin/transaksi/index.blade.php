<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Daftar Transaksi') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <div class="min-h-screen flex flex-col"> 

        <main class="flex-grow p-6 pb-24"> <div class="flex justify-end mb-4 gap-4">
                
                <form id="reset-all-form" action="{{ route('admin.transaksi.reset') }}" method="POST" style="display: inline-block;">
                    @csrf
                    <button type="button" id="reset-all-btn" class="inline-flex items-center px-4 py-2 ml-4 rounded-md text-white shadow transition duration-300" 
                    style="background-color: #17a2b8;"
                    onmouseover="this.style.backgroundColor='#138799';"
                    onmouseout="this.style.backgroundColor='#17a2b8';">
                        Reset all
                    </button>
                </form>
            
                <a href="{{ route('admin.dashboard') }}" 
                class="inline-flex items-center px-4 py-2 rounded-md text-white shadow transition duration-300" 
                style="background-color: #6c757d;"
                onmouseover="this.style.backgroundColor='#5a6268';"
                onmouseout="this.style.backgroundColor='#6c757d';">
                    Kembali
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg pb-20"> 
                <table class="table-auto w-full text-left border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Nama Siswa</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Jumlah Pengurangan</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Sisa Saldo</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Tanggal Transaksi</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksis as $transaksi)
                        <tr class="border-b">
                            <td class="px-6 py-4 text-gray-700">{{ $transaksi->voucher->siswa->nama_siswa }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ number_format($transaksi->jumlah_pengurangan, 2) }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ number_format($transaksi->sisa_saldo, 2) }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $transaksi->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center mt-4">
                                    <form id="cancel-form-{{ $transaksi->id }}" action="{{ route('admin.transaksi.destroy', $transaksi->id) }}" method="POST" class="inline-block cancel-transaksi-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                                class="inline-flex items-center px-3 py-1 text-center btn-cancel-transaksi cancel-transaksi-btn" 
                                                data-id="{{ $transaksi->id }}"
                                                data-siswa="{{ $transaksi->voucher->siswa->nama_siswa }}">
                                            Cancel Transaksi
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if ($transaksis->isEmpty())
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada data transaksi yang tersedia.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </main>
        
        <footer class="bg-gray-800 text-white text-center py-6 fixed-footer">
            <div class="container mx-auto">
                <p class="text-sm">© 2024 Kelompok 2. All Rights Reserved.</p>
                <p class="text-sm">Alamat: Jl. Serayu, Kota Madiun, Jawa Timur</p>
                <p class="text-sm">Telepon: (021) 123-4567 | Email: pensis@kelompok7.com</p>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            const resetAllBtn = document.getElementById('reset-all-btn');
            const resetAllForm = document.getElementById('reset-all-form');

            if (resetAllBtn) {
                resetAllBtn.addEventListener('click', function () {
                    Swal.fire({
                        title: 'Konfirmasi Reset Semua Transaksi',
                        text: "Apakah Anda yakin ingin menghapus semua daftar transaksi ini? Tindakan ini tidak dapat dibatalkan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545', 
                        cancelButtonColor: '#6c757d', 
                        confirmButtonText: 'Ya, Hapus Semua!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Memproses...',
                                text: 'Menghapus data transaksi...',
                                didOpen: () => {
                                    Swal.showLoading();
                                    resetAllForm.submit(); 
                                }
                            });
                        }
                    })
                });
            }

            document.querySelectorAll('.cancel-transaksi-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const transaksiId = this.getAttribute('data-id');
                    const siswaName = this.getAttribute('data-siswa');
                    const form = document.getElementById(`cancel-form-${transaksiId}`);

                    Swal.fire({
                        title: 'Konfirmasi Pembatalan Transaksi',
                        text: `Yakin ingin membatalkan transaksi milik siswa ${siswaName}? Saldo voucher akan dikembalikan.`,
                        icon: 'question', 
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545', 
                        cancelButtonColor: '#6c757d', 
                        confirmButtonText: 'Ya, Batalkan!',
                        cancelButtonText: 'Tidak, Jangan Batalkan'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Memproses...',
                                text: 'Membatalkan transaksi...',
                                didOpen: () => {
                                    Swal.showLoading();
                                    form.submit(); 
                                }
                            });
                        }
                    })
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
        
        .table-auto th, .table-auto td {
            border: 1px solid #E5E7EB;
        }

        .table-auto tbody tr:nth-child(even) {
            background-color: #F9FAFB;
        }

        .table-auto th {
            background-color: #F3F4F6;
            color: #4B5563;
        }

        .btn-cancel-transaksi {
            display: inline-flex;
            align-items: center;
            font-size: 14px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
            color: white; 
            background-color: #cd3a3a; 
            border: none; 
        }

        .btn-cancel-transaksi:hover {
            background-color: #E53E3E; 
        }
    </style>
</x-app-layout>