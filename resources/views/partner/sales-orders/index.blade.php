<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Sales Order') }}
            </h2>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.sales-orders.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                    + Buat SO
                </a>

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

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

    {{-- CONTENT --}}
    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            {{-- ALERT --}}
            @if (session('success'))
                <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 border">No</th>
                            <th class="px-3 py-2 border">No SO</th>
                            <th class="px-3 py-2 border">Tanggal</th>
                            <th class="px-3 py-2 border">Customer</th>
                            <th class="px-3 py-2 border text-right">Total</th>
                            <th class="px-3 py-2 border text-center">Status</th>
                            <th class="px-3 py-2 border text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($salesOrders as $index => $so)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 border text-center">
                                    {{ $salesOrders->firstItem() + $index }}
                                </td>
                                <td class="px-3 py-2 border font-semibold">
                                    {{ $so->so_number }}
                                </td>
                                <td class="px-3 py-2 border">
                                    {{ \Carbon\Carbon::parse($so->so_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-3 py-2 border">
                                    {{ $so->customer->nama ?? '-' }}
                                </td>
                                <td class="px-3 py-2 border text-right">
                                    Rp {{ number_format($so->grand_total, 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-2 border text-center">
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        @if($so->status === 'draft') bg-gray-200 text-gray-700
                                        @elseif($so->status === 'submitted') bg-yellow-200 text-yellow-800
                                        @elseif($so->status === 'approved') bg-green-200 text-green-800
                                        @else bg-red-200 text-red-800 @endif">
                                        {{ strtoupper($so->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 border text-center space-x-2">
                                    <a href="{{ route('mitra.sales-orders.show', $so->id) }}"
                                       class="text-indigo-600 hover:underline">
                                        Detail
                                    </a>

                                    <a href="{{ route('mitra.sales-orders.print', $so->id) }}"
                                       target="_blank"
                                       class="text-green-600 hover:underline">
                                        Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada Sales Order
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-4">
                {{ $salesOrders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
