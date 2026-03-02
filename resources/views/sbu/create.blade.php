<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Data Partner
        </h2>
    </x-slot>

    <div class="py-3 px-4">
        <div class="bg-white shadow rounded-lg p-6 w-full">
            <div class="bg-white shadow rounded-lg p-6">

                {{-- FORM --}}
                <form class="space-y-6 w-full">

                    {{-- Nama SBU --}}
                    <div>
                        <label class="block font-medium">Nama SBU Koordinator</label>
                        <input type="text" class="w-full border rounded p-2">
                    </div>

                    {{-- Direktur --}}
                    <div>
                        <label class="block font-medium">Direktur</label>
                        <input type="text" class="w-full border rounded p-2">
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block font-medium">Alamat</label>
                        <textarea class="w-full border rounded p-2"></textarea>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block font-medium">Email</label>
                        <input type="email" class="w-full border rounded p-2">
                    </div>

                    {{-- DETAIL WILAYAH --}}
                    <div x-data="{ details: [{ provinsi: '', kabupaten: '' }] }">
                        <label class="block font-medium mb-2">
                            Detail Provinsi & Kabupaten/Kota
                        </label>

                        <template x-for="(item, index) in details" :key="index">
                            <div class="border rounded p-4 mb-3 bg-gray-50">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-sm font-medium">Provinsi</label>
                                        <input type="text"
                                            x-model="item.provinsi"
                                            class="w-full border rounded p-2"
                                            placeholder="Contoh: Jawa Barat">
                                    </div>

                                    <div>
                                        <label class="text-sm font-medium">Kabupaten / Kota</label>
                                        <input type="text"
                                            x-model="item.kabupaten"
                                            class="w-full border rounded p-2"
                                            placeholder="Contoh: Bekasi, Bandung">
                                    </div>
                                </div>

                                <button type="button"
                                    @click="details.splice(index, 1)"
                                    x-show="details.length > 1"
                                    class="mt-3 text-sm text-red-600 hover:underline">
                                    Hapus Detail
                                </button>
                            </div>
                        </template>

                        <button type="button"
                            @click="details.push({ provinsi: '', kabupaten: '' })"
                            class="text-blue-600 text-sm hover:underline">
                            + Tambah Detail Wilayah
                        </button>
                    </div>

                    {{-- ACTION --}}
                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded">
                            Simpan
                        </button>

                        <a href="{{ route('sbu.index') }}"
                           class="bg-gray-300 px-4 py-2 rounded">
                            Kembali
                        </a>
                    </div>

                </form>
                {{-- END FORM --}}

            </div>
        </div>
    </div>
</x-app-layout>
