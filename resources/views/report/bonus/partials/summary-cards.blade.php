<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <!-- Total SO -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Total Sales Order</p>
                <p class="text-2xl font-bold">{{ number_format($reportData['summary']['total_so'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white bg-opacity-30 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-2 text-xs opacity-75">
            Total transaksi completed
        </div>
    </div>

    <!-- Total Grand Total -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Grand Total</p>
                <p class="text-2xl font-bold">Rp {{ number_format($reportData['summary']['total_grand_total'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white bg-opacity-30 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-2 text-xs opacity-75">
            Total nilai setelah PPN
        </div>
    </div>

    <!-- Total GP -->
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Total Bonus / Gross Profit</p>
                <p class="text-2xl font-bold">Rp {{ number_format($reportData['summary']['total_gp'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white bg-opacity-30 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>
        <div class="mt-2 text-xs opacity-75">
            Total setelah diskon - Total HPP
        </div>
    </div>
</div>

<!-- Detail Summary -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <div class="bg-gray-50 rounded-lg p-3">
        <div class="flex justify-between items-center text-sm">
            <span class="text-gray-600">Total Price List:</span>
            <span class="font-semibold">Rp {{ number_format($reportData['summary']['total_price_list'], 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between items-center text-sm mt-2">
            <span class="text-gray-600">Total Setelah Diskon:</span>
            <span class="font-semibold">Rp {{ number_format($reportData['summary']['total_setelah_diskon'], 0, ',', '.') }}</span>
        </div>
    </div>
    <div class="bg-gray-50 rounded-lg p-3">
        <div class="flex justify-between items-center text-sm">
            <span class="text-gray-600">Total HPP:</span>
            <span class="font-semibold">Rp {{ number_format($reportData['summary']['total_hpp'], 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between items-center text-sm mt-2">
            <span class="text-gray-600">Total PPN:</span>
            <span class="font-semibold">Rp {{ number_format($reportData['summary']['total_ppn'], 0, ',', '.') }}</span>
        </div>
    </div>
    <div class="bg-gray-50 rounded-lg p-3">
        <div class="flex justify-between items-center text-sm">
            <span class="text-gray-600">Rata-rata GP / Bonus:</span>
            <span class="font-semibold">Rp {{ number_format($reportData['summary']['avg_gp'], 0, ',', '.') }}</span>
        </div>
    </div>
</div>