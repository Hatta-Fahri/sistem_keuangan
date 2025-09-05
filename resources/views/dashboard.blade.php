<x-app-layout>
    {{-- Bagian Header Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Kartu Ringkasan (Summary Cards) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                
                <!-- Card 1: Saldo Saat Ini -->
                <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 transform hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Saldo Saat Ini</p>
                            <p class="text-2xl font-bold text-gray-900">Rp 12.500.000</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Pemasukan Bulan Ini -->
                <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 transform hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18.5A6.5 6.5 0 1012 5.5a6.5 6.5 0 000 13z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Pemasukan (Bulan Ini)</p>
                            <p class="text-2xl font-bold text-gray-900">Rp 5.000.000</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Pengeluaran Bulan Ini -->
                <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 transform hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Pengeluaran (Bulan Ini)</p>
                            <p class="text-2xl font-bold text-gray-900">Rp 2.750.000</p>
                        </div>
                    </div>
                </div>

                 <!-- Card 4: Tagihan Berikutnya -->
                 <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 transform hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Tagihan Berikutnya</p>
                            <p class="text-2xl font-bold text-gray-900">Rp 350.000</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Placeholder untuk Grafik dan Tabel --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Grafik -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-lg rounded-xl p-6">
                    <h3 class="font-semibold text-lg text-gray-800 mb-4">Grafik Pemasukan vs Pengeluaran</h3>
                    <div class="h-80 bg-gray-200 rounded-lg flex items-center justify-center">
                        <p class="text-gray-500">[Tempat untuk grafik]</p>
                    </div>
                </div>
                <!-- Transaksi Terakhir -->
                <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6">
                    <h3 class="font-semibold text-lg text-gray-800 mb-4">Transaksi Terakhir</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">Gaji Bulanan</p>
                                <p class="text-sm text-gray-500">Pemasukan</p>
                            </div>
                            <p class="font-medium text-green-600">+ Rp 5.000.000</p>
                        </div>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">Belanja Bulanan</p>
                                <p class="text-sm text-gray-500">Pengeluaran</p>
                            </div>
                            <p class="font-medium text-red-600">- Rp 1.200.000</p>
                        </div>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">Bayar Listrik</p>
                                <p class="text-sm text-gray-500">Tagihan</p>
                            </div>
                            <p class="font-medium text-red-600">- Rp 350.000</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
