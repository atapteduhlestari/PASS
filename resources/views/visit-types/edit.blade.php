<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Visit Type
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Error Message --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <strong class="font-bold">Terjadi kesalahan!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <form action="{{ route('admin.visit-types.update', $visitType->slug) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="p-6 space-y-6">
                        {{-- Nama Visit (Radio Button) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Nama Visit <span class="text-red-500">*</span>
                            </label>
                            <div class="flex space-x-6">
                                <label class="inline-flex items-center">
                                    <input type="radio" 
                                           name="nama_visit" 
                                           value="visit" 
                                           {{ old('nama_visit', $visitType->nama_visit) == 'visit' ? 'checked' : '' }}
                                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                           required>
                                    <span class="ml-2 text-sm text-gray-700">Visit</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" 
                                           name="nama_visit" 
                                           value="call" 
                                           {{ old('nama_visit', $visitType->nama_visit) == 'call' ? 'checked' : '' }}
                                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                           required>
                                    <span class="ml-2 text-sm text-gray-700">Call</span>
                                </label>
                            </div>
                            @error('nama_visit')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jenis Visit (Free Text) --}}
                        <div>
                            <label for="jenis_visit" class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Visit <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="jenis_visit" 
                                   id="jenis_visit" 
                                   value="{{ old('jenis_visit', $visitType->jenis_visit) }}"
                                   maxlength="50"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none @error('jenis_visit') border-red-500 @enderror"
                                   placeholder="Masukkan jenis visit (contoh: Rutin, Non-Rutin, Layanan, Emergency, dll)"
                                   required>
                            <p class="mt-1 text-sm text-gray-500">
                                Bisa diisi bebas sesuai kebutuhan. Maksimal 50 karakter.
                            </p>
                            @error('jenis_visit')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                       

                        {{-- Preview Info --}}
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-start space-x-3">
                                <svg class="h-5 w-5 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="text-sm text-blue-700">
                                    <p><span class="font-medium">Informasi:</span></p>
                                    <ul class="list-disc list-inside mt-1 space-y-1">
                                        <li>Nama Visit hanya bisa dipilih antara <span class="font-mono bg-blue-100 px-1 rounded">visit</span> atau <span class="font-mono bg-blue-100 px-1 rounded">call</span></li>
                                        <li>Jenis Visit bisa diisi bebas (contoh: Rutin, Non-Rutin, Layanan, Emergency, dll)</li>
                                        <li>Slug akan otomatis diperbarui jika ada perubahan data</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Footer --}}
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.visit-types.index') }}" 
                           class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg transition duration-200">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition duration-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Update Visit Type
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>