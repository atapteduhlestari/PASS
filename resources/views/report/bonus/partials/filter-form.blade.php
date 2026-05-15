<form method="GET" action="{{ $route }}" class="space-y-4">
    <!-- Baris 1: Filter Bulan, Tahun, dan Pencarian -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <!-- Month -->
        <div class="md:col-span-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
            <select name="month" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">Semua Bulan</option>
                @foreach($months as $value => $label)
                    <option value="{{ $value }}" {{ ($filters['month'] ?? '') == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Year -->
        <div class="md:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
            <select name="year" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ ($filters['year'] ?? now()->year) == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Search -->
        <div class="md:col-span-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" 
                       name="search" 
                       class="pl-10 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                       placeholder="No. SO / Nama Proyek"
                       value="{{ $filters['search'] ?? '' }}">
            </div>
        </div>
    </div>

    <!-- Baris 2: Action Buttons (Filter & Reset) -->
    <div class="flex justify-start space-x-2">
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
    @if($filters['month'] || $filters['year'] || $filters['search'])
    <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-md">
        <div class="flex items-center text-sm text-blue-700">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-medium">Filter aktif:</span>
            <span class="ml-2">
                @if($filters['month'] && $filters['year'])
                    {{ $months[$filters['month']] ?? '' }} {{ $filters['year'] }}
                @elseif($filters['month'])
                    {{ $months[$filters['month']] ?? '' }} {{ now()->year }}
                @elseif($filters['year'])
                    Tahun {{ $filters['year'] }}
                @else
                    Semua data
                @endif
                @if($filters['search'])
                    (Pencarian: "{{ $filters['search'] }}")
                @endif
            </span>
        </div>
    </div>
    @endif
</form>