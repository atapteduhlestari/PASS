<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Customer Type
            </h2>
        </div>
    </x-slot>

    <div class="py-8 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <h1 class="text-xl font-bold mb-6">
                CUSTOMER TYPE - EDIT FORM
            </h1>

            {{-- GLOBAL ERROR --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.customer-types.update', $customerType) }}"
                  novalidate>
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-6">

                    {{-- KOLOM KIRI --}}
                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select name="category"
                                    required
                                    class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Pilih Category --</option>
                                <option value="End User"
                                    @selected(old('category', $customerType->category)=='End User')>
                                    End User
                                </option>
                                <option value="B2B"
                                    @selected(old('category', $customerType->category)=='B2B')>
                                    B2B
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Jenis <span class="text-red-500">*</span>
                            </label>
                            <select name="kelompok"
                                    required
                                    class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="owner"
                                    @selected(old('kelompok', $customerType->kelompok)=='Owner')>
                                    Owner
                                </option>
                                <option value="arsitek"
                                    @selected(old('kelompok', $customerType->kelompok)=='Arsitek')>
                                    Arsitek
                                </option>
                                <option value="contractor"
                                    @selected(old('kelompok', $customerType->kelompok)=='Contractor')>
                                    Contractor
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Name <span class="text-red-500">*</span>
                            </label>
                            <input name="name"
                                   value="{{ old('name', $customerType->name) }}"
                                   required
                                   class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Description
                            </label>
                            <textarea name="description"
                                      rows="6"
                                      class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">{{ old('description', $customerType->description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ACTION --}}
                <div class="flex justify-end gap-3 mt-8">
                    <a href="{{ route('admin.customer-types.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white
                              px-6 py-2 rounded">
                        Kembali
                    </a>

                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white
                                   px-6 py-2 rounded">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
