<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
};
?>

<nav x-data="{ open: false, showLogoutModal: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo dan Navigasi -->
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate>
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="block h-9 w-auto">
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>

                @if (auth()->user()->role === 'admin')
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" wire:navigate>
                            {{ __('Admin') }}
                        </x-nav-link>
                    </div>
                @endif

                @if (auth()->user()->role === 'toko')
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link :href="route('toko.dashboard')" :active="request()->routeIs('toko.dashboard')" wire:navigate>
                            {{ __('Toko') }}
                        </x-nav-link>
                    </div>
                @endif

                {{-- Tambahkan menu Lihat Data --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                <x-nav-link :href="route('ViewData')" :active="request()->routeIs('ViewData')">
                    {{ __('Lihat Data') }}
                </x-nav-link>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('data.portability')" :active="request()->routeIs('data.portability')">
                        {{ __('Data Portability') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Dropdown Profil -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-600 bg-white hover:text-gray-800 transition">
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" 
                                 x-text="name" 
                                 x-on:profile-updated.window="name = $event.detail.name"></div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" 
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 
                                          111.414 1.414l-4 4a1 1 0 
                                          01-1.414 0l-4-4a1 1 0 
                                          010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Tombol untuk membuka Modal -->
                        <button @click.prevent="showLogoutModal = true" class="w-full text-start">
                            <x-dropdown-link>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>

    <!-- Modal Logout -->
    <div x-show="showLogoutModal"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
         style="backdrop-filter: blur(8px); display: none;">

        <div x-show="showLogoutModal"
             x-transition.scale.origin.center
             @click.away="showLogoutModal = false"
             class="bg-white rounded-2xl shadow-xl w-[90%] sm:w-[400px] p-6 sm:p-8 text-center">

            <!-- Ikon Logout -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 flex items-center justify-center rounded-full bg-red-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>
            </div>
           

            <!-- Judul -->
            <h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-2">
                Konfirmasi Logout
            </h2>

            <!-- Pesan -->
            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                Apakah Anda yakin ingin mengakhiri sesi Anda?<br>
                Anda akan diarahkan ke halaman login.
            </p>

            <!-- Tombol -->
            <div class="flex justify-center gap-4 mt-6">
                <!-- Tombol Batal -->
                <button 
                    @click="showLogoutModal = false"
                    class="px-6 py-2.5 rounded-full border border-gray-300 
                        bg-white text-gray-700 font-medium 
                        hover:bg-gray-100 hover:text-gray-800 
                        focus:outline-none focus:ring-2 focus:ring-gray-300
                        transition-all duration-200 ease-in-out shadow-sm">
                    Tidak, Tetap di Sini
                </button>

                <!-- Tombol Logout -->
                <button 
                    wire:click="logout"
                    @click="showLogoutModal = false"
                    class="px-6 py-2.5 rounded-full bg-red-600 text-white font-semibold 
                        shadow-md hover:bg-red-700 hover:shadow-lg 
                        focus:outline-none focus:ring-2 focus:ring-red-400
                        transition-all duration-200 ease-in-out">
                    Ya, Logout
                </button>
            </div>

        </div>
    </div>
</nav>
