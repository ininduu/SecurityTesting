<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            Detail Siswa
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto mb-6">
                        <table class="w-full table-auto border-collapse">
                            <thead>
                                <tr>
                                    <th colspan="2" class="bg-gray-100 text-gray-600 text-left px-6 py-3 rounded-t-md font-semibold">
                                        Informasi Siswa
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-600">Nama :</td>
                                    <td class="px-6 py-4">{{ $siswa->nama_siswa }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-600">Kelas :</td>
                                    <td class="px-6 py-4">{{ $siswa->kelas }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-600">Foto :</td>
                                    <td class="px-6 py-4">
                                        @if($siswa->foto)
                                            <div class="flex justify-start">
                                                <img src="{{ Storage::url($siswa->foto) }}" alt="Foto Siswa" class="w-20 h-20 object-cover rounded-lg border border-gray-300 shadow-md">
                                            </div>
                                        @else
                                            <span class="text-gray-500 italic">Tidak ada foto</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center gap-4 mt-6"> <a href="{{ route('admin.siswa.edit', $siswa) }}" 
                           class="inline-flex items-center justify-center px-4 py-2 rounded-md shadow text-sm font-medium transition duration-300"
                           style="background-color: #ffc107; color: white; min-width: 100px; text-align: center;"
                           onmouseover="this.style.backgroundColor='#e0a800';" onmouseout="this.style.backgroundColor='#ffc107';">
                            Edit
                        </a>
                    
                        <form id="delete-form-{{ $siswa->id }}" action="{{ route('admin.siswa.destroy', $siswa) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                    class="inline-flex items-center justify-center px-4 py-2 rounded-md shadow text-sm font-medium btn-delete transition duration-300"
                                    data-id="{{ $siswa->id }}"
                                    style="background-color: #dc3545; color: white; min-width: 100px; text-align: center;"
                                    onmouseover="this.style.backgroundColor='#c82333';" onmouseout="this.style.backgroundColor='#dc3545';">
                                Hapus
                            </button>
                        </form>
                    
                        <a href="{{ route('admin.siswa.index') }}" 
                           class="inline-flex items-center justify-center px-4 py-2 rounded-md shadow text-sm font-medium transition duration-300"
                           style="background-color: #607D8B; color: white; min-width: 100px; text-align: center;"
                           onmouseover="this.style.backgroundColor='#546E7A';" onmouseout="this.style.backgroundColor='#607D8B';">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButton = document.querySelector('.btn-delete');
            
            if (deleteButton) {
                deleteButton.addEventListener('click', function (e) {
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
            }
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