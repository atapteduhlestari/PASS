<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Buat Forcest Penjualan') }}
            </h2>

            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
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
<div class="container mx-auto px-4">
    <div class="py-1">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-4">Edit Resep</h1>

            <!-- Error and Success Messages -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('resep.update', $menu->menu_id) }}" method="POST" enctype="multipart/form-data" id="editResepForm">
                @csrf
                @method('PUT')

                <!-- Product Selection -->
                <div class="mb-4">
                    <label for="product_id" class="block font-semibold mb-1">Produk (Finish Good)</label>
                    <select id="product_id_display" class="w-full border rounded px-3 py-2 bg-gray-100" disabled>
                        @foreach($finishGoods as $product)
                            <option value="{{ $product->product_id }}" {{ $menu->product_id == $product->product_id ? 'selected' : '' }}>
                                {{ $product->product_name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="product_id" value="{{ $menu->product_id }}">
                </div>

                <!-- Current Image -->
                <div class="mb-4">
                    <label class="block font-semibold mb-1">Gambar Saat Ini</label>
                    @if($menu->gambar)
                        <img src="{{ asset('images/' . $menu->gambar) }}" alt="Gambar Resep" class="w-32 h-32 object-cover mb-2">
                    @else
                        <p class="text-gray-500 italic">Tidak ada gambar</p>
                    @endif

                    <!-- New Image Upload -->
                    <label for="gambar" class="block font-semibold mb-1 mt-2">Ganti Gambar (opsional)</label>
                    <input type="file" name="gambar" id="gambar" class="w-full border rounded px-3 py-2" accept="image/*" />
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                </div>

                <!-- Raw Materials Table -->
                <div class="mb-6">
                    <label class="block font-semibold mb-2">Bahan Baku</label>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-300" id="tblBahanBaku">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-3 py-2">Nama Bahan</th>
                                    <th class="border border-gray-300 px-3 py-2">Qty</th>
                                    <th class="border border-gray-300 px-3 py-2">Satuan</th>
                                    <th class="border border-gray-300 px-3 py-2">Konversi</th>
                                    <th class="border border-gray-300 px-3 py-2">Qty Kecil</th>
                                    <th class="border border-gray-300 px-3 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($menu->details as $detail)
                                    <tr data-product-id="{{ $detail->product_id }}">
                                        <td class="border border-gray-300 px-3 py-2">
                                            {{ $detail->product->product_name }}
                                            <input type="hidden" name="bahan_baku[{{ $detail->product_id }}][product_id]" value="{{ $detail->product_id }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="number" name="bahan_baku[{{ $detail->product_id }}][qty]" 
                                                   value="{{ old('bahan_baku.'.$detail->product_id.'.qty', $detail->qty) }}"
                                                   min="0.01" step="0.01" class="w-full qtyInput border rounded px-2 py-1" required>
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <select name="bahan_baku[{{ $detail->product_id }}][unit_id]" 
                                                    class="w-full unitSelect border rounded px-2 py-1" required>
                                                @foreach($units as $unit)
                                                    <option value="{{ $unit->unit_id }}" 
                                                        {{ old('bahan_baku.'.$detail->product_id.'.unit_id', $detail->unit_id) == $unit->unit_id ? 'selected' : '' }}>
                                                        {{ $unit->unit_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="number" name="bahan_baku[{{ $detail->product_id }}][convertion_value]"
                                                   value="{{ old('bahan_baku.'.$detail->product_id.'.convertion_value', $detail->convertion_value) }}"
                                                   min="0.01" step="0.01" class="w-full convertionInput border rounded px-2 py-1" required>
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2 qtySmallCell">
                                            {{ number_format($detail->qty * $detail->convertion_value, 3) }}
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2 text-center">
                                            <button type="button" class="btnRemove text-red-600 font-bold px-2 hover:text-red-800">×</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-between">
                    <button type="submit" class="bg-yellow-600 text-white px-5 py-2 rounded hover:bg-yellow-700 transition">
                        Update Resep
                    </button>
                    <a href="{{ route('resep.index') }}" class="text-blue-600 hover:underline ml-4">Kembali ke Daftar Resep</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tblBahanBakuBody = document.querySelector('#tblBahanBaku tbody');
    const editResepForm = document.getElementById('editResepForm');

    // Handle row removal
    tblBahanBakuBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('btnRemove')) {
            e.target.closest('tr').remove();
        }
    });

    // Recalculate qty_small when values change
    tblBahanBakuBody.addEventListener('input', function(e) {
        if (e.target.classList.contains('qtyInput') || e.target.classList.contains('convertionInput')) {
            const row = e.target.closest('tr');
            updateQtySmall(row);
        }
    });

    // Form validation before submission
    editResepForm.addEventListener('submit', function(e) {
        const rows = document.querySelectorAll('#tblBahanBaku tbody tr');
        
        // Validate at least one row exists
        if (rows.length === 0) {
            e.preventDefault();
            alert('Harap tambahkan setidaknya satu bahan baku');
            return false;
        }
        
        // Validate each row
        let isValid = true;
        rows.forEach(row => {
            const qtyInput = row.querySelector('.qtyInput');
            const convInput = row.querySelector('.convertionInput');
            const qty = parseFloat(qtyInput.value) || 0;
            const conv = parseFloat(convInput.value) || 0;
            
            if (qty <= 0 || conv <= 0) {
                isValid = false;
                row.style.backgroundColor = '#ffdddd';
                
                if (qty <= 0) {
                    qtyInput.focus();
                } else if (conv <= 0) {
                    convInput.focus();
                }
            } else {
                row.style.backgroundColor = '';
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Harap periksa kembali nilai Qty dan Konversi untuk semua bahan baku. Nilai harus lebih besar dari 0.');
            return false;
        }
        
        return true;
    });

    // Function to update qty_small display
    function updateQtySmall(row) {
        const qty = parseFloat(row.querySelector('.qtyInput').value) || 0;
        const conv = parseFloat(row.querySelector('.convertionInput').value) || 0;
        const cell = row.querySelector('.qtySmallCell');
        const result = qty * conv;
        cell.textContent = result.toFixed(3);
    }

    // Initialize calculations for all rows
    document.querySelectorAll('#tblBahanBaku tbody tr').forEach(row => {
        updateQtySmall(row);
    });
});
</script>

</x-app-layout>