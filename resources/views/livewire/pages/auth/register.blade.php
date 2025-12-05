<?php

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Helpers\CryptoHelper;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $pin = '';
    public bool $privacy_consent = false;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        // Livewire Validation (runs on server side)
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'pin' => ['required', 'string', 'size:6', 'regex:/^[A-Za-z0-9]+$/'],
            'privacy_consent' => ['accepted'],
        ]);

        // $validated['password'] = Hash::make($validated['password']);
        $validated['password'] = $validated['password'];

        // ambil pin
        $pin = $validated['pin'];

        //enkripsi name n password
        $validated['name'] = CryptoHelper::encrypt($validated['name'], $pin);
        $validated['password'] = CryptoHelper::encrypt($validated['password'], $pin);
        
        //simpan pin
        $validated['pin'] = $pin;

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        // Tambahkan flash message sukses sebelum redirect
        session()->flash('success_register', 'Pendaftaran berhasil! Selamat datang.');

        $this->redirect(RouteServiceProvider::HOME, navigate: true);
    }
}; ?>

<div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <form id="register-form" onsubmit="return false;">
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="pin" :value="__('PIN (6 Karakter, a-zA-Z0-9)')" />
            <x-text-input wire:model="pin" id="pin" class="block mt-1 w-full"
                            type="text"
                            name="pin"
                            required
                            maxlength="6"
                            pattern="[A-Za-z0-9]{6}" />
            <x-input-error :messages="$errors->get('pin')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="privacy_consent" class="flex items-start">
                <input id="privacy_consent" 
                    type="checkbox" 
                    wire:model.live="privacy_consent" 
                    name="privacy_consent" 
                    required
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" />
                
                <span class="ms-2 text-sm text-gray-600">
                    {{ __('Saya telah membaca dan menyetujui') }}
                    <a href="{{ route('privacy.policy') }}" target="_blank" class="underline text-sm text-gray-900 hover:text-indigo-600 font-medium">
                        {{ __('Kebijakan Privasi') }}
                    </a>
                    {{ __('serta') }}
                    <a href="{{ route('terms.of.service') }}" target="_blank" class="underline text-sm text-gray-900 hover:text-indigo-600 font-medium">
                        {{ __('Syarat & Ketentuan') }}
                    </a>.
                    {{ __('Saya juga menyatakan bahwa data yang saya berikan adalah benar.') }}
                </span>
            </label>
            <x-input-error :messages="$errors->get('privacy_consent')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}" wire:navigate>
                {{ __('Already registered?') }}
            </a>

            <x-primary-button type="button" id="register-btn" class="ms-4">
                {{ __('Register') }}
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

    // Fungsi bantuan untuk validasi format PIN (Hanya a-z, A-Z, 0-9)
    function isValidPinFormat(pin) {
        // Regex /^[A-Za-z0-9]+$/ memeriksa apakah string hanya berisi huruf dan angka
        const pinRegex = /^[A-Za-z0-9]+$/;
        return pinRegex.test(pin);
    }

    document.addEventListener('livewire:initialized', () => {
        const registerBtn = document.getElementById('register-btn');

        registerBtn.addEventListener('click', function() {
            const nameValue = document.getElementById('name').value.trim();
            const emailValue = document.getElementById('email').value.trim();
            const passwordValue = document.getElementById('password').value.trim();
            const passwordConfirmationValue = document.getElementById('password_confirmation').value.trim();
            const pinValue = document.getElementById('pin').value.trim();
            const privacyConsentCheckbox = document.getElementById('privacy_consent'); 

            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const pinInput = document.getElementById('pin'); 
            
            let errorMessage = '';
            let fieldToFocus = null;

            // Cek Nama kosong
            if (!nameValue) {
                errorMessage = 'Kolom Nama wajib diisi.';
                fieldToFocus = nameInput;
            } 
            // Cek Email kosong
            else if (!emailValue) {
                errorMessage = 'Kolom Email wajib diisi.';
                fieldToFocus = emailInput;
            }
            // Cek Format Email
            else if (!isValidEmail(emailValue)) { 
                errorMessage = 'Pastikan alamat email berisi tanda "@" dan nama domain yang benar (contoh: user@gmail.com).';
                fieldToFocus = emailInput;
            }
            // Cek Password kosong
            else if (!passwordValue) {
                errorMessage = 'Kolom Password wajib diisi.';
                fieldToFocus = passwordInput;
            }
            // Cek Panjang Password (minimal 8 karakter)
            else if (passwordValue.length < 8) {
                errorMessage = 'Password minimal harus 8 karakter.';
                fieldToFocus = passwordInput;
            }
            // Cek Konfirmasi Password kosong
            else if (!passwordConfirmationValue) {
                errorMessage = 'Kolom Konfirmasi Password wajib diisi.';
                fieldToFocus = passwordConfirmationInput;
            }
            // Cek Konfirmasi Password harus sama dengan Password
            else if (passwordValue !== passwordConfirmationValue) {
                errorMessage = 'Konfirmasi Password tidak cocok dengan Password.';
                fieldToFocus = passwordConfirmationInput;
            }
            // Cek PIN kosong
            else if (!pinValue) {
                errorMessage = 'Kolom PIN wajib diisi.';
                fieldToFocus = pinInput;
            }
            // Cek Panjang PIN (6 karakter)
            else if (pinValue.length !== 6) {
                errorMessage = 'PIN harus terdiri dari 6 karakter.'; 
                fieldToFocus = pinInput;
            }
            // Cek Format PIN (HANYA a-z, A-Z, 0-9)
            else if (!isValidPinFormat(pinValue)) { 
                errorMessage = 'PIN hanya boleh berisi huruf (kecil/besar) dan angka (a-z, A-Z, 0-9).';
                fieldToFocus = pinInput;
            }
            // Cek Checkbox Persetujuan
            else if (!privacyConsentCheckbox.checked) { 
                errorMessage = 'Anda wajib mencentang persetujuan Kebijakan Privasi dan Syarat & Ketentuan.';
                fieldToFocus = privacyConsentCheckbox;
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
                title: 'Konfirmasi Pendaftaran',
                text: `Anda akan mendaftar dengan nama ${nameValue} dan email ${emailValue}. Lanjutkan?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6c757d', 
                confirmButtonText: 'Ya, Daftar Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar saat pendaftaran diproses.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                            @this.call('register'); 
                        }
                    });
                }
            });
        });

        @if (session('success_register'))
            Swal.close();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success_register') }}',
                showConfirmButton: false,
                timer: 3000
            });
        @endif
    });
</script>