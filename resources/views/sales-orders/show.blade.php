<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Sales Order: ' . $salesOrder->nomor_so) }}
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

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">
            {{-- Action Buttons --}}
            <div class="flex justify-end gap-2 mb-6">
                <a href="{{ route(Auth::user()->role === 'ROLE_ADMIN' ? 'admin.sales-orders.index' : 
                    (Auth::user()->role === 'ROLE_SBU' ? 'sbu.sales-orders.index' : 'partnership.sales-orders.index')) }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </a>
                
                @can('update', $salesOrder)
                <a href="{{ route(Auth::user()->role === 'ROLE_ADMIN' ? 'admin.sales-orders.edit' : 'partnership.sales-orders.edit', $salesOrder->id) }}" 
                   class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                @endcan
                
                <a href="{{ route(Auth::user()->role === 'ROLE_ADMIN' ? 'admin.sales-orders.print' : 
                    (Auth::user()->role === 'ROLE_SBU' ? 'sbu.sales-orders.print' : 'partnership.sales-orders.print'), $salesOrder->id) }}" 
                   target="_blank" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Print
                </a>
            </div>

            {{-- Status Update Form (hanya untuk Admin & Partner) --}}
            @can('updateStatus', $salesOrder)
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <form action="{{ route(Auth::user()->role === 'ROLE_ADMIN' ? 'admin.sales-orders.update-status' : 'partnership.sales-orders.update-status', $salesOrder->id) }}" 
                      method="POST" class="flex items-center gap-4">
                    @csrf
                    @method('POST')
                    <label class="font-medium">Update Status:</label>
                    <select name="status" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="draft" {{ $salesOrder->status == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="proses" {{ $salesOrder->status == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="terkirim" {{ $salesOrder->status == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                    </select>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update
                    </button>
                </form>
            </div>
            @endcan

            {{-- Informasi Header --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <table class="w-full">
                        <tr>
                            <td class="py-2 font-medium w-40">Nomor SO</td>
                            <td class="py-2">: {{ $salesOrder->nomor_so }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">Tanggal SO</td>
                            <td class="py-2">: {{ $salesOrder->tanggal_so->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">Nomor Ref Pelanggan</td>
                            <td class="py-2">: {{ $salesOrder->nomor_ref_pelanggan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">Nomor Kontrak</td>
                            <td class="py-2">: {{ $salesOrder->nomor_kontrak ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">Tanggal Kontrak</td>
                            <td class="py-2">: {{ $salesOrder->tanggal_kontrak ? $salesOrder->tanggal_kontrak->format('d/m/Y') : '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div>
                    <table class="w-full">
                        <tr>
                            <td class="py-2 font-medium w-40">Pemesan</td>
                            <td class="py-2">: {{ $salesOrder->pemesan }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">NPWP</td>
                            <td class="py-2">: {{ $salesOrder->npwp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">Syarat Pembayaran</td>
                            <td class="py-2">: {{ $salesOrder->syarat_pembayaran ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">Nomor Proyek</td>
                            <td class="py-2">: {{ $salesOrder->nomor_proyek ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium">Nama Proyek</td>
                            <td class="py-2">: {{ $salesOrder->nama_proyek ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mb-6">
                <table class="w-full">
                    <tr>
                        <td class="py-2 font-medium w-40">Alamat Proyek</td>
                        <td class="py-2">: {{ $salesOrder->alamat_proyek ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            {{-- Items Table --}}
            <h4 class="text-lg font-medium mb-4">Detail Item</h4>
            <div class="overflow-x-auto mb-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon %</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon Rp</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Setelah Diskon</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($salesOrder->items as $index => $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->kode_produk }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->nama_produk }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->kategori }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->unit }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">{{ number_format($item->qty, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">{{ $item->diskon_persen }}%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">Rp {{ number_format($item->diskon_nominal, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">Rp {{ number_format($item->harga_setelah_diskon, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <th colspan="10" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Rp {{ number_format($salesOrder->subtotal, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="10" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Rp {{ number_format($salesOrder->diskon, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="10" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Setelah Diskon</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Rp {{ number_format($salesOrder->total_setelah_diskon, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="10" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">PPN ({{ $salesOrder->ppn_persen }}%)</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Rp {{ number_format($salesOrder->ppn, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="10" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Rp {{ number_format($salesOrder->total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Audit Info --}}
            <div class="text-sm text-gray-500">
                <p>Dibuat oleh: {{ $salesOrder->creator->name ?? 'System' }} | {{ $salesOrder->created_at ? $salesOrder->created_at->format('d/m/Y H:i') : '' }}</p>
                @if($salesOrder->updater)
                <p>Diupdate oleh: {{ $salesOrder->updater->name }} | {{ $salesOrder->updated_at->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>