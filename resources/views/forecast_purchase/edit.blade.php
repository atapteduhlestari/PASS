<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Forecast Pembelian') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

<div class="py-3 px-2">
    <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">

        @if(session('warnings'))
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                <strong class="font-bold">Catatan:</strong>
                <ul class="list-disc list-inside">
                    @foreach (session('warnings') as $warning)
                        <li>{!! $warning !!}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h1 class="text-2xl font-bold mb-6">Edit Forecast Pembelian - {{ $forecastPurchase->forecast_no }}</h1>

        <form method="POST" action="{{ route('forecast_purchase.update', $forecastPurchase->forecast_purchase_id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="forecast_date" class="block text-sm font-medium text-gray-700">Tanggal Forecast Pembelian</label>
                <input type="date" id="forecast_date" name="forecast_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('forecast_date', $forecastPurchase->forecast_date->format('Y-m-d')) }}" required>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 border rounded-lg">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Bahan Baku</th>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Satuan</th>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Qty</th>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Konversi</th>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Supplier</th>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Harga Satuan</th>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Qty Small</th>
                            <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($forecastPurchase->details as $detail)
                        <tr>
                            <td class="px-3 py-2 text-sm text-gray-800">{{ $detail->product->product_name }}</td>
                            <td class="px-3 py-2 text-sm text-gray-800">{{ $detail->unit->unit_name }}</td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][qty]" class="form-input w-full qty-input" value="{{ old('details.' . $detail->id . '.qty', $detail->qty_need) }}" required>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.0001" min="0" name="details[{{ $detail->id }}][convertion]" class="form-input w-full convertion-input" value="{{ old('details.' . $detail->id . '.convertion', $detail->convertion ?? 1) }}" required>
                            </td>
                            <td class="px-3 py-2">
                                <select name="details[{{ $detail->id }}][supplier_det_id]" class="form-select w-full supplier-select" data-detail-id="{{ $detail->id }}" required>
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($suppliersByProduct[$detail->product_id] ?? [] as $supplier)
                                        <option value="{{ $supplier->id }}"
                                            data-unit-price="{{ $supplier->unit_price }}"
                                            {{ $supplier->id == old('details.' . $detail->id . '.supplier_det_id', $detail->supplier_det_id) ? 'selected' : '' }}
                                            title="Menjual: {{ implode(', ', $supplier->products) }}">
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][unit_price]" class="form-input w-full unit-price" data-detail-id="{{ $detail->id }}" value="{{ old('details.' . $detail->id . '.unit_price', $detail->unit_price) }}" readonly>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][qty_small]" class="form-input w-full qty-small" readonly value="{{ old('details.' . $detail->id . '.qty_small', $detail->qty_small) }}">
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][total_price]" class="form-input w-full total-price" readonly value="{{ old('details.' . $detail->id . '.total_price', $detail->total_price) }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Simpan Perubahan</button>
                <a href="{{ route('forecast_purchase.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400">Batal</a>
            </div>
        </form>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    function recalc(detailId) {
        const qtyInput = document.querySelector(`input[name="details[${detailId}][qty]"]`);
        const convertionInput = document.querySelector(`input[name="details[${detailId}][convertion]"]`);
        const unitPriceInput = document.querySelector(`input[name="details[${detailId}][unit_price]"]`);
        const qtySmallInput = document.querySelector(`input[name="details[${detailId}][qty_small]"]`);
        const totalPriceInput = document.querySelector(`input[name="details[${detailId}][total_price]"]`);

        const qty = parseFloat(qtyInput?.value) || 0;
        const convertion = parseFloat(convertionInput?.value) || 1;
        const unitPrice = parseFloat(unitPriceInput?.value) || 0;

        const qtySmall = qty * convertion;
        const totalPrice = qty * unitPrice;

        if (qtySmallInput) qtySmallInput.value = qtySmall.toFixed(2);
        if (totalPriceInput) totalPriceInput.value = totalPrice.toFixed(2);
    }

    document.querySelectorAll('.supplier-select').forEach(select => {
        select.addEventListener('change', e => {
            const detailId = e.target.dataset.detailId;
            const selectedOption = e.target.selectedOptions[0];
            const unitPrice = selectedOption ? parseFloat(selectedOption.getAttribute('data-unit-price')) : 0;

            const unitPriceInput = document.querySelector(`input[name="details[${detailId}][unit_price]"]`);
            if (unitPriceInput) {
                unitPriceInput.value = isNaN(unitPrice) ? '' : unitPrice.toFixed(2);
            }
            recalc(detailId);
        });
    });

    document.querySelectorAll('.qty-input, .convertion-input').forEach(input => {
        input.addEventListener('input', e => {
            const detailId = e.target.name.match(/\d+/)[0];
            recalc(detailId);
        });
    });

    // Hitung ulang semua saat load
    document.querySelectorAll('tbody tr').forEach(row => {
        const detailId = row.querySelector('select.supplier-select').dataset.detailId;
        recalc(detailId);
    });
});
</script>



</x-app-layout>