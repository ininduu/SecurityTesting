<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lihat Data Saya
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-50 min-h-screen">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            {{-- Card container --}}
            <div class="bg-white shadow-md rounded-lg p-6">

                {{-- Judul --}}
                <h3 class="text-lg font-semibold text-gray-700 mb-4 text-center">
                    Masukkan PIN Anda untuk melihat data
                </h3>

                {{-- Form input PIN --}}
                <form method="POST" action="{{ route('ViewData.decrypt') }}" class="space-y-4 text-center">
                    @csrf
                    <div class="text-left">
                        <x-input-label for="pin" value="PIN Anda" class="block text-gray-600 mb-1" />
                        <x-text-input name="pin" type="text" maxlength="6" placeholder="Masukkan 6 digit PIN"
                                      class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    </div>

                    {{-- Tombol lebih pendek dan berada di tengah --}}
                    <div class="mt-4">
                        <x-primary-button class="px-6 py-2 mx-auto block">
                            Lihat Data
                        </x-primary-button>
                    </div>
                </form>

                {{-- Tampilkan error PIN salah --}}
                @if(isset($error) && $error)
                    <p class="text-red-500 mt-3 text-sm font-medium text-center">{{ $error }}</p>
                @endif

                {{-- Tampilkan hasil dekripsi --}}
                @isset($decryptedName, $decryptedPassword)
                    <div class="mt-6 p-4 bg-indigo-50 border border-indigo-200 rounded-md">
                        <p class="text-gray-700"><strong>Username Asli:</strong> <span class="font-medium">{{ $decryptedName }}</span></p>
                        <p class="text-gray-700 mt-2"><strong>Password Asli:</strong> <span class="font-medium">{{ $decryptedPassword }}</span></p>
                    </div>
                @endisset

            </div>
        </div>
    </div>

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