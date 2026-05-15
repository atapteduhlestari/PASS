<div id="modal-{{ $row->slug }}"
     class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center">

    <div class="bg-white rounded-lg p-6 w-96">

        <h2 class="text-lg font-bold mb-4">
            Detail Master Type Doc
        </h2>

        <div class="space-y-2">
            <p><b>Type Doc :</b> {{ $row->type_doc }}</p>
            <p><b>Type Transaksi :</b> {{ $row->type_transaksi }}</p>
            <p><b>Nama :</b> {{ $row->nama }}</p>
        </div>

        <div class="mt-4 flex justify-end">
            <button onclick="closeModal('{{ $row->slug }}')"
                    class="bg-gray-500 text-white px-4 py-2 rounded">
                Close
            </button>
        </div>

    </div>

</div>