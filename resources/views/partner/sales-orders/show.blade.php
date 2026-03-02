<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Sales Order
            </h2>

            <div class="flex gap-3">
                <a href="{{ route('mitra.sales-orders.index') }}"
                   class="text-sm text-gray-600 hover:underline">
                    ← Kembali
                </a>

                <a href="{{ route('mitra.sales-orders.print', $salesOrder->id) }}"
                   target="_blank"
                   class="px-4 py-2 bg-green-600 text-white rounded text-sm">
                    Print
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            {{-- ================= HEADER INFO ================= --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 text-sm">
                <div>
                    <p class="text-gray-500">No Sales Order</p>
                    <p class="font-semibold">{{ $salesOrder->so_number }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Tanggal</p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($salesOrder->so_date)->format('d/m/Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Status</p>
                    <span class="px-2 py-1 rounded text-xs font-semibold
                        @if($salesOrder->status === 'draft') bg-gray-200 text-gray-700
                        @elseif($salesOrder->status === 'submitted') bg-yellow-200 text-yellow-800
                        @elseif($salesOrder->status === 'approved') bg-green-200 text-green-800
                        @else bg-red-200 text-red-800 @endif">
                        {{ strtoupper($salesOrder->status) }}
                    </span>
                </div>
            </div>

            {{-- ================= CUSTOMER INFO ================= --}}
            <div class="border rounded-lg p-4 mb-6 text-sm">
                <h3 class="font-semibold mb-2">Customer</h3>
                <p class="font-semibold">{{ $salesOrder->customer->nama }}</p>
                <p>{{ $salesOrder->customer->alamat }}</p>
                <p>{{ $salesOrder->customer->kota }}</p>
                <p>Telp: {{ $salesOrder->customer->telepon }}</p>
                @if ($salesOrder->customer->npwp)
                    <p>NPWP: {{ $salesOrder->customer->npwp }}</p>
                @endif
            </div>

            {{-- ================= SO INFO ================= --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <p class="text-gray-500">Payment Term</p>
                    <p class="font-semibold">{{ $salesOrder->payment_term }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Alamat Pengiriman</p>
                    <p class="font-semibold">{{ $salesOrder->delivery_address }}</p>
                </div>

                @if ($salesOrder->project_name)
                    <div>
                        <p class="text-gray-500">Nama Proyek</p>
                        <p class="font-semibold">{{ $salesOrder->project_name }}</p>
                    </div>
                @endif

                @if ($salesOrder->reference_number)
                    <div>
                        <p class="text-gray-500">Referensi</p>
                        <p class="font-semibold">{{ $salesOrder->reference_number }}</p>
                    </div>
                @endif
            </div>

            {{-- ================= ITEMS ================= --}}
            <div class="overflow-x-auto mb-6">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-2 py-2 border">No</th>
                            <th class="px-2 py-2 border">Item</th>
                            <th class="px-2 py-2 border text-right">Qty</th>
                            <th class="px-2 py-2 border">Unit</th>
                            <th class="px-2 py-2 border text-right">Harga</th>
                            <th class="px-2 py-2 border text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($salesOrder->items as $item)
                            <tr>
                                <td class="px-2 py-2 border text-center">
                                    {{ $item->line_number }}
                                </td>
                                <td class="px-2 py-2 border">
                                    <p class="font-semibold">{{ $item->item_name }}</p>
                                    @if ($item->specification)
                                        <p class="text-xs text-gray-500">
                                            {{ $item->specification }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-2 py-2 border text-right">
                                    {{ number_format($item->quantity, 2) }}
                                </td>
                                <td class="px-2 py-2 border">
                                    {{ $item->unit }}
                                </td>
                                <td class="px-2 py-2 border text-right">
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="px-2 py-2 border text-right">
                                    Rp {{ number_format($item->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ================= TOTAL ================= --}}
            <div class="flex justify-end">
                <div class="w-full md:w-1/3 text-sm space-y-2">
                    <div class="flex justify-between">
                        <span>Sub Total</span>
                        <span>Rp {{ number_format($salesOrder->sub_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>PPN ({{ $salesOrder->ppn_percentage }}%)</span>
                        <span>Rp {{ number_format($salesOrder->ppn_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-semibold border-t pt-2">
                        <span>Grand Total</span>
                        <span>Rp {{ number_format($salesOrder->grand_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="italic text-xs text-gray-600 mt-2">
                        Terbilang: {{ $salesOrder->terbilang }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
