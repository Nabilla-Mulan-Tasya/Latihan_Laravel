<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit dosen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('dosen.update', $dsn->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-white">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $dsn->nama) }}"
                               class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-white">NID</label>
                        <input type="text" name="nid" value="{{ old('nid', $dsn->nid) }}"
                               class="border rounded w-full px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-white">Mata Kuliah</label>
                        <input type="text" name="MataKuliah" value="{{ old('MataKuliah', $dsn->MataKuliah) }}"
                               class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-white">Alamat</label>
                        <input type="text" name="alamat" value="{{ old('alamat', $dsn->alamat) }}"
                        class="border rounded w-full px-3 py-2">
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
</x-app-layout>

