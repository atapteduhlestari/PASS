<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Pipeline PF') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800">Form Tambah Pipeline PF</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Isi data pipeline PF dengan benar</p>
                </div>

                <form action="{{ route('admin.pipeline_pf.store') }}" method="POST" class="p-6">
                    @csrf
                    
                    <div class="space-y-6">
                        <!-- PF Name -->
                        <div>
                            <label for="pf_name" class="block text-sm font-medium text-gray-700 mb-2">
                                PF Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="pf_name" 
                                   id="pf_name" 
                                   value="{{ old('pf_name') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('pf_name') border-red-500 @enderror"
                                   placeholder="Masukkan nama PF"
                                   required>
                            @error('pf_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- PF Percent -->
                        <div>
                            <label for="pf_percent" class="block text-sm font-medium text-gray-700 mb-2">
                                PF Percent (%) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="pf_percent" 
                                   id="pf_percent" 
                                   value="{{ old('pf_percent') }}"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('pf_percent') border-red-500 @enderror"
                                   placeholder="0 - 100"
                                   required>
                            <div class="mt-2">
                                <input type="range" 
                                       min="0" 
                                       max="100" 
                                       step="0.01"
                                       value="{{ old('pf_percent', 0) }}"
                                       oninput="document.getElementById('pf_percent').value = this.value"
                                       class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                            </div>
                            @error('pf_percent')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-sm text-gray-500">Nilai antara 0 - 100 persen</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit" 
                                    class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 shadow-sm">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                                </svg>
                                Simpan Data
                            </button>
                            <a href="{{ route('admin.pipeline_pf.index') }}" 
                               class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 shadow-sm text-center">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Sync slider with number input
        const percentInput = document.getElementById('pf_percent');
        const slider = document.querySelector('input[type="range"]');
        
        if(percentInput && slider) {
            percentInput.addEventListener('input', function() {
                slider.value = this.value;
            });
        }
    </script>
</x-app-layout>