<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
    </x-slot>

<div class="py-1 px-4 sm:px-6 lg:px-8">
    <div class="max-w-8xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Edit Unit</h2>
            </div>
            <form action="{{ route('admin.unit.update', $unit) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Unit -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Unit</label>
                    <input type="text" name="unit_name" value="{{ old('unit_name', $unit->unit_name) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                        required>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('admin.unit.index') }}"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition duration-300">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</x-app-layout>