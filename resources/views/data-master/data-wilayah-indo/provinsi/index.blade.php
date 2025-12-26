<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Provinsi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow rounded p-6 space-y-4">

                {{-- TOOLBAR TABLE --}}
                <div class="flex justify-end">
                    <a href="{{ route('wilayah.provinsi.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Provinsi
                    </a>
                </div>

                {{-- TABLE --}}
                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">ID Provinsi</th>
                            <th class="px-4 py-2 text-left">Nama Provinsi</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t">
                            <td class="px-4 py-2">31</td>
                            <td class="px-4 py-2 font-medium">DKI Jakarta</td>
                            <td class="px-4 py-2 text-center space-x-3">
                                <button onclick="openModal()"
                                        class="text-blue-600 hover:underline">
                                    Detail
                                </button>
                                <a href="{{ route('wilayah.provinsi.edit') }}"
                                   class="text-yellow-600 hover:underline">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div id="detailModal"
         class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Detail Provinsi</h3>

            <div class="space-y-2 text-sm">
                <p><strong>ID Provinsi:</strong> 31</p>
                <p><strong>Nama Provinsi:</strong> DKI Jakarta</p>
            </div>

            <div class="text-right mt-6">
                <button onclick="closeModal()"
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function openModal() {
            const modal = document.getElementById('detailModal')
            modal.classList.remove('hidden')
            modal.classList.add('flex')
        }

        function closeModal() {
            const modal = document.getElementById('detailModal')
            modal.classList.add('hidden')
            modal.classList.remove('flex')
        }
    </script>
</x-app-layout>
