<x-app-layout>
    {{-- Header Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Kategori') }}
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12" x-data="{ tab: 'income' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Navigasi Tab --}}
            <div class="mb-6 border-b border-gray-200">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <a href="#" @click.prevent="tab = 'income'"
                       :class="{ 'border-indigo-500 text-indigo-600': tab === 'income', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'income' }"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Kategori Pemasukan
                    </a>
                    <a href="#" @click.prevent="tab = 'expense'"
                       :class="{ 'border-indigo-500 text-indigo-600': tab === 'expense', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'expense' }"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Kategori Pengeluaran
                    </a>
                </nav>
            </div>

            {{-- Konten Tab Pemasukan --}}
            <div x-show="tab === 'income'" class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Daftar Kategori Pemasukan</h3>
                    <a href="{{ route('income-categories.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Tambah Baru
                    </a>
                </div>
                @include('partials.income-category-table', ['categories' => $incomeCategories])
            </div>

            {{-- Konten Tab Pengeluaran --}}
            <div x-show="tab === 'expense'" class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Daftar Kategori Pengeluaran</h3>
                    <a href="{{ route('expense-categories.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Tambah Baru
                    </a>
                </div>
                {{-- Kita akan butuh partial view untuk tabel kategori pengeluaran juga --}}
                @include('partials.expense-category-table', ['categories' => $expenseCategories])
            </div>

        </div>
    </div>
</x-app-layout>
