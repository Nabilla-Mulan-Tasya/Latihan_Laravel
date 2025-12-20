<x-app-layout>
    <div x-data="{ open: false, tentang: null }">

        {{-- HEADER --}}
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Landing Page — Kelola Konten Tentang
            </h2>
        </x-slot>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                {{-- FLASH MESSAGE --}}
                @if (session('success'))
                    <div class="mb-4 p-4 rounded bg-green-200 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- CARD --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">

                        {{-- TITLE & BUTTON --}}
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-semibold text-lg">
                                Landing Tentang LP3I
                            </h3>

                            <button
                                @click="open=true; tentang={id:null,key:'',value:'',type:'text',status:1}"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                + Tambah Konten
                            </button>
                        </div>

                        {{-- TABLE --}}
                        <table class="table-auto w-full border">
                            <thead>
                                <tr class="bg-gray-200 text-gray-700">
                                    <th class="px-3 py-2">Key</th>
                                    <th class="px-3 py-2">Value</th>
                                    <th class="px-3 py-2 w-24">Type</th>
                                    <th class="px-3 py-2 w-24">Status</th>
                                    <th class="px-3 py-2 w-24 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($tentangs as $item)
                                    <tr class="border-t">
                                        <td class="px-3 py-2 font-medium">
                                            {{ $item->key }}
                                        </td>

                                        <td class="px-3 py-2">
                                            @if ($item->type === 'image')
                                                <img src="{{ asset('storage/' . $item->value) }}"
                                                    class="h-16 rounded shadow">
                                            @else
                                                {{ Str::limit($item->value, 80) }}
                                            @endif
                                        </td>

                                        <td class="px-3 py-2 capitalize">
                                            {{ $item->type }}
                                        </td>

                                        <td class="px-3 py-2">
                                            <span class="{{ $item->status ? 'text-green-600' : 'text-gray-500' }}">
                                                {{ $item->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>

                                        <td class="px-3 py-2 text-center">
                                            <button
                                                class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                                                @click="open=true; tentang={{ $item->toJson() }}">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL FORM --}}
        <div x-show="open"
             class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-80 p-6 z-50">

            <div x-show="open" x-transition.duration.500ms
                 class="bg-white dark:bg-gray-800 p-6 rounded-xl w-full max-w-md shadow-2xl"
                 @click.away="open = false">

                <h2 class="text-xl font-semibold mb-4 text-white"
                    x-text="tentang?.id ? 'Edit Konten Tentang' : 'Tambah Konten Tentang'">
                </h2>

                <form method="POST"
                      :action="tentang?.id
                        ? '/admin/landing/tentang/' + tentang.id
                        : '{{ route('admin.landing.tentang.store') }}'"
                      enctype="multipart/form-data">
                    @csrf

                    <template x-if="tentang?.id">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    {{-- KEY (ONLY ADD) --}}
                    <template x-if="!tentang?.id">
                        <div class="mb-4">
                            <label class="block font-medium mb-1 text-white">Key</label>
                            <input type="text" name="key" x-model="tentang.key"
                                   class="w-full border rounded px-3 py-2" required>
                        </div>
                    </template>

                    {{-- IMAGE --}}
                    <template x-if="tentang?.type === 'image'">
                        <div class="mb-4">
                            <label class="block font-medium mb-1 text-white">Upload Gambar</label>
                            <input type="file" name="value"
                                   class="w-full border rounded px-3 py-2">

                            <template x-if="tentang.value">
                                <div class="mt-2">
                                    <img :src="'/storage/' + tentang.value"
                                        class="h-24 rounded shadow">
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- TEXT --}}
                    <template x-if="tentang?.type !== 'image'">
                        <div class="mb-4">
                            <label class="block font-medium mb-1 text-white">Value</label>
                            <textarea name="value" rows="5"
                                      x-model="tentang.value"
                                      class="w-full border rounded px-3 py-2"></textarea>
                        </div>
                    </template>

                    {{-- STATUS --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-1 text-white">Status</label>
                        <select name="status" x-model="tentang.status"
                                class="w-full border rounded px-3 py-2">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    {{-- ACTION --}}
                    <div class="flex justify-end gap-3 mt-5">
                        <button type="button" @click="open = false"
                                class="px-4 py-2 bg-gray-500 text-white rounded">
                            Cancel
                        </button>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Save
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</x-app-layout>
