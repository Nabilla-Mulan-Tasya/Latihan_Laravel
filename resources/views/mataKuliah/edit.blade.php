<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit MataKuliah') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="font-semibold text-lg mb-4">Form Edit Mata Kuliah</h2>

                    <form method="POST" action="{{ route('matakuliah.update', $mk->id) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        {{-- Input Nama MataKuliah --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">Nama Mata Kuliah</label>
                            <input type="text" name="matkul" value="{{ old('matkul', $mk->matkul) }}"
                                   class="border-gray-300 rounded-md w-full text-black">
                        </div>

                        {{-- Input Deskripsi --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">Deskripsi</label>
                            <input type="text" name="deskripsi" value="{{ old('deskripsi', $mk->deskripsi) }}"
                                   class="border-gray-300 rounded-md w-full text-black">
                        </div>

                        {{-- Tombol Simpan --}}
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Update
                        </button>

                        {{-- Tombol Batal --}}
                        <a href="{{ route('matakuliah.index') }}"
                           class="ml-2 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                            Batal
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
