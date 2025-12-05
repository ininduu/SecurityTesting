<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-900 leading-tight text-center mb-0">
            {{ __('Menu Admin') }}
        </h2>
    </x-slot>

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
        
        .admin-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 280px;
            height: 256px;
            padding: 1.5rem;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            border-radius: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* Shadow yang lebih kuat */
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-align: center;
            border-bottom: 8px solid rgba(0, 0, 0, 0.15); 
        }

        .admin-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.08);
        }

        .card-overlay::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(0, 0, 0, 0.2) 100%);
            opacity: 1;
            border-radius: 1.5rem;
            z-index: 1;
        }

        .bg-siswa-color { background-color: #3878a2; }
        .bg-users-color { background-color: #42ab6e; }
        .bg-voucher-color { background-color: #f55a49; } 
        .bg-transaksi-color { background-color: #4a9e97; } 

        .card-content {
            z-index: 2;
        }

        .admin-card img {
            filter: brightness(0) invert(1);
        }
    </style>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:p-10 bg-gray-50 min-h-screen">

                    <div class="flex flex-wrap justify-center gap-y-16 mt-4">

                        <a href="{{ route('admin.siswa.index') }}" 
                            class="admin-card bg-siswa-color card-overlay mx-6">
                            <div class="card-content flex flex-col items-center">
                                <img src="https://cdn-icons-png.flaticon.com/128/4466/4466384.png" 
                                        alt="Data Siswa Icon" 
                                        class="w-16 h-16 mb-3">
                                <span>Data Siswa</span>
                            </div>
                        </a>

                        <a href="{{ route('admin.users.index') }}" 
                            class="admin-card bg-users-color card-overlay mx-6">
                            <div class="card-content flex flex-col items-center">
                                <svg class="w-16 h-16 mb-3" fill="none" stroke="white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>Users</span>
                            </div>
                        </a>

                        <a href="{{ route('admin.vouchers.index') }}" 
                            class="admin-card bg-voucher-color card-overlay mx-6">
                            <div class="card-content flex flex-col items-center">
                                <img src="https://cdn-icons-png.flaticon.com/128/7244/7244741.png" 
                                        alt="Voucher Icon" 
                                        class="w-16 h-16 mb-3">
                                <span>Voucher</span>
                            </div>
                        </a>

                        <a href="{{ route('admin.transaksi.index') }}" 
                            class="admin-card bg-transaksi-color card-overlay mx-6">
                            <div class="card-content flex flex-col items-center">
                                <svg class="w-16 h-16 mb-3" fill="none" stroke="white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                <span>Transaksi</span>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-800 text-white text-center py-6 fixed-footer">
        <div class="container mx-auto">
            <p class="text-sm">© 2024 Kelompok 2. All Rights Reserved.</p>
            <p class="text-sm">Alamat: Jl. Serayu, Kota Madiun, Jawa Timur</p>
            <p class="text-sm">Telepon: (021) 123-4567 | Email: pensis@kelompok7.com</p>
        </div>
    </footer>
</x-app-layout>