<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Pipeline Stage') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-amber-50 to-amber-100">
                    <h3 class="text-lg font-semibold text-gray-800">Form Edit Pipeline Stage</h3>
                    <p class="text-sm text-gray-600 mt-0.5">Ubah data stage pipeline</p>
                </div>

                <form action="{{ route('admin.pipeline_stage.update', $stage->id) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <!-- Stage Name -->
                        <div>
                            <label for="stage_name" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    Stage Name  <span class="text-red-500">*</span>
                                </span>
                               
                            </label>
                            <input type="text" 
                                   name="stage_name" 
                                   id="stage_name" 
                                   value="{{ old('stage_name', $stage->stage_name) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition @error('stage_name') border-red-500 @enderror"
                                   placeholder="Masukkan nama stage"
                                   required>
                            @error('stage_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stage Percent -->
                        <div>
                            <label for="stage_percent" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                    Stage Percent (%)           <span class="text-red-500">*</span>
                                </span>
                      
                            </label>
                            <input type="number" 
                                   name="stage_percent" 
                                   id="stage_percent" 
                                   value="{{ old('stage_percent', $stage->stage_percent) }}"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition @error('stage_percent') border-red-500 @enderror"
                                   placeholder="0 - 100"
                                   required>
                            <div class="mt-3">
                                <input type="range" 
                                       min="0" 
                                       max="100" 
                                       step="0.01"
                                       value="{{ old('stage_percent', $stage->stage_percent) }}"
                                       oninput="document.getElementById('stage_percent').value = this.value"
                                       class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span>0%</span>
                                    <span>25%</span>
                                    <span>50%</span>
                                    <span>75%</span>
                                    <span>100%</span>
                                </div>
                            </div>
                            @error('stage_percent')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-sm text-gray-500">Nilai antara 0 - 100 persen</p>
                            @enderror
                        </div>

                        <!-- Info Note -->
                        <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-100">
                            <div class="flex gap-2">
                                <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <p class="text-sm text-yellow-700">Persentase harus unik dan tidak boleh sama dengan stage lainnya.</p>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 shadow-sm">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Update Data
                            </button>
                            <a href="{{ route('admin.pipeline_stage.index') }}" 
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
        const percentInput = document.getElementById('stage_percent');
        const slider = document.querySelector('input[type="range"]');
        
        if(percentInput && slider) {
            percentInput.addEventListener('input', function() {
                slider.value = this.value;
            });
        }
    </script>
</x-app-layout>