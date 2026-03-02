<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen User
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            {{-- HEADER + BUTTON --}}
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-700">
                    Daftar User
                </h3>

                <a href="{{ route('admin.users.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition">
                    + Tambah User
                </a>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border">
                                Nama
                            </th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border">
                                Email
                            </th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border">
                                Role
                            </th>
                            <th class="px-4 py-2 text-center text-sm font-medium text-gray-700 border">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border">
                                    {{ $user->name }}
                                </td>
                                <td class="px-4 py-2 border">
                                    {{ $user->email }}
                                </td>
                                <td class="px-4 py-2 border">
                                    <span class="px-2 py-1 text-xs rounded bg-gray-200">
                                        {{ str_replace('_', ' ', $user->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border text-center space-x-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="text-blue-600 hover:underline text-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Hapus user ini?')"
                                                class="text-red-600 hover:underline text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data user
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
