<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Ruangan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-white font-medium mb-1">Kode Ruangan</label>
                        <input type="text" name="kode"
                               value="{{ old('kode', $ruangan->kode) }}"
                               class="border rounded w-full px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-white font-medium mb-1">Nama Ruangan</label>
                        <input type="text" name="nama"
                               value="{{ old('nama', $ruangan->nama) }}"
                               class="border rounded w-full px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-white font-medium mb-1">Kapasitas</label>
                        <input type="number" name="kapasitas"
                               value="{{ old('kapasitas', $ruangan->kapasitas) }}"
                               class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Update
                        </button>
                        <a href="{{ route('mahasiswa.index') }}"
                           class="ml-2 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
