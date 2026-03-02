<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Master Customer') }}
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
        <div class="bg-white shadow rounded-lg p-6 max-w-1xl mx-auto">

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Info Partner --}}
            {{-- <div class="mb-4 p-4 bg-gray-50 rounded-md border">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama Partner</p>
                        <p class="font-semibold">{{ $partner->nama_perusahaan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">SBU Koordinator</p>
                        <p class="font-semibold">{{ $partner->sbuKoordinator->nama_sbu }}</p>
                    </div>
                </div>
            </div> --}}

            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Daftar Customer</h3>
                <a href="{{ route('mitra.customers.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md">
                    + Tambah Customer
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Perusahaan</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nama Customer</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Kategori</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Tipe</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">No. HP</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $key => $customer)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $key + 1 }}</td>
                                <td class="px-4 py-2">{{ $customer->company_name }}</td>
                                <td class="px-4 py-2">{{ $customer->customer_name }}</td>
                                <td class="px-4 py-2">{{ $customer->customerType->category }}</td>
                                <td class="px-4 py-2">{{ $customer->customerType->name }}</td>
                                <td class="px-4 py-2">{{ $customer->email }}</td>
                                <td class="px-4 py-2">{{ $customer->phone }}</td>
                                <td class="px-4 py-2">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('mitra.customers.show', $customer->id) }}"
                                        class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm">
                                            Detail
                                        </a>
                                        <a href="{{ route('mitra.customers.edit', $customer->id) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded-md text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('mitra.customers.destroy', $customer->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white rounded-md text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-gray-500">
                                    Belum ada data customer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
