<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Daftar Siswa') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <a href="{{ route('admin.siswa.create') }}" class="inline-flex items-center px-4 py-2 rounded-md text-white shadow transition duration-300" 
                            style="background-color: #28a745;" onmouseover="this.style.backgroundColor='#218838';" onmouseout="this.style.backgroundColor='#28a745';">Create</a>
                            <a href="{{ route('admin.siswa.archived') }}" class="inline-flex items-center px-4 py-2 ml-4 rounded-md text-white shadow transition duration-300" 
                            style="background-color: #17a2b8;" onmouseover="this.style.backgroundColor='#138799';" onmouseout="this.style.backgroundColor='#17a2b8';">Archiving</a>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-md text-white shadow transition duration-300" 
                        style="background-color: #6c757d;" onmouseover="this.style.backgroundColor='#5a6268';" onmouseout="this.style.backgroundColor='#6c757d';">Kembali</a>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success mb-4 p-4 rounded-lg text-white bg-green-500">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="min-w-full table-auto border-collapse">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="text-center">Nama Siswa</th>
                                <th class="text-center">Kelas</th>
                                <th class="text-center">Foto</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswas as $siswa)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $siswa->nama_siswa }}</td>
                                    <td class="px-4 py-2">{{ $siswa->kelas }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @if($siswa->foto)
                                            <img src="{{ Storage::url($siswa->foto) }}" alt="Foto Siswa" class="img-small">
                                        @else
                                            <span>No Foto</span>
                                        @endif
                                    </td> 
                                    <td class="text-center space-x-2"> <a href="{{ route('admin.siswa.show', $siswa) }}" class="btn-action" 
                                        style="background-color: #007bff;">Lihat</a>
                                        
                                        <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn-action" 
                                        style="background-color: #ffc107;">Edit</a>

                                        <form id="delete-form-{{ $siswa->id }}" action="{{ route('admin.siswa.destroy', $siswa) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-action btn-delete" 
                                                    data-id="{{ $siswa->id }}"
                                                    style="background-color: #dc3545;">
                                                Hapus
                                            </button>
                                        </form>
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
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function (e) {
                    const siswaId = this.getAttribute('data-id');
                    const form = document.getElementById(`delete-form-${siswaId}`);

                    Swal.fire({
                        title: 'Anda yakin?',
                        text: "Data siswa ini akan dihapus (soft delete)!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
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
        
        .btn-action {
            display: inline-block;
            padding: 6px 12px;
            color: white;
            border-radius: 5px;
            font-weight: 500;
            text-decoration: none;
            transition: transform 0.2s, opacity 0.3s;
        }

        .btn-action:hover {
            opacity: 0.9;
            transform: scale(1.05);
        }
        
        .btn-delete {
            cursor: pointer;
            border: none;
        }

        .alert {
            background-color: #22c55e;
            color: white;
            font-size: 1rem;
            padding: 12px 24px;
            border-radius: 8px;
            text-align: center;
        }

        table {
            width: 100%;
            border-spacing: 0;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background-color: #f3f4f6;
        }

        tr:hover {
            background-color: #f9fafb;
        }

        .img-small {
            width: 80px; 
            height: 80px; 
            object-fit: cover; 
            border-radius: 50%; 
            display: block; 
            margin: 0 auto; 
        }

        .text-center {
            text-align: center; 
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