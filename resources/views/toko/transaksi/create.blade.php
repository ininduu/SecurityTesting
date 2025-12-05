<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Transaksi Baru') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="form-container">
        <form id="transaksiForm" action="{{ route('toko.transaksi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="siswa_id" value="{{ $siswa->id ?? '' }}">

            <div class="mb-3">
                <label for="namaSiswa" class="form-label">Nama Siswa</label>
                <input type="text" id="namaSiswa" class="form-control" value="{{ $siswa->nama_siswa ?? 'N/A' }}" readonly>
            </div>

            <div class="mb-3">
                <label for="jumlahPengurangan" class="form-label">Jumlah Pengurangan</label>
                <input type="number" name="jumlah_pengurangan" id="jumlahPengurangan"
                       class="form-control" min="0.01" step="0.01" value="{{ old('jumlah_pengurangan') }}">
            </div>

            <button type="button" id="submit-transaksi-btn" class="btn btn-primary">Proses Transaksi</button>
            <a href="{{ route('toko.transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <footer class="bg-gray-800 text-white text-center py-6 fixed-footer">
        <div class="container mx-auto">
            <p class="text-sm">© 2024 Kelompok 2. All Rights Reserved.</p>
            <p class="text-sm">Alamat: Jl. Serayu, Kota Madiun, Jawa Timur</p>
            <p class="text-sm">Telepon: (021) 123-4567 | Email: pensis@kelompok7.com</p>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('transaksiForm');
            const submitBtn = document.getElementById('submit-transaksi-btn');
            const jumlahInput = document.getElementById('jumlahPengurangan');
            const namaSiswa = document.getElementById('namaSiswa').value;

            submitBtn.addEventListener('click', function() {
                
                let errorMessage = '';
                const jumlahValue = jumlahInput.value.trim();
                const jumlahFloat = parseFloat(jumlahValue);

                if (!jumlahValue || isNaN(jumlahFloat)) {
                    errorMessage = 'Kolom Jumlah Pengurangan wajib diisi dengan angka.';
                } else if (jumlahFloat <= 0) {
                    errorMessage = 'Jumlah Pengurangan harus lebih besar dari Rp 0.';
                }

                if (errorMessage) {
                    Swal.fire({
                        title: 'Peringatan',
                        text: errorMessage,
                        icon: 'warning',
                        confirmButtonText: 'Oke',
                        confirmButtonColor: '#f59e0b'
                    }).then(() => {
                        jumlahInput.focus();
                    });
                    return;
                }

                Swal.fire({
                    title: 'Konfirmasi Transaksi',
                    html: `Apakah Anda yakin ingin memproses transaksi untuk <b>${namaSiswa}</b> sebesar <b>Rp ${jumlahFloat.toFixed(2)}</b>?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Proses Transaksi!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Memproses...',
                            text: 'Mohon tunggu sebentar saat transaksi diproses.',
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
                    timer: 3000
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

        .fixed-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 100;
        }
        
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            font-size: 1rem;
            box-sizing: border-box;
            background-color: #f9fafb;
        }

        .form-control:focus {
            border-color: #3b82f6;
            outline: none;
            background-color: #fff;
        }

        .btn-primary {
            padding: 12px 20px;
            background-color: #3b82f6;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-secondary {
            padding: 12px 20px;
            background-color: #f3f4f6;
            color: #374151;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            margin-left: 10px;
            transition: background-color 0.3s;
        }

        .btn-secondary:hover {
            background-color: #e5e7eb;
        }
    </style>
</x-app-layout>