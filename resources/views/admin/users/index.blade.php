<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-6 py-4">
                    <div class="flex justify-between items-center mb-6">
                        <a href="{{ route('admin.users.create') }}" class="btn-create">
                            Create
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">
                            Kembali
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="table mt-3 w-full border-collapse">
                            <thead>
                                <tr>
                                    <th class="table-th text-left">Name</th>
                                    <th class="table-th text-left">Email</th>
                                    <th class="table-th text-left w-56">Password</th> <th class="table-th text-left w-20">Role</th>
                                    <th class="table-th text-center action-column">Actions</th> </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr class="border-t hover:bg-gray-50">
                                        <td class="table-td">{{ $user->name }}</td>
                                        <td class="table-td">{{ $user->email }}</td>
                                        <td class="table-td text-sm whitespace-nowrap">{{ $user->password }}</td>
                                        <td class="table-td text-center">{{ $user->role }}</td>
                                        <td class="table-td text-center action-cell">
                                            <div class="flex justify-center items-center gap-1"> <a href="{{ route('admin.users.show', $user) }}" 
                                                   class="btn-action btn-info">
                                                    Lihat
                                                </a>
                                            
                                                <a href="{{ route('admin.users.edit', $user) }}" 
                                                   class="btn-action btn-warning">
                                                    Edit
                                                </a>
                                            
                                                <button type="button" 
                                                        class="btn-action btn-danger delete-btn" 
                                                        data-id="{{ $user->id }}"
                                                        data-name="{{ $user->name }}">
                                                    Hapus
                                                </button>

                                                <form id="delete-form-{{ $user->id }}" 
                                                      action="{{ route('admin.users.destroy', $user) }}" 
                                                      method="POST" 
                                                      style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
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
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function (e) {
                    const userId = this.getAttribute('data-id');
                    const userName = this.getAttribute('data-name');
                    const deleteForm = document.getElementById(`delete-form-${userId}`);

                    Swal.fire({
                        title: 'Konfirmasi Penghapusan',
                        text: `Apakah Anda yakin ingin menghapus pengguna "${userName}"? Data yang dihapus tidak dapat dikembalikan!`,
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
                                    deleteForm.submit();
                                }
                            });
                        }
                    })
                });
            });
        });
    </script>

    <footer class="bg-gray-800 text-white text-center py-6 fixed-footer">
        <div class="container mx-auto">
            <p class="text-sm">© 2024 Kelompok 2. All Rights Reserved.</p>
            <p class="text-sm">Alamat: Jl. Serayu, Kota Madiun, Jawa Timur</p>
            <p class="text-sm">Telepon: (021) 123-4567 | Email: pensis@kelompok7.com</p>
        </div>
    </footer>
</x-app-layout>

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

    .btn-create {
        background-color: #28a745; 
        color: white; 
        border-radius: 0.375rem; 
        padding: 8px 16px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); 
        transition: background-color 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-secondary {
        background-color: #6c757d; 
        color: white; 
        border-radius: 0.375rem; 
        padding: 8px 16px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); 
        transition: background-color 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .table-th {
        padding: 12px 6px;
        background-color: #F7FAFC;
        color: #2D3748;
        font-weight: 600;
        text-align: center;
    }

    .table-td {
        padding: 10px 6px;
        text-align: center;
    }

    .btn-action {
        font-size: 0.7rem; 
        padding: 0.1rem 0.4rem; 
        border-radius: 0.25rem; 
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        line-height: 1.2; 
        font-weight: 500;
        transition: background-color 0.3s;
        white-space: nowrap;
        height: 24px;
        color: white;
    }
    
    .btn-info {
        background-color: #007bff; 
    }
    .btn-warning {
        background-color: #ffc107; 
    }
    .btn-danger {
        background-color: #dc3545; 
    }

    .action-column {
        width: 180px;
        min-width: 180px;
    }
    .action-cell {
        min-width: 180px;
    }
    .flex {
        display: flex;
    }
    .justify-center {
        justify-content: center;
    }
    .gap-1 {
        gap: 0.25rem;
    }
</style>