<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Buat Sales Order') }}
            </h2>

            <a href="{{ route('mitra.sales-orders.index') }}"
               class="text-sm text-gray-600 hover:underline">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="mb-4 p-4 text-sm text-red-700 bg-red-100 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('mitra.sales-orders.store') }}">
                @csrf

                {{-- ================= HEADER SO ================= --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Customer</label>
                        <select name="customer_id" required
                                class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">-- Pilih Customer --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal SO</label>
                        <input type="date" name="so_date" required
                               value="{{ old('so_date', date('Y-m-d')) }}"
                               class="mt-1 block w-full rounded-md border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Payment Term</label>
                        <input type="text" name="payment_term" required
                               value="{{ old('payment_term') }}"
                               placeholder="Cash Before Delivery"
                               class="mt-1 block w-full rounded-md border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alamat Pengiriman</label>
                        <textarea name="delivery_address" rows="2" required
                                  class="mt-1 block w-full rounded-md border-gray-300">{{ old('delivery_address') }}</textarea>
                    </div>
                </div>

                {{-- ================= ITEMS ================= --}}
                <div class="mb-4 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-700">Detail Item</h3>
                    <button type="button" id="addItem"
                            class="px-3 py-1 bg-indigo-600 text-white rounded text-sm">
                        + Tambah Item
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 text-sm" id="itemsTable">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-2 py-2 border">#</th>
                                <th class="px-2 py-2 border">Nama Item</th>
                                <th class="px-2 py-2 border">Qty</th>
                                <th class="px-2 py-2 border">Unit</th>
                                <th class="px-2 py-2 border">Harga</th>
                                <th class="px-2 py-2 border">Total</th>
                                <th class="px-2 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- ROW ITEM --}}
                        </tbody>
                    </table>
                </div>

                {{-- ================= TOTAL ================= --}}
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div></div>
                    <div></div>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span>Sub Total</span>
                            <span id="subTotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span>PPN (11%)</span>
                            <span id="ppnAmount">Rp 0</span>
                        </div>
                        <div class="flex justify-between font-semibold">
                            <span>Grand Total</span>
                            <span id="grandTotal">Rp 0</span>
                        </div>
                    </div>
                </div>

                {{-- ================= SUBMIT ================= --}}
                <div class="mt-6 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2 bg-green-600 text-white rounded font-semibold">
                        Simpan Sales Order
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= SCRIPT ================= --}}
    <script>
        let itemIndex = 0;

        function formatRupiah(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        }

        function recalc() {
            let subTotal = 0;

            document.querySelectorAll('.item-total').forEach(el => {
                subTotal += parseFloat(el.value || 0);
            });

            let ppn = subTotal * 0.11;
            let grandTotal = subTotal + ppn;

            document.getElementById('subTotal').innerText = formatRupiah(subTotal);
            document.getElementById('ppnAmount').innerText = formatRupiah(ppn);
            document.getElementById('grandTotal').innerText = formatRupiah(grandTotal);
        }

        document.getElementById('addItem').addEventListener('click', function () {
            const tbody = document.querySelector('#itemsTable tbody');

            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="border px-2 py-1 text-center">${itemIndex + 1}</td>
                <td class="border px-2 py-1">
                    <input type="text" name="items[${itemIndex}][item_name]" required
                           class="w-full border-gray-300 rounded">
                </td>
                <td class="border px-2 py-1">
                    <input type="number" step="0.01" name="items[${itemIndex}][quantity]"
                           class="qty w-full border-gray-300 rounded" required>
                </td>
                <td class="border px-2 py-1">
                    <input type="text" name="items[${itemIndex}][unit]"
                           class="w-full border-gray-300 rounded" required>
                </td>
                <td class="border px-2 py-1">
                    <input type="number" step="0.01" name="items[${itemIndex}][unit_price]"
                           class="price w-full border-gray-300 rounded" required>
                </td>
                <td class="border px-2 py-1">
                    <input type="text" class="item-total w-full border-gray-300 rounded bg-gray-100"
                           readonly value="0">
                </td>
                <td class="border px-2 py-1 text-center">
                    <button type="button" class="remove-item text-red-600">✕</button>
                </td>
            `;

            tbody.appendChild(row);
            itemIndex++;
        });

        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {
                const row = e.target.closest('tr');
                const qty = row.querySelector('.qty').value;
                const price = row.querySelector('.price').value;
                const total = qty * price;

                row.querySelector('.item-total').value = total;
                recalc();
            }
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('tr').remove();
                recalc();
            }
        });
    </script>
</x-app-layout>
