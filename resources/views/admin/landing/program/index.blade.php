<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Programs') }}
        </h2>
    </x-slot>

    <div x-data="programPage()" class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Add --}}
            <div class="mb-6">
                <button @click="openCreateModel()"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Tambah Program
                </button>
            </div>

            {{-- Table --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="font-semibold text-lg mb-4">Daftar Programs</h3>

                    {{-- TABEL: perbaikan tata letak --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-300 divide-y divide-gray-300">
                            <thead class="bg-gray-200 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-center w-24 border">Gambar</th>
                                    <th class="px-4 py-3 border text-left">Title</th>
                                    <th class="px-4 py-3 border w-28 text-center">Icon</th>
                                    <th class="px-4 py-3 border w-20 text-center">Pos</th>
                                    <th class="px-4 py-3 border w-24 text-center">Status</th>
                                    <th class="px-4 py-3 border w-40 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300">
                                @foreach ($program as $program)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        {{-- Gambar --}}
                                        <td class="border px-4 py-2 text-center">
                                        @if (!empty($program->image))
                                            <img src="{{ asset('storage/' . $program->image) }}" class="h-12 mx-auto rounded">
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                        {{-- Title --}}
                                        <td class="border px-4 py-3 align-middle">
                                            <div class="font-medium text-gray-800 dark:text-gray-100">
                                                {{ $program->title }}
                                            </div>
                                        </td>

                                        {{-- Icon --}}
                                        <td class="border px-4 py-3 text-center align-middle text-gray-700 dark:text-gray-200">
                                            {{ $program->icon ?? '-' }}
                                        </td>

                                        {{-- Position --}}
                                        <td class="border px-4 py-3 text-center align-middle font-semibold">
                                            {{ $program->position }}
                                        </td>

                                        {{-- Status --}}
                                        <td class="border px-4 py-3 text-center align-middle">
                                            <span class="px-2 py-1 rounded text-xs text-white
                                                {{ $program->status ? 'bg-green-600' : 'bg-red-600' }}">
                                                {{ $program->status ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="border px-4 py-3 text-center align-middle">
                                            <div class="flex items-center justify-center gap-2">
                                                <button @click="openEditModal({{ $program }})"
                                                    class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600">
                                                    Edit
                                                </button>

                                                <form action="{{ route('admin.landing.program.destroy', $program->id) }}"
                                                      method="POST" class="inline-block">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        onclick="return confirm('Hapus program ini?')"
                                                        class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{-- End tabel --}}
                </div>
            </div>
        </div>


        {{-- CREATE MODAL --}}
        <div x-show="showCreate" x-cloak class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50">
            <div @click.outside="showCreate = false" x-transition
                class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg w-96">

                <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Tambah Program</h2>

                <form method="POST" action="{{ route('admin.landing.program.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Title</label>
                        <input type="text" name="title"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100"
                            required>
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Description</label>
                        <textarea name="description"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100"></textarea>
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Icon</label>
                        <input type="text" name="icon"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100">
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Position</label>
                        <input type="number" name="position" value="0"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100"
                            required>
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Image</label>
                        <input type="file" name="image"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100">
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Status</label>
                        <select name="status"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button"
                            @click="showCreate=false"
                            class="px-4 py-2 bg-gray-500 text-white rounded">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- EDIT MODAL --}}
        <div x-show="showEdit" x-cloak class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
            <div @click.outside="showEdit = false" x-transition
                class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg w-96">

                <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Edit Program</h2>

                <form method="POST" :action="'/admin/landing/program/' + editData.id"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Title</label>
                        <input type="text" name="title" x-model="editData.title"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100"
                            required>
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Description</label>
                        <textarea name="description" x-model="editData.description"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100"></textarea>
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Icon</label>
                        <input type="text" name="icon" x-model="editData.icon"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100">
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Position</label>
                        <input type="number" name="position" x-model="editData.position"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100"
                            required>
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Image (ganti jika perlu)</label>
                        <input type="file" name="image"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100">
                        <template x-if="editData.image">
                            <img :src="'/storage/' + editData.image" class="mt-2 h-20 rounded">
                        </template>
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-700 dark:text-gray-200">Status</label>
                        <select name="status" x-model="editData.status"
                            class="border border-gray-300 rounded-md w-full px-3 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button"
                            @click="showEdit=false"
                            class="px-4 py-2 bg-gray-500 text-white rounded">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-yellow-600 text-white rounded">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Alpine controller --}}
    <script>
        function programPage() {
            return {
                showCreate: false,
                showEdit: false,
                editData: {},

                openCreateModel() {
                    this.showCreate = true;
                },

                openEditModal(item) {
                    this.editData = {
                        id: item.id,
                        title: item.title,
                        description: item.description,
                        icon: item.icon,
                        position: item.position,
                        status: item.status,
                        image: item.image ?? ''
                    };
                    this.showEdit = true;
                },
            }
        }
    </script>

</x-app-layout>
