<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ isset($siswa) ? 'Edit Siswa' : 'Tambah Siswa' }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form id="siswa-form" 
                          action="{{ isset($siswa) ? route('admin.siswa.update', $siswa) : route('admin.siswa.store') }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @isset($siswa)
                            @method('PUT')
                        @endisset

                        <div class="mb-4">
                            <label for="nama_siswa" class="block text-sm font-medium text-gray-700">Nama Siswa</label>
                            <input type="text" name="nama_siswa" id="nama_siswa" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('nama_siswa', $siswa->nama_siswa ?? '') }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="kelas" class="block text-sm font-medium text-gray-700">Kelas</label>
                            <input type="text" name="kelas" id="kelas" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('kelas', $siswa->kelas ?? '') }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>
                            <input type="file" name="foto" id="foto" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @isset($siswa)
                                @if($siswa->foto)
                                    <div class="mt-2">
                                        <img src="{{ Storage::url($siswa->foto) }}" alt="Foto Siswa" class="w-20 h-20 object-cover rounded-lg shadow-md">
                                    </div>
                                @endif
                            @endisset
                        </div>

                        <div class="flex gap-4"> 
                            <a href="{{ route('admin.siswa.index') }}" 
                               class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300 transition duration-300">
                                Kembali
                            </a>
                        
                            <button type="button" id="submit-button"
                                    class="text-white py-2 px-6 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 transition duration-300"
                                    style="background-color: #42ab6e; hover:background-color: #3aa363;">
                                {{ isset($siswa) ? 'Update' : 'Tambah' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('siswa-form');
            const submitButton = document.getElementById('submit-button');
            const isUpdate = {{ isset($siswa) ? 'true' : 'false' }};
            
            const actionText = isUpdate ? 'mengubah data ini' : 'menambahkan data ini';
            const buttonText = isUpdate ? 'Ya, Update!' : 'Ya, Tambah!';
            const successColor = '#42ab6e';

            submitButton.addEventListener('click', function (e) {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return; 
                }

                Swal.fire({
                    title: 'Konfirmasi Data',
                    text: `Anda yakin ingin ${actionText}? Pastikan data yang dimasukkan sudah benar.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: successColor, 
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: buttonText,
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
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