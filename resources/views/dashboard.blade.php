<x-app-layout>
    <style>
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(50px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp { animation: fadeInUp 1.2s ease-out; }

        .blue-gradient-card {
            display: flex;
            flex-direction: column;
            padding: 2rem;
            background: linear-gradient(135deg, #eff6ff, #ffffff, #e0f2fe);
            color: #1f2937;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); 
            transition: all 0.3s ease;
            border: 1px solid rgba(191, 219, 254, 0.6);
        }
        .blue-gradient-card:hover {
            transform: translateY(-4px); 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
        
        .toko-button {
            background-color: #2563eb; 
            border: 2px solid #1d4ed8; 
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
        }
        .toko-button:hover {
            background-color: #1d4ed8; 
            border-color: #1e40af;
        }
        .toko-button:active {
            background-color: #1e40af; 
            border-color: #1e40af;
            transform: translateY(2px);
        }

    </style>

    <div class="pt-32 pb-20 bg-gradient-to-br from-blue-100 via-white to-blue-200 min-h-screen relative overflow-hidden">

        <div class="absolute top-0 left-0 w-72 h-72 bg-blue-300 rounded-full blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-72 h-72 bg-cyan-200 rounded-full blur-3xl opacity-25 animate-pulse delay-500"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            
            @if (auth()->user()->role === 'toko')
                <div class="flex flex-col items-center justify-center md:grid-cols-2 gap-10 lg:gap-16 mt-16 px-4 md:px-6 text-center">
                    <p class="text-gray-700 mb-4 font-medium text-xl drop-shadow-sm">Siap Melayani Pelanggan?</p>
                    
                     <a href="{{ route('toko.dashboard') }}"
                        class="toko-button text-white font-semibold py-4 px-16 shadow-2xl transform transition duration-300 ease-in-out max-w-md w-auto 
                               text-2xl rounded-xl"
                        style="text-align: center; min-width: 250px;">
                         Mulai Transaksi →
                     </a>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 mt-16 px-4 md:px-6 animate-fadeInUp">

                <div class="blue-gradient-card cursor-default h-full">
                    
                    <h3 class="text-3xl font-extrabold mb-4 drop-shadow-sm flex items-center space-x-3 text-gray-800">
                        <strong class="font-extrabold text-blue-700">Nominal Voucher untuk 1 Siswa</strong>
                    </h3>
                    
                    <p class="text-lg leading-relaxed mt-4 text-gray-700">
                        Setiap siswa menerima <strong class="font-extrabold text-blue-700">Kartu QR Code</strong> senilai
                        <strong class="font-extrabold text-blue-700">Rp 15.000</strong> yang dapat digunakan untuk membeli makanan dan minuman di kantin sekolah.
                    </p>
                </div>

                <div class="blue-gradient-card cursor-default h-full">
                    
                    <h3 class="text-3xl font-extrabold mb-4 drop-shadow-sm flex items-center space-x-3 text-gray-800">
                        <strong class="font-extrabold text-blue-700">Prosedur Penggunaan Web</strong>
                    </h3>
                    
                    <ul class="text-left text-lg leading-relaxed list-none pl-0 space-y-3 mt-4 text-gray-700">
                        <li class="flex items-start p-2 rounded-lg">
                            <span class="font-extrabold mr-3 text-2xl text-blue-600">1.</span>
                            <span class="whitespace-normal">Tunjukkan identitas siswa dengan <strong class="font-extrabold text-blue-700 whitespace-nowrap">QR Code</strong> kalian di kantin sekolah.</span>
                        </li>
                        <li class="flex items-start p-2 rounded-lg">
                            <span class="font-extrabold mr-3 text-2xl text-blue-600">2.</span>
                            Admin toko akan memindai kode dan mencatat jumlah transaksi secara manual.
                        </li>
                        <li class="flex items-start p-2 rounded-lg">
                            <span class="font-extrabold mr-3 text-2xl text-blue-600">3.</span>
                            <span class="whitespace-normal">Pastikan total transaksi kalian tidak melebihi <strong class="font-extrabold text-blue-700 whitespace-nowrap">Rp 15.000</strong> per hari.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-24 text-center animate-fadeInUp">
                <div class="bg-white p-8 rounded-3xl shadow-3xl mx-auto max-w-4xl border border-gray-100 overflow-hidden">
                    <img 
                        src="https://jatengprov.go.id/wp-content/uploads/2020/02/SMKN-Jateng4.jpg" 
                        alt="SMK Jawa Tengah" 
                        class="w-full rounded-2xl shadow-xl transform transition-transform duration-700 ease-in-out hover:scale-[1.05] hover:rotate-1 border-4 border-white"
                    >
                    <p class="text-gray-700 mt-6 text-xl italic font-medium">
                        “SMK Negeri Jawa Tengah – Sekolah unggulan berbasis karakter dan keterampilan.”
                    </p>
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