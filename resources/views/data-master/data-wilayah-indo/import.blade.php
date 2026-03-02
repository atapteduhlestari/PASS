<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Import Wilayah Indonesia</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto">

        {{-- STEP 1: UPLOAD --}}
        @if(!session('preview'))
        <form method="POST"
              action="{{ route('wilayah.import.preview') }}"
              enctype="multipart/form-data">
            @csrf

            <input type="file" name="file" required class="mb-4">

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Preview Data
            </button>
        </form>
        @endif

        {{-- STEP 2: PREVIEW --}}
        @if(session('preview'))
            <form method="POST" action="{{ route('wilayah.import.process') }}">
                @csrf

                <div class="overflow-auto max-h-96 border mt-4">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th>ID</th>
                                <th>Tipe</th>
                                <th>Nama</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach(session('preview') as $row)
                            <tr class="border-b">
                                <td>{{ $row['id'] }}</td>
                                <td>{{ $row['tipe'] }}</td>
                                <td>{{ $row['nama'] }}</td>
                                <td>
                                    @if($row['error'])
                                        <span class="text-red-600">{{ $row['error'] }}</span>
                                    @else
                                        <span class="text-green-600">OK</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex justify-end">
                    <button class="px-6 py-2 bg-green-600 text-white rounded">
                        Konfirmasi Import
                    </button>
                </div>
            </form>
        @endif

    </div>
</x-app-layout>
