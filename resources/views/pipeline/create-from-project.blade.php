{{-- resources/views/pipeline/create-from-project.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('partnership.daftar_projects.show', $project->slug ?? $project->id) }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Buat Pipeline dari Project</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Data project akan otomatis terisi</p>
                </div>
            </div>

            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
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

        {{-- Info Card Project --}}
        <div class="mb-6 p-5 bg-blue-50 border border-blue-200 rounded-2xl">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-blue-900 text-sm">Project: {{ $project->nama_paket ?? $project->projectreg_name ?? 'Project' }}</h3>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-1 mt-2 text-xs text-blue-700">
                        <!-- <div>📍 {{ $project->alamat_proyek ?? $project->location ?? '-' }}</div> -->
                        <!-- <div>📋 Status: {{ $project->status ?? '-' }}</div> -->
                        <div>👤 Customer: {{ $customer->company_name ?? $customer->customer_name ?? '-' }}</div>
                        <div>📅 Tipe: {{ $customer->customerType->name ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

    

            {{-- Include form content --}}
            @include('pipeline._form_generate', [
                'customers' => $customers ?? [],
                'wilayah' => $wilayah ?? [],
                'products' => $products ?? [],
                'pipeline_code' => $pipeline_code ?? '',
                'bciList' => $bciList ?? [],
                'documentTypes' => $documentTypes ?? []
            ])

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
            
            // ============ AUTO POPULATE DATA FROM PROJECT ============
            
            // 1. Pipeline Name - ambil dari project
            const pipelineName = document.getElementById('pipeline_name');
            if (pipelineName) {
                pipelineName.value = '{{ $project->nama_paket ?? $project->name ?? '' }}';
            }
            
            // 2. Alamat Proyek
            const alamatProyek = document.querySelector('textarea[name="alamat_proyek"]');
            if (alamatProyek) {
                alamatProyek.value = '{{ $project->alamat ?? $project->location ?? '' }}';
            }
            
            // 3. Wilayah - set selected
            const wilayahSelect = document.querySelector('select[name="kode_wilayah_id"]');
            if (wilayahSelect) {
                const wilayahId = '{{ $project->kode_wilayah_id ?? $project->wilayah_id ?? '' }}';
                if (wilayahId) {
                    for (let i = 0; i < wilayahSelect.options.length; i++) {
                        if (wilayahSelect.options[i].value == wilayahId) {
                            wilayahSelect.selectedIndex = i;
                            break;
                        }
                    }
                }
            }
            
            // 4. AUTO ADD STAKEHOLDER (CUSTOMER)
            setTimeout(function() {
                const stakeholderSelect = document.getElementById('stakeholder_select');
                if (stakeholderSelect && typeof addStakeholder === 'function') {
                    // Cari option dengan customer id
                    const customerId = '{{ $customer->id }}';
                    for (let i = 0; i < stakeholderSelect.options.length; i++) {
                        if (stakeholderSelect.options[i].value == customerId) {
                            stakeholderSelect.selectedIndex = i;
                            addStakeholder();
                            break;
                        }
                    }
                }
            }, 1000);
            
            // 5. Set estimate value jika ada di project
            const estimateValue = document.getElementById('estimate_value');
            if (estimateValue && '{{ $project->nilai_kontrak ?? 0 }}' > 0) {
                estimateValue.value = '{{ $project->nilai_kontrak ?? 0 }}';
                if (typeof formatRupiah === 'function') {
                    formatRupiah(estimateValue);
                }
            }
            
            // 6. Set tanggal jika ada
            const estimateStart = document.querySelector('input[name="estimate_const_start"]');
            const estimateEnd = document.querySelector('input[name="estimate_const_end"]');
            if (estimateStart && '{{ $project->start_date ?? '' }}') {
                estimateStart.value = '{{ $project->start_date ?? '' }}';
            }
            if (estimateEnd && '{{ $project->end_date ?? '' }}') {
                estimateEnd.value = '{{ $project->end_date ?? '' }}';
            }
        });
    </script>
</x-app-layout>
