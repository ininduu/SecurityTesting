<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Buat User Baru') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form id="user-form" action="{{ route('admin.users.store') }}" method="POST">
                        @csrf

                        <table class="form-table mx-auto mb-6" style="width: 80%; border-collapse: collapse;">
                            <tbody>
                                <tr>
                                    <td class="label">Name</td>
                                    <td>
                                        <input type="text" name="name" id="name" class="input-field" required>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Email</td>
                                    <td>
                                        <input type="email" name="email" id="email" class="input-field" required>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Password</td>
                                    <td>
                                        <input type="password" name="password" id="password" class="input-field" required>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Role</td>
                                    <td>
                                        <select name="role" id="role" class="input-field" required>
                                            <option value="admin">Admin</option>
                                            <option value="toko">Toko</option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="button-container flex justify-start gap-4">
                            <button type="button" id="submit-user-btn" class="inline-flex items-center px-4 py-2" style="background-color: #28a745; color: white; border-radius: 0.375rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); transition: background-color 0.3s;">
                                Create User
                            </button>

                            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 w-auto justify-center rounded-md shadow focus:outline-none focus:ring-2 focus:ring-opacity-50" 
                            style="background-color: #607D8B; color: white; text-align: center;">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            return emailRegex.test(email);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const submitBtn = document.getElementById('submit-user-btn');
            const form = document.getElementById('user-form');

            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            submitBtn.addEventListener('click', function (e) {
                
                let errorMessage = '';
                let fieldToFocus = null;
                const emailValue = emailInput.value.trim();
                const passwordValue = passwordInput.value.trim();

                if (!nameInput.value.trim()) {
                    errorMessage = 'Kolom Nama wajib diisi.';
                    fieldToFocus = nameInput;
                } 
                else if (!emailValue) {
                    errorMessage = 'Kolom Email wajib diisi.';
                    fieldToFocus = emailInput;
                } 
                else if (!isValidEmail(emailValue)) { 
                    errorMessage = 'Pastikan alamat email berisi tanda "@" dan nama domain yang benar (contoh: user@gmail.com).';
                    fieldToFocus = emailInput;
                }
                else if (!passwordValue) {
                    errorMessage = 'Kolom Password wajib diisi.';
                    fieldToFocus = passwordInput;
                }
                else if (passwordValue.length < 8) {
                    errorMessage = 'Password minimal harus 8 karakter.';
                    fieldToFocus = passwordInput;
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
                    title: 'Konfirmasi Tambah User',
                    text: 'Apakah Anda yakin ingin membuat user baru ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745', 
                    cancelButtonColor: '#6b7280', 
                    confirmButtonText: 'Ya, Buat User!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                })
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
        
        .form-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px;
            margin-bottom: 30px;
        }

        .form-table td {
            padding: 10px;
            vertical-align: top;
        }

        .label {
            text-align: right;
            font-size: 1rem;
            font-weight: 500;
            color: #4A5568;
            padding-right: 20px;
            width: 150px;
        }

        .input-field {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E0;
            border-radius: 8px;
            font-size: 1rem;
            color: #4A5568;
            outline: none;
            transition: border-color 0.3s;
        }

        .input-field:focus {
            border-color: #3182CE;
        }

        .button-container {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .inline-flex.items-center:hover {
            opacity: 0.9;
        }

        .back-btn-hover:hover {
            background-color: #4B5E67 !important;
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