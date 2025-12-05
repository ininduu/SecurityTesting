<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Data Portability') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-8">
                <div class="text-gray-900 text-center">
                    
                    <h3 class="text-xl font-semibold mb-4">Unduh Data Anda</h3>

                    <p class="text-gray-700 mb-6">
                        Silakan pilih format yang Anda inginkan untuk mengunduh data pribadi Anda:
                    </p>

                    <div class="flex flex-col gap-4 mt-6 items-center">
                        <a href="{{ route('data.download.json') }}" 
                           class="py-3 px-6 rounded-lg font-bold text-white w-64
                                  bg-blue-600 hover:bg-blue-700 transition duration-150 shadow-lg 
                                  flex items-center justify-center space-x-2"> 
                            
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 4l-4 4 4 4"></path>
                            </svg>
                            <span>Format JSON</span>
                        </a>

                        <a href="{{ route('data.download.csv') }}" 
                           class="py-3 px-6 rounded-lg font-bold text-white w-64
                                  bg-red-600 hover:bg-red-700 transition duration-150 shadow-lg 
                                  flex items-center justify-center space-x-2"> 
                            
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m2 10V7m2 10V7m2 10V7m2 0h-4a2 2 0 00-2 2v10a2 2 0 002 2h4a2 2 0 002-2V9a2 2 0 00-2-2z"></path>
                            </svg>
                            <span>Format CSV</span>
                        </a>
                    </div>
                    
                    <p class="mt-8 text-sm text-gray-500 border-t pt-4">
                        Data akan langsung diunduh ke perangkat Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>