<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail SBU Koordinator
            </h2>

            <a href="{{ route('admin.sbu.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="py-4 px-4">
        <div class="bg-white shadow rounded-lg p-6 max-w-5xl mx-auto">

            <h1 class="text-2xl font-bold mb-6">
                {{ $sbu->nama_sbu }}
            </h1>

            {{-- INFORMASI SBU --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700 mb-6">

                {{-- ID --}}
                <div>
                    <p class="font-medium">ID SBU</p>
                    <p class="text-gray-600 font-mono">
                        {{ $sbu->id }}
                    </p>
                </div>

                <div>
                    <p class="font-medium">Nama SBU</p>
                    <p>{{ $sbu->nama_sbu }}</p>
                </div>

                <div>
                    <p class="font-medium">Penanggung Jawab</p>
                    <p>{{ $sbu->penanggung_jawab }}</p>
                </div>

                <div>
                    <p class="font-medium">Email</p>
                    <p>{{ $sbu->email ?? '-' }}</p>
                </div>

                <div>
                    <p class="font-medium">No. Telp</p>
                    <p>{{ $sbu->telp ?? '-' }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="font-medium">Alamat</p>
                    <p>{{ $sbu->alamat ?? '-' }}</p>
                </div>

            </div>

            {{-- WILAYAH --}}
            <div>
                <h3 class="text-lg font-semibold mb-2">
                    Wilayah Koordinator
                </h3>

                <div class="border rounded-lg p-4 bg-gray-50 text-sm text-gray-700">

                    <p class="font-medium mb-2">Provinsi</p>

                    <ul class="list-disc ml-5 space-y-1">
                        @forelse ($sbu->provinsis as $provinsi)
                            <li>
                                {{ $provinsi->nama }}
                                <span class="text-xs text-gray-500">
                                    (ID: {{ $provinsi->id }})
                                </span>
                            </li>
                        @empty
                            <li>-</li>
                        @endforelse
                    </ul>

                </div>
            </div>

            {{-- ACTION --}}
            <div class="mt-6 flex gap-3">
                <a href="{{ route('admin.sbu.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded-lg">
                    Kembali
                </a>

                <a href="{{ route('admin.sbu.edit', $sbu->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">
                    Edit
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
