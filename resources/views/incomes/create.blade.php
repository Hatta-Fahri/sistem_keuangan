<x-app-layout>
    {{-- Bagian Header Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pemasukan Baru') }}
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                {{-- Menampilkan Error Validasi --}}
                @if ($errors->any())
                    <div class="mb-4">
                        <div class="font-medium text-red-600">{{ __('Whoops! Something went wrong.') }}</div>
                        <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('incomes.store') }}">
                    @csrf

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block font-medium text-sm text-gray-700">{{ __('Deskripsi') }}</label>
                        <input id="description" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="text" name="description" value="{{ old('description') }}" required autofocus />
                    </div>

                    <!-- Jumlah -->
                    <div class="mt-4">
                        <label for="amount" class="block font-medium text-sm text-gray-700">{{ __('Jumlah (Rp)') }}</label>
                        <input id="amount" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="number" name="amount" value="{{ old('amount') }}" required />
                    </div>

                    <!-- Kategori -->
                    <div class="mt-4">
                        <label for="income_category_id" class="block font-medium text-sm text-gray-700">{{ __('Kategori') }}</label>
                        <select name="income_category_id" id="income_category_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('income_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                     <!-- Tanggal -->
                     <div class="mt-4">
                        <label for="date" class="block font-medium text-sm text-gray-700">{{ __('Tanggal') }}</label>
                        <input id="date" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required />
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('incomes.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                            Batal
                        </a>

                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
