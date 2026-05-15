<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Pipeline Stage') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800">Form Tambah Pipeline Stage</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Isi data stage pipeline dengan benar</p>
                </div>

                <form action="{{ route('admin.pipeline_stage.store') }}" method="POST" class="p-6">
                    @csrf
                    
                    <div class="space-y-5">
                        <!-- Stage Name -->
                        <div>
                            <label for="stage_name" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Stage Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="stage_name" 
                                   id="stage_name" 
                                   value="{{ old('stage_name') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('stage_name') border-red-500 @enderror"
                                   placeholder=""
                                   required>
                            @error('stage_name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stage Percent -->
                        <div>
                            <label for="stage_percent" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Stage Percent (%) <span class="text-red-500">*</span>
                            </label>
                            
                            <!-- Number Input -->
                            <input type="number" 
                                   name="stage_percent" 
                                   id="stage_percent" 
                                   value="{{ old('stage_percent', 0) }}"
                                   step="1"
                                   min="0"
                                   max="100"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('stage_percent') border-red-500 @enderror"
                                   placeholder="0 - 100"
                                   required>
                            
                            <!-- Slider -->
                            <div class="mt-3">
                                <input type="range" 
                                       min="0" 
                                       max="100" 
                                       step="1"
                                       value="{{ old('stage_percent', 0) }}"
                                       oninput="updatePercent(this.value)"
                                       class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                <div class="flex justify-between text-xs text-gray-500 mt-1 px-1">
                                    <span>0%</span>
                                    <span>25%</span>
                                    <span>50%</span>
                                    <span>75%</span>
                                    <span>100%</span>
                                </div>
                            </div>
                            
                            <!-- Live Preview -->
                            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs text-gray-600">Preview:</span>
                                    <span class="text-sm font-semibold text-gray-700" id="percentPreview">0%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300" 
                                         id="progressPreview"
                                         style="width: 0%; background: linear-gradient(90deg, #3b82f6, #8b5cf6);">
                                    </div>
                                </div>
                            </div>
                            
                            @error('stage_percent')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-xs text-gray-500">Masukkan nilai antara 0 - 100 persen</p>
                            @enderror
                        </div>

                        <!-- Info Note -->
                        <div class="bg-blue-50 rounded-lg p-3 border border-blue-100">
                            <div class="flex gap-2">
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-xs text-blue-700">Pastikan persentase stage unik dan tidak duplikat dengan stage lainnya.</p>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3 pt-2">
                            <button type="submit" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                                </svg>
                                Simpan Data
                            </button>
                           
                            <a href="{{ route('admin.pipeline_stage.index') }}" 
                               class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 text-center">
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
        function updatePercent(value) {
            // Update number input
            document.getElementById('stage_percent').value = value;
            // Update preview text
            document.getElementById('percentPreview').innerText = value + '%';
            // Update progress bar preview
            document.getElementById('progressPreview').style.width = value + '%';
        }

        // Sync number input to slider and preview
        const percentInput = document.getElementById('stage_percent');
        const slider = document.querySelector('input[type="range"]');
        
        if(percentInput && slider) {
            percentInput.addEventListener('input', function() {
                let value = this.value;
                if (value < 0) value = 0;
                if (value > 100) value = 100;
                slider.value = value;
                document.getElementById('percentPreview').innerText = value + '%';
                document.getElementById('progressPreview').style.width = value + '%';
            });
        }
    </script>
</x-app-layout>