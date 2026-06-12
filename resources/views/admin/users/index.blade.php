<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-gray-800 leading-tight">
                    Manajemen User
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">
                    Kelola user dan hak akses sistem
                </p>
            </div>
        </div>
    </div>
</x-slot>

    <div class="py-6 px-4">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <h3 class="text-white font-semibold text-base">
                        Daftar User&nbsp;&nbsp;|
                    </h3>
                    <div class="text-sm text-white">
            Total User: {{ $users->count() }}
        </div>
                </div>

                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-1 px-4 py-2 bg-white/20 hover:bg-white/30 text-white text-sm rounded transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah User
                </a>
            </div>

            {{-- SEARCH BAR --}}
            <div class="px-6 py-3 border-b border-gray-200">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" 
                           id="searchUser" 
                           placeholder="Cari nama atau email..." 
                           class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            {{-- LOADING INDICATOR --}}
            <div id="loadingTable" class="hidden text-center py-4">
                <svg class="animate-spin w-6 h-6 mx-auto text-blue-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">SBU</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">Wilayah</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">Partner</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($users as $user)
                            @php
                                $roleLabel = ucwords(str_replace('_', ' ', $user->role));
                                
                                $sbuName = '-';
                                if ($user->role == 'sbu_koordinator' && $user->sbuKoordinator) {
                                    $sbuName = ucwords(strtolower($user->sbuKoordinator->nama_sbu));
                                } elseif ($user->role == 'partner' && $user->partner && $user->partner->sbuKoordinator) {
                                    $sbuName = ucwords(strtolower($user->partner->sbuKoordinator->nama_sbu));
                                }

                                $partnerName = '-';
                                if ($user->role == 'partner' && $user->partner) {
                                    $partnerName = ucwords(strtolower($user->partner->nama_perusahaan));
                                }

                                $partnerWilayah = '-';
                                if ($user->role == 'partner' && $user->partner) {
                                    $kodeWilayah = $user->partner->kabupaten_id ?? '';
                                    $kabupaten = $user->partner->kabupaten->nama ?? '-';
                                    $provinsi = $user->partner->provinsi->nama ?? '-';
                                    
                                    if ($kodeWilayah && $kabupaten != '-') {
                                        $partnerWilayah = $kodeWilayah . ' - ' . ucwords(strtolower($kabupaten)) . ', ' . ucwords(strtolower($provinsi));
                                    } elseif ($kabupaten != '-') {
                                        $partnerWilayah = ucwords(strtolower($kabupaten)) . ', ' . ucwords(strtolower($provinsi));
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ ucwords(strtolower($user->name)) }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ strtolower($user->email) }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $roleLabel }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $sbuName }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $partnerWilayah }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $partnerName }}</td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" 
                                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-sm rounded transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-sm rounded transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500 text-sm">
                                    Belum ada data user
                                    <a href="{{ route('admin.users.create') }}" class="inline-block ml-2 text-blue-600 hover:text-blue-800">
                                        + Tambah user pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if(method_exists($users, 'links') && $users->lastPage() > 1)
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $users->links() }}
            </div>
            @endif

        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchUser');
        const tableBody = document.querySelector('tbody');
        const loadingDiv = document.getElementById('loadingTable');
        let timeoutId = null;
        
        function capitalizeWords(str) {
            if (!str) return '-';
            return str.toLowerCase().replace(/\b\w/g, function(char) {
                return char.toUpperCase();
            });
        }
        
        function searchUsers() {
            const keyword = searchInput.value;
            
            loadingDiv.classList.remove('hidden');
            tableBody.innerHTML = '';
            
            fetch(`{{ route('admin.users.search') }}?search=${encodeURIComponent(keyword)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                updateTable(data.users);
                loadingDiv.classList.add('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                loadingDiv.classList.add('hidden');
            });
        }
        
        function updateTable(users) {
            if (users.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500 text-sm">
                            Tidak ada data user
                        </td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            users.forEach(user => {
                const roleLabel = capitalizeWords(user.role.replace(/_/g, ' '));
                const sbuName = capitalizeWords(user.sbu_name) || '-';
                const partnerName = capitalizeWords(user.partner_name) || '-';
                const partnerWilayah = user.partner_wilayah || '-';
                
                html += `
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-gray-800">${capitalizeWords(user.name)}</td>
                        <td class="px-4 py-3 text-gray-600">${user.email ? user.email.toLowerCase() : '-'}</td>
                        <td class="px-4 py-3 text-gray-700">${roleLabel}</td>
                        <td class="px-4 py-3 text-gray-700">${sbuName}</td>
                        <td class="px-4 py-3 text-gray-500">${partnerWilayah}</td>
                        <td class="px-4 py-3 text-gray-700">${partnerName}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="/admin/users/${user.id}/edit" 
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-sm rounded transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                <form action="/admin/users/${user.id}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus user ${capitalizeWords(user.name)}?')">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-sm rounded transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tableBody.innerHTML = html;
        }
        
        searchInput.addEventListener('input', function() {
            if (timeoutId) clearTimeout(timeoutId);
            timeoutId = setTimeout(searchUsers, 300);
        });
    });
    </script>
</x-app-layout>