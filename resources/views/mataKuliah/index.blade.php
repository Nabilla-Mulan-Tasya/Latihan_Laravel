<x-app-layout> 
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data MataKuliah') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form Tambah MataKuliah --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-semibold text-lg mb-4">Tambah Mata Kuliah</h3>
                    <form method="POST" action="{{ route('matakuliah.store') }}" class="space-y-4">
                        @csrf
                        <input type="text" name="matkul" placeholder="Nama MataKuliah"
                               class="border-gray-300 rounded-md w-full text-black">
                        <input type="text" name="deskripsi" placeholder="Deskripsi"
                               class="border-gray-300 rounded-md w-full text-black">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Simpan
                        </button>
                    </form>
                </div>
            </div>

            {{-- List MataKuliah --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-semibold text-lg mb-4">List Mata Kuliah</h3>
                    <table class="table-auto w-full border">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="px-4 py-2 border">Nama Mata Kuliah</th>
                                <th class="px-4 py-2 border">Deskripsi</th>
                                <th class="px-4 py-2 border text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $mataKuliah)
                                <tr>
                                    <td class="border px-4 py-2">{{ $mataKuliah->matkul }}</td>
                                    <td class="border px-4 py-2">{{ $mataKuliah->deskripsi }}</td>
                                    <td class="border px-4 py-2 text-center space-x-2">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('matakuliah.edit', $mataKuliah->id) }}" 
                                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                           Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('matakuliah.destroy', $mataKuliah->id) }}" 
                                              method="POST" class="inline-block"
                                              onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
