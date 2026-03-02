<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Sales Order') }}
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
            {{-- Header dengan Tombol Create --}}
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold">Manajemen Sales Order</h3>
                
                {{-- Gunakan method isAdmin() dan isPartner() dari User Model --}}
                @if(Auth::user()->isAdmin() || Auth::user()->isPartner())
                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.create') : route('partnership.sales-orders.create') }}" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Buat Sales Order Baru
                </a>
                @endif
            </div>

            {{-- Filter Form --}}
            <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <input type="text" name="search" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                           placeholder="Cari nomor SO, pemesan, proyek..." 
                           value="{{ request('search') }}">
                </div>
                <div>
                    <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="terkirim" {{ request('status') == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                    </select>
                </div>
                <div>
                    <input type="date" name="tanggal_awal" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                           placeholder="Tanggal Awal" value="{{ request('tanggal_awal') }}">
                </div>
                <div>
                    <input type="date" name="tanggal_akhir" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                           placeholder="Tanggal Akhir" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Filter
                    </button>
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.index') : 
                            (Auth::user()->isSbu() ? route('sbu.sales-orders.index') : route('partnership.sales-orders.index')) }}" 
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Reset
                        </a>
                </div>
            </form>

            {{-- Tabel Data --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. SO</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemesan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat Oleh</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($salesOrders as $so)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $so->nomor_so }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $so->tanggal_so->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $so->pemesan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $so->nama_proyek ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">Rp {{ number_format($so->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($so->status == 'draft')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                                @elseif($so->status == 'proses')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Proses</span>
                                @elseif($so->status == 'terkirim')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Terkirim</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $so->creator->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                {{-- Tombol Lihat untuk semua role --}}
                                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.show', $so->id) : 
                                    (Auth::user()->isSbu() ? route('sbu.sales-orders.show', $so->id) : route('partnership.sales-orders.show', $so->id)) }}" 
                                class="text-blue-600 hover:text-blue-900 mr-2">Lihat</a>
                                
                                {{-- Tombol Edit hanya untuk Admin dan Partner, dan status bukan terkirim --}}
                                @if((Auth::user()->isAdmin() || Auth::user()->isPartner()) && $so->status !== 'terkirim')
                                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.edit', $so->id) : route('partnership.sales-orders.edit', $so->id) }}" 
                                class="text-yellow-600 hover:text-yellow-900 mr-2">Edit</a>
                                @endif
                                
                                {{-- Tombol Print untuk semua role --}}
                                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.print', $so->id) : 
                                    (Auth::user()->isSbu() ? route('sbu.sales-orders.print', $so->id) : route('partnership.sales-orders.print', $so->id)) }}" 
                                target="_blank" class="text-green-600 hover:text-green-900 mr-2">Print</a>
                                
                                {{-- Tombol Hapus hanya untuk Admin dan Partner, dan status bukan terkirim --}}
                                @if((Auth::user()->isAdmin() || Auth::user()->isPartner()) && $so->status !== 'terkirim')
                                <form action="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.destroy', $so->id) : route('partnership.sales-orders.destroy', $so->id) }}" 
                                    method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" 
                                            onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $salesOrders->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>