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
        <div class="bg-white shadow rounded-lg p-6 w-full mx-auto overflow-x-auto">
    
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
    
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Forecast Pembelian - {{ $forecastPurchase->forecast_no }}</h1>
    
            <form method="POST" action="{{ route('forecast_purchase.update', $forecastPurchase->forecast_purchase_id) }}">
                @csrf
                @method('PUT')
            
                <div class="mb-6 w-full md:w-1/3">
                    <label for="forecast_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Forecast Pembelian</label>
                    <input type="date" id="forecast_date" name="forecast_date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border" value="{{ old('forecast_date', $forecastPurchase->forecast_date->format('Y-m-d')) }}" required>
                </div>
            
                <div class="w-full overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Bahan Baku</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Satuan</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Qty Kebutuhan</th>
                                {{-- <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Konversi</th> --}}
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Supplier</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Harga Satuan</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Qty Beli</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Satuan Supplier</th>
                                <th scope="col" style="display: none;" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Qty Small</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Total Harga</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">HPP</th>
                            </tr>
                        </thead>
                        
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($forecastPurchase->details as $detail)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-900 min-w-[120px]">{{ $detail->product->product_name }}</td>
                                <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-500 min-w-[80px]">
                                    {{ $detail->unit_need->unit_name ?? 'Gram' }}
                                    <input type="hidden" name="details[{{ $detail->id }}][unit_need_id]" value="{{ $detail->unit_need_id }}">
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap min-w-[100px]">
                                    <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][qty_need]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 border qty-need-input" value="{{ old('details.' . $detail->id . '.qty_need', $detail->qty_need) }}" required>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap min-w-[80px]"  style="display: none;">
                                    <input type="number" step="0.0001" min="0" name="details[{{ $detail->id }}][convertion]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 bg-gray-100 border convertion-input" value="{{ old('details.' . $detail->id . '.convertion', $detail->convertion ?? 1) }}" readonly>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap min-w-[150px]">
                                    <select name="details[{{ $detail->id }}][supplier_det_id]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 border supplier-select" data-detail-id="{{ $detail->id }}" required>
                                        <option value="">-- Pilih Supplier --</option>
                                        @foreach($suppliersByProduct[$detail->product_id] ?? [] as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                data-unit-id="{{ $supplier->unit_id }}"
                                                data-unit-price="{{ $supplier->unit_price }}"
                                                data-convertion="{{ $supplier->convertion_value }}"
                                                data-unit-name="{{ $supplier->unit_name }}"
                                                {{ $supplier->id == old('details.' . $detail->id . '.supplier_det_id', $detail->supplier_det_id) ? 'selected' : '' }}>
                                                {{ $supplier->supplier_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap min-w-[120px] text-right">
                                    <input type="number" step="0.01" min="0"
                                        name="details[{{ $detail->id }}][unit_price]"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 bg-gray-100 border unit-price text-right"
                                        data-detail-id="{{ $detail->id }}"
                                        value="{{ old('details.' . $detail->id . '.unit_price', $detail->unit_price) }}"
                                        readonly>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap min-w-[80px]">
                                    <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][qty]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 border qty-beli-input" value="{{ old('details.' . $detail->id . '.qty', $detail->qty) }}" required>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap min-w-[120px]">
                                    <input type="text" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 bg-gray-100 border unit-name-supplier-display" 
                                        value="{{ old('details.' . $detail->id . '.unit_name_supplier', $detail->unit_name_supplier) }}" 
                                        readonly>
                                
                                    <input type="hidden" 
                                        name="details[{{ $detail->id }}][unit_name_supplier]" 
                                        class="unit-name-supplier-hidden"
                                        value="{{ old('details.' . $detail->id . '.unit_name_supplier', $detail->unit_name_supplier) }}">
                                
                                    <input type="hidden" 
                                        name="details[{{ $detail->id }}][unit_id]" 
                                        value="{{ old('details.' . $detail->id . '.unit_id', $detail->unit_id) }}">
                                </td>                            
                                <td class="px-3 py-3 whitespace-nowrap min-w-[80px]" style="display: none;">
                                    <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][qty_small]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 bg-gray-100 border qty-small" readonly value="{{ old('details.' . $detail->id . '.qty_small', $detail->qty_small) }}">
                                </td>                                
                                <td class="px-3 py-3 whitespace-nowrap min-w-[120px] text-right">
                                    <input type="number" step="0.01" min="0"
                                        name="details[{{ $detail->id }}][total_price]"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 bg-gray-100 border total-price text-right"
                                        readonly value="{{ old('details.' . $detail->id . '.total_price', $detail->total_price) }}">
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap min-w-[80px]">
                                    <input type="number" step="0.01" min="0" name="details[{{ $detail->id }}][hpp]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-1 bg-gray-100 border hpp" readonly value="{{ old('details.' . $detail->id . '.hpp', $detail->hpp) }}">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <tfoot class="bg-gray-100 font-semibold text-sm text-gray-700">
                        <tr>
                            <td colspan="2" class="px-3 py-3 text-right">
                                <div class="flex flex-col items-end space-y-2">
                                    <!-- Total Harga -->
                                    <div class="flex items-center space-x-2">
                                        <label for="grand-total-price" class="text-red-600 font-semibold">Total Harga:</label>
                                        <div class="flex items-center">
                                            <span class="mr-1">Rp</span>
                                            <input type="text" id="grand-total-price"
                                                class="w-48 text-right bg-transparent text-red-600 font-bold focus:outline-none border-none"
                                                readonly>
                                        </div>
                                    </div>
                                    <!-- Total HPP -->
                                    <div class="flex items-center space-x-2">
                                        <label for="grand-hpp" class="text-green-600 font-semibold">Total HPP:</label>
                                        <div class="flex items-center">
                                            <span class="mr-1">Rp</span>
                                            <input type="text" id="grand-hpp"
                                                class="w-48 text-right bg-transparent text-green-600 font-bold focus:outline-none border-none"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tfoot>  
                </div>
            
                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('forecast_purchase.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            function recalc(detailId) {
                const qtyNeedInput = document.querySelector(`input[name="details[${detailId}][qty_need]"]`);
                const qtyBeliInput = document.querySelector(`input[name="details[${detailId}][qty]"]`);
                const convertionInput = document.querySelector(`input[name="details[${detailId}][convertion]"]`);
                const unitPriceInput = document.querySelector(`input[name="details[${detailId}][unit_price]"]`);
                const qtySmallInput = document.querySelector(`input[name="details[${detailId}][qty_small]"]`);
                const totalPriceInput = document.querySelector(`input[name="details[${detailId}][total_price]"]`);
                const hppInput = document.querySelector(`input[name="details[${detailId}][hpp]"]`);
        
                const qtyNeed = parseFloat(qtyNeedInput?.value) || 0;
                const convertion = parseFloat(convertionInput?.value) || 1;
                const unitPrice = parseFloat(unitPriceInput?.value) || 0;
        
                const qtyBeliAuto = Math.ceil(qtyNeed / convertion);
                if (qtyBeliInput && !qtyBeliInput.dataset.manual) {
                    qtyBeliInput.value = qtyBeliAuto;
                }
        
                const qtyBeli = parseFloat(qtyBeliInput?.value) || 0;
                const qtySmall = qtyBeli * convertion;
                const totalPrice = qtyBeli * unitPrice;
                const totalForecastQty = {{ $totalForecastQty ?? 1 }};
                const hpp = totalForecastQty > 0 ? totalPrice / totalForecastQty : 0;

        
                if (qtySmallInput) qtySmallInput.value = qtySmall.toFixed(0);
                if (totalPriceInput) totalPriceInput.value = totalPrice.toFixed(0);
                if (hppInput) hppInput.value = hpp.toFixed(0);
            }
            function formatRupiah(angka) {
                if (!angka) return '0';
                return parseFloat(angka).toLocaleString('id-ID');
            }
            function updateGrandTotal() {
                let totalHarga = 0;
                let totalHpp = 0;

                document.querySelectorAll('.total-price').forEach(input => {
                    totalHarga += parseFloat(input.value) || 0;
                });

                document.querySelectorAll('.hpp').forEach(input => {
                    totalHpp += parseFloat(input.value) || 0;
                });

                document.getElementById('grand-total-price').value = formatRupiah(totalHarga.toFixed(0));
                document.getElementById('grand-hpp').value = formatRupiah(totalHpp.toFixed(0));
            }

        
            document.querySelectorAll('.qty-beli-input').forEach(input => {
                input.addEventListener('input', e => {
                    e.target.dataset.manual = true;
                    const detailId = e.target.name.match(/\d+/)[0];
                    recalc(detailId);
                });
            });
        
            document.querySelectorAll('.qty-need-input, .supplier-select').forEach(el => {
                el.addEventListener('change', e => {
                    const detailId = e.target.name ? e.target.name.match(/\d+/)[0] : e.target.dataset.detailId;
        
                    if (e.target.classList.contains('supplier-select')) {
                    const selected = e.target.selectedOptions[0];

                    document.querySelector(`input[name="details[${detailId}][unit_price]"]`).value = parseFloat(selected.dataset.unitPrice || 0).toFixed(0);
                    document.querySelector(`input[name="details[${detailId}][convertion]"]`).value = parseFloat(selected.dataset.convertion || 1);
                    document.querySelector(`input[name="details[${detailId}][unit_name_supplier]"]`).value = selected.dataset.unitName || '';
                    document.querySelector(`input[name="details[${detailId}][unit_id]"]`).value = selected.dataset.unitId || '';

                    // Update input readonly yang tampil di browser
                    const displayInput = document.querySelector(`input[name="details[${detailId}][unit_name_supplier]"]`)
                        .closest('td')
                        .querySelector('.unit-name-supplier-display');

                    if (displayInput) {
                        displayInput.value = selected.dataset.unitName || '';
                    }

                    // Reset qty manual
                    const qtyBeliInput = document.querySelector(`input[name="details[${detailId}][qty]"]`);
                    if (qtyBeliInput) delete qtyBeliInput.dataset.manual;
                }

        
                    recalc(detailId);
                    updateGrandTotal();
                });
            });
        
            document.querySelectorAll('tbody tr').forEach(row => {
                const select = row.querySelector('select.supplier-select');
                if (select) {
                    const detailId = select.dataset.detailId;
                    const selected = select.selectedOptions[0];

                    // Isi ulang input yang diperlukan berdasarkan atribut data
                    document.querySelector(`input[name="details[${detailId}][unit_price]"]`).value = parseFloat(selected.dataset.unitPrice || 0).toFixed(0);
                    document.querySelector(`input[name="details[${detailId}][convertion]"]`).value = parseFloat(selected.dataset.convertion || 1);
                    document.querySelector(`input[name="details[${detailId}][unit_name_supplier]"]`).value = selected.dataset.unitName || '';
                    document.querySelector(`input[name="details[${detailId}][unit_id]"]`).value = selected.dataset.unitId || '';

                    // Update readonly tampilan nama satuan supplier
                    const displayInput = document.querySelector(`input[name="details[${detailId}][unit_name_supplier]"]`)
                        .closest('td')
                        .querySelector('.unit-name-supplier-display');

                    if (displayInput) {
                        displayInput.value = selected.dataset.unitName || '';
                    }

                    // Reset qty manual jika perlu
                    const qtyBeliInput = document.querySelector(`input[name="details[${detailId}][qty]"]`);
                    if (qtyBeliInput) delete qtyBeliInput.dataset.manual;

                    // Hitung ulang
                    recalc(detailId);
                }
            });

            // Setelah semua di-recalc, update total keseluruhan
            updateGrandTotal();

                        });
        </script>


</x-app-layout>