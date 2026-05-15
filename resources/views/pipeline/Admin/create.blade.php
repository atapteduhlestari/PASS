{{-- resources/views/pipeline/admin/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('pipeline.index') }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Pipeline - FORM</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Isi semua data yang diperlukan</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">

        {{-- Validation Errors --}}
        @if($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-red-700">Terdapat {{ $errors->count() }} kesalahan pada form:</p>
                <ul class="mt-1 text-sm text-red-600 list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
        <form action="{{ route('admin.pipeline.storeAdmin') }}"
              method="POST"
              enctype="multipart/form-data"
              id="pipeline-form"
                onsubmit="return prepareFormSubmit()">
            @csrf

            {{-- Include form content --}}
            @include('pipeline.Admin._form', [
                'customers' => $customers ?? [],
                'wilayah' => $wilayah ?? [],
                'products' => $products ?? [],
                'pipeline_code' => $pipeline_code ?? ''
            ])

           
        </form>
    </div>

    <script>
        // Sync action bar total with grand total
        const observer = new MutationObserver(() => {
            const gt = document.getElementById('display-grand-total');
            const ab = document.getElementById('action-bar-total');
            if (gt && ab) ab.textContent = gt.textContent;
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            const gt = document.getElementById('display-grand-total');
            if (gt) observer.observe(gt, { childList: true, subtree: true, characterData: true });
        });
    </script>
</x-app-layout>