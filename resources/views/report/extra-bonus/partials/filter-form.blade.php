<form method="GET" action="{{ $route }}" class="space-y-4">
    <!-- Baris 1: Filter Utama -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <!-- Tahun -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
            <select name="year" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ ($filters['year'] ?? now()->year) == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Kuartal -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Kuartal</label>
            <select name="quarter" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">Semua Kuartal</option>
                @foreach($quarters as $num => $config)
                    <option value="{{ $num }}" {{ ($filters['quarter'] ?? '') == $num ? 'selected' : '' }}>
                        {{ $config['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- SBU Filter (Hanya untuk Admin) -->
        @if(auth()->user()->isAdmin())
        <div class="md:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">SBU Koordinator</label>
            <select name="sbu_id" id="sbu_select" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">Semua SBU</option>
                @foreach($sbu_list ?? [] as $sbu)
                    <option value="{{ $sbu->id }}" {{ ($filters['sbu_id'] ?? '') == $sbu->id ? 'selected' : '' }}>
                        {{ $sbu->name ?? $sbu->nama_sbu }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Partner Filter (Depend on SBU) -->
        <div class="md:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Partner</label>
            <select name="partner_id" id="partner_select" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">Semua Partner</option>
                @foreach($partner_list ?? [] as $partner)
                    <option value="{{ $partner->id }}" {{ ($filters['partner_id'] ?? '') == $partner->id ? 'selected' : '' }}>
                        {{ $partner->nama_perusahaan }}
                    </option>
                @endforeach
            </select>
        </div>
        @elseif(auth()->user()->isSbu())
        <!-- SBU: Partner Filter -->
        <div class="md:col-span-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Partner</label>
            <select name="partner_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">Semua Partner</option>
                @foreach($partner_list ?? [] as $partner)
                    <option value="{{ $partner->id }}" {{ ($filters['partner_id'] ?? '') == $partner->id ? 'selected' : '' }}>
                        {{ $partner->nama_perusahaan }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif
    </div>

    <!-- Baris 2: Button Filter & Reset (Di Bawah) -->
    <div class="flex justify-start space-x-2 pt-2">
        <button type="submit" 
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
            </svg>
            FILTER
        </button>
        <a href="{{ $route }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            RESET
        </a>
    </div>

    <!-- Info Filter Aktif -->
    @if($filters['year'] || $filters['quarter'] || ($filters['sbu_id'] ?? false) || ($filters['partner_id'] ?? false))
    <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-md">
        <div class="flex items-center text-sm text-blue-700">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-medium">Filter aktif:</span>
            <span class="ml-2">
                @if($filters['year'])
                    Tahun {{ $filters['year'] }}
                @endif
                @if($filters['quarter'])
                    @if($filters['year']) | @endif
                    {{ $quarters[$filters['quarter']]['name'] ?? 'Kuartal ' . $filters['quarter'] }}
                @endif
                @if(($filters['sbu_id'] ?? false) && auth()->user()->isAdmin())
                    @php
                        $selectedSbu = collect($sbu_list ?? [])->firstWhere('id', $filters['sbu_id']);
                    @endphp
                    @if($filters['year'] || $filters['quarter']) | @endif
                    SBU: {{ $selectedSbu->name ?? $selectedSbu->nama_sbu ?? 'Unknown' }}
                @endif
                @if(($filters['partner_id'] ?? false))
                    @php
                        $selectedPartner = collect($partner_list ?? [])->firstWhere('id', $filters['partner_id']);
                    @endphp
                    @if($filters['year'] || $filters['quarter'] || ($filters['sbu_id'] ?? false)) | @endif
                    Partner: {{ $selectedPartner->nama_perusahaan ?? 'Unknown' }}
                @endif
            </span>
        </div>
    </div>
    @endif
</form>

@push('scripts')
<script>
$(document).ready(function() {
    @if(auth()->user()->isAdmin())
    // Ketika SBU berubah, load partner list via AJAX
    $('#sbu_select').on('change', function() {
        var sbuId = $(this).val();
        var partnerSelect = $('#partner_select');
        
        if (sbuId) {
            $.ajax({
                url: '{{ route("admin.get-partners-by-sbu", "") }}/' + sbuId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    partnerSelect.empty();
                    partnerSelect.append('<option value="">Semua Partner</option>');
                    $.each(data, function(key, partner) {
                        partnerSelect.append('<option value="' + partner.id + '">' + partner.nama_perusahaan + '</option>');
                    });
                    
                    // Jika ada partner yang sudah dipilih sebelumnya, set value
                    var selectedPartner = '{{ $filters['partner_id'] ?? '' }}';
                    if (selectedPartner) {
                        partnerSelect.val(selectedPartner);
                    }
                },
                error: function() {
                    partnerSelect.empty();
                    partnerSelect.append('<option value="">Semua Partner</option>');
                }
            });
        } else {
            partnerSelect.empty();
            partnerSelect.append('<option value="">Semua Partner</option>');
        }
    });
    
    // Trigger change on page load to load partners if sbu is preselected
    @if(($filters['sbu_id'] ?? false))
    $('#sbu_select').trigger('change');
    @endif
    @endif
});

function exportRekapExcel() {
    // Ambil tahun dari filter
    const tahun = document.querySelector('select[name="year"]').value;
    
    // Ambil kuartal dari filter
    const quarterSelect = document.querySelector('select[name="quarter"]');
    const quarter = quarterSelect ? quarterSelect.value : '';
    
    // Ambil partner dari filter
    const partnerSelect = document.querySelector('select[name="partner_id"]');
    const partnerId = partnerSelect ? partnerSelect.value : '';
    
    let url = '';
    
    // Jika partner dipilih (bukan "Semua Partner")
    if (partnerId && partnerId !== '') {
        url = `{{ $routeExcel }}?tahun=${tahun}&partner_ids=${partnerId}`;
    } else {
        url = `{{ $routeExcel }}?tahun=${tahun}&all_partners=true`;
    }
    
    // Tambahkan parameter quarter jika ada
    if (quarter && quarter !== '') {
        url += `&quarter=${quarter}`;
    }
    
    console.log('Export URL:', url);
    window.location.href = url;
}
</script>

@endpush