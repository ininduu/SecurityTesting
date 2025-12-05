<?php

use App\Livewire\Forms\LoginForm;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        // Livewire Validation (runs on server side)
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();
        
        // Tambahkan flash message sukses sebelum redirect
        session()->flash('success_login', 'Login berhasil! Selamat datang kembali.');

        $this->redirectIntended(default: RouteServiceProvider::HOME, navigate: true);
    }
}; ?>

<div>
    <!-- Tambahkan SweetAlert2 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Hapus wire:submit dari form, ganti dengan onsubmit="return false" atau biarkan kosong -->
    <form id="login-form" onsubmit="return false;">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <!-- Ubah type menjadi button dan tambahkan id -->
            <x-primary-button type="button" id="login-btn" class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</div>

<script>
    // Fungsi bantuan untuk validasi format email dasar
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    document.addEventListener('livewire:initialized', () => {
        const loginBtn = document.getElementById('login-btn');

        loginBtn.addEventListener('click', function() {
            // Ambil nilai input
            const emailValue = document.getElementById('email').value.trim();
            const passwordValue = document.getElementById('password').value.trim();

            // Ambil elemen input untuk fokus
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            let errorMessage = '';
            let fieldToFocus = null;

            // 1. Cek Email kosong
            if (!emailValue) {
                errorMessage = 'Kolom Email wajib diisi.';
                fieldToFocus = emailInput;
            } 
            // 2. Cek Format Email
            else if (!isValidEmail(emailValue)) { 
                errorMessage = 'Pastikan format email benar (contoh: user@mail.com).';
                fieldToFocus = emailInput;
            }
            // 3. Cek Password kosong
            else if (!passwordValue) {
                errorMessage = 'Kolom Password wajib diisi.';
                fieldToFocus = passwordInput;
            }
            // 4. Cek Panjang Password (minimal 8 karakter)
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
                title: 'Konfirmasi Login',
                text: `Anda akan login dengan email ${emailValue}. Lanjutkan?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Login Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar saat proses login.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                            @this.call('login'); 
                        }
                    });
                }
            });
        });
        
        @if (session('success_login'))
            Swal.close(); 
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success_login') }}',
                showConfirmButton: false,
                timer: 3000
            });
        @endif
    });
</script>
