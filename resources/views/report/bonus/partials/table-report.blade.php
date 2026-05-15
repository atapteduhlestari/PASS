<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal SO</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. SO</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Price List</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sub Total</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total After Disc</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">PPN</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Grand Total</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">HPP</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">GP</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Bonus</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($reportData['data'] as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['tanggal_so'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-indigo-600 hover:text-indigo-900">
                        <a href="{{ route('partnership.sales-orders.show', $item['nomor_so']) }}" target="_blank">
                            {{ $item['nomor_so'] }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['nama_proyek'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item['total_price_list'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item['diskon_header'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item['total_setelah_diskon'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item['ppn'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold text-gray-900">Rp {{ number_format($item['grand_total'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item['total_hpp'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold {{ $item['gp'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        Rp {{ number_format($item['gp'], 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold text-purple-600">
                        Rp {{ number_format($item['bonus'], 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @php
                            $statusColors = [
                                'completed' => 'bg-green-100 text-green-800',
                                'invoice' => 'bg-yellow-100 text-yellow-800',
                                'down_payment' => 'bg-blue-100 text-blue-800',
                                'full_payment' => 'bg-indigo-100 text-indigo-800',
                                'packing' => 'bg-gray-100 text-gray-800',
                                'on_shipment' => 'bg-purple-100 text-purple-800',
                                'canceled' => 'bg-red-100 text-red-800'
                            ];
                            $color = $statusColors[$item['status']] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                            {{ ucfirst(str_replace('_', ' ', $item['status'])) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('partnership.sales-orders.show', $item['nomor_so']) }}" 
                               target="_blank"
                               class="text-indigo-600 hover:text-indigo-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            <button onclick="showDetail('{{ $item['nomor_so'] }}')"
                                    class="text-green-600 hover:text-green-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="15" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center text-gray-400">
                            <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <span class="text-lg">Tidak ada data untuk ditampilkan</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="4" class="px-6 py-4 text-right text-sm font-semibold text-gray-900">TOTAL:</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($reportData['summary']['total_price_list'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($reportData['summary']['total_subtotal'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($reportData['summary']['total_setelah_diskon'] - $reportData['summary']['total_subtotal'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($reportData['summary']['total_setelah_diskon'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($reportData['summary']['total_ppn'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($reportData['summary']['total_grand_total'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($reportData['summary']['total_hpp'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-green-600">Rp {{ number_format($reportData['summary']['total_gp'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-purple-600">Rp {{ number_format($reportData['summary']['total_bonus'], 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#bonusReportTable').DataTable({
        pageLength: 25,
        order: [[0, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        dom: '<"top"f>rt<"bottom"lip><"clear">',
        pagingType: 'full_numbers'
    });
});

function showDetail(nomorSO) {
    window.open('{{ url("sales-orders") }}/' + nomorSO + '?tab=profit', '_blank');
}
</script>
@endpush