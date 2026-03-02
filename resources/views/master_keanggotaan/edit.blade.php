<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Master Keanggotaan
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('admin.master-keanggotaan.update', $masterKeanggotaan->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('master_keanggotaan._form')

                <div class="mt-6 flex justify-end">
                    <a href="{{ route('admin.master-keanggotaan.index') }}"
                       class="mr-3 px-4 py-2 bg-gray-300 rounded-md">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>