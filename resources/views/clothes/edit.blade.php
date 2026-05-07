<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                Edit Pakaian
            </h2>

            <a href="{{ route('clothes.index') }}"
               class="inline-flex items-center px-5 py-2.5 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-xl font-semibold text-xs text-gray-700 dark:text-white uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 transition duration-200">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-3xl border border-gray-100 dark:border-gray-700 overflow-hidden">

                {{-- Header --}}
                <div class="px-8 py-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                        Form Edit Pakaian
                    </h3>

                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Update data pakaian sesuai kebutuhan.
                    </p>
                </div>

                {{-- Form --}}
                <form action="{{ route('clothes.update', $clothes->id) }}"
                      method="POST"
                      class="p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Nama Pakaian --}}
                    <div>
                        <label for="nama_pakaian"
                               class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Nama Pakaian
                        </label>

                        <input type="text"
                               name="nama_pakaian"
                               id="nama_pakaian"
                               value="{{ old('nama_pakaian', $clothes->nama_pakaian) }}"
                               @role('staff') disabled @endrole
                               class="w-full rounded-2xl border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm disabled:bg-gray-100 disabled:dark:bg-gray-700 disabled:cursor-not-allowed">

                        @error('nama_pakaian')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Ukuran --}}
                    <div>
                        <label for="ukuran"
                               class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Ukuran
                        </label>

                        <select name="ukuran"
                                id="ukuran"
                                @role('staff') disabled @endrole
                                class="w-full rounded-2xl border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm disabled:bg-gray-100 disabled:dark:bg-gray-700 disabled:cursor-not-allowed">

                            <option value="S" {{ old('ukuran', $clothes->ukuran) == 'S' ? 'selected' : '' }}>S</option>
                            <option value="M" {{ old('ukuran', $clothes->ukuran) == 'M' ? 'selected' : '' }}>M</option>
                            <option value="L" {{ old('ukuran', $clothes->ukuran) == 'L' ? 'selected' : '' }}>L</option>
                            <option value="XL" {{ old('ukuran', $clothes->ukuran) == 'XL' ? 'selected' : '' }}>XL</option>
                        </select>

                        @error('ukuran')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label for="stok"
                               class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Stok
                        </label>

                        <input type="number"
                               name="stok"
                               id="stok"
                               value="{{ old('stok', $clothes->stok) }}"
                               class="w-full rounded-2xl border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">

                        @error('stok')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label for="harga"
                               class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Harga
                        </label>

                        <input type="number"
                               name="harga"
                               id="harga"
                               value="{{ old('harga', $clothes->harga) }}"
                               @role('staff') disabled @endrole
                               class="w-full rounded-2xl border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm disabled:bg-gray-100 disabled:dark:bg-gray-700 disabled:cursor-not-allowed">

                        @error('harga')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Info Staff --}}
                    @role('staff')
                        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-700 dark:border-amber-800 dark:bg-amber-900/20 dark:text-amber-300">
                            Anda login sebagai <strong>Staff</strong>, hanya dapat mengupdate stok pakaian.
                        </div>
                    @endrole

                    {{-- Button --}}
                    <div class="flex items-center justify-end gap-3 pt-4">

                        <a href="{{ route('clothes.index') }}"
                           class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-white text-xs font-semibold uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex items-center px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold uppercase tracking-widest shadow-lg shadow-indigo-500/20 transition duration-200">
                            Update
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
