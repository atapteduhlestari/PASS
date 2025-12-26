<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Approval PO</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            <div class="bg-white shadow rounded-lg p-6">
                <p><strong>Nomor PO:</strong> PO-MTR-0002</p>
                <p><strong>Partner:</strong> PT Partner A</p>
                <p><strong>Total:</strong> Rp 3.750.000</p>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <label class="block text-sm font-medium mb-2">Catatan</label>
                <textarea rows="3"
                          class="w-full rounded border-gray-300"></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <button class="px-6 py-2 bg-red-600 text-white rounded">
                    Reject
                </button>
                <a href="{{ route('cabang.purchase-orders.shipping') }}"
                   class="px-6 py-2 bg-green-600 text-white rounded">
                    Approve
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
