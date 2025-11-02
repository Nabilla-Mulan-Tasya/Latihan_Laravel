<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-dark dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('mahasiswa.update', $mhs->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label class="block text-gray-800 dark:text-gray-200 mb-1">Nama</label>
                        <input type="text" name="nama" 
                               value="{{ old('nama', $mhs->nama) }}"
                               class="border-gray-300 rounded-md w-full px-3 py-2 text-black">
                    </div>

                    {{-- NIM --}}
                    <div class="mb-4">
                        <label class="block text-gray-800 dark:text-gray-200 mb-1">NIM</label>
                        <input type="text" name="nim" 
                               value="{{ old('nim', $mhs->nim) }}"
                               class="border-gray-300 rounded-md w-full px-3 py-2 text-black">
                    </div>

                    {{-- Kelas --}}
                    <div class="mb-4">
                        <label class="block text-white">Kelas</label>
                        <select name="kelas_id" class="border rounded w-full px-3 py-2">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $kls)
                        <option value="{{ $kls->id }}" {{ $mhs->kelas_id == $kls->id ? 'selected' : '' }}>
                        {{ $kls->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>
    
                    {{-- Tombol Aksi --}}
                    <div class="flex items-center">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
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
