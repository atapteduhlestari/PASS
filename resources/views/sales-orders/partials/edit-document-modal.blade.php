{{-- resources/views/sales-orders/partials/edit-document-modal.blade.php --}}
<div id="editDocumentModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-6 mx-4 max-w-md w-full">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800">Edit Dokumen Pembayaran</h3>
            <button type="button" onclick="closeEditDocumentModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
      <form id="editDocumentForm" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="mb-4">
        <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Dokumen</label>
        <select name="type_doc_id" id="edit_type_doc_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" required>
            <option value="">Pilih Jenis Dokumen</option>
            @foreach($typeDocs as $typeDoc)
                <option value="{{ $typeDoc->id }}">
                    {{ $typeDoc->nama }}
                </option>
            @endforeach
        </select>
    </div>
    
    {{-- 🔥 FIELD CATATAN (TAMBAHKAN INI) 🔥 --}}
    <div class="mb-4">
        <label class="block text-xs font-medium text-gray-700 mb-1">Catatan</label>
        <textarea name="catatan" id="edit_catatan" rows="3" 
                  class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm"
        ></textarea>
        <p class="text-xs text-gray-500 mt-1">
            Opsional, maksimal 500 karakter. Catatan untuk keterangan dokumen ini.
        </p>
    </div>
    
    <div class="mb-4">
        <label class="block text-xs font-medium text-gray-700 mb-1">Upload File Baru (Opsional)</label>
        <input type="file" name="upload_document" id="edit_upload_document" 
               class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" 
               accept="image/jpeg,image/png,image/jpg,application/pdf">
        <p class="text-xs text-gray-500 mt-1">
            <span class="text-yellow-600">⚠️ Kosongkan jika tidak ingin mengganti file</span><br>
            Format: JPG, JPEG, PNG, PDF. Maksimal 5MB.
        </p>
    </div>
    
    <div class="mb-4 p-3 bg-blue-50 rounded-lg">
        <p class="text-xs text-blue-700">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Setelah edit, kolom "Diupdate Oleh" akan terisi dengan nama Anda.
        </p>
    </div>
    
    <div class="flex gap-2 justify-end">
        <button type="button" onclick="closeEditDocumentModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg transition-colors">
            Batal
        </button>
        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
            Simpan Perubahan
        </button>
    </div>
</form>
    </div>
</div>

<script>
    // Fungsi global untuk membuka modal
  window.openEditDocumentModal = function(docId, salesOrderId, typeDocId, catatan = '') {
    console.log('openEditDocumentModal called', docId, salesOrderId, typeDocId, catatan);
    
    // Set selected value di dropdown
    const typeDocSelect = document.getElementById('edit_type_doc_id');
    if (typeDocSelect) {
        typeDocSelect.value = typeDocId;
    }
    
    // 🔥 ISI TEXTAREA DENGAN CATATAN YANG ADA 🔥
    const catatanTextarea = document.getElementById('edit_catatan');
    if (catatanTextarea) {
        catatanTextarea.value = catatan || '';  // Catatan lama akan muncul di sini
        console.log('Catatan diisi:', catatan);
    }
    
    // Reset file input
    const fileInput = document.getElementById('edit_upload_document');
    if (fileInput) {
        fileInput.value = '';
    }
    
    // Set form action berdasarkan role user
    const form = document.getElementById('editDocumentForm');
    if (form) {
        @if(Auth::user()->isAdmin())
            form.action = '/admin/sales-orders/' + salesOrderId + '/update-document/' + docId;
        @elseif(Auth::user()->isSbu())
            form.action = '/sbu/sales-orders/' + salesOrderId + '/update-document/' + docId;
        @elseif(Auth::user()->isPartner())
            form.action = '/partnership/sales-orders/' + salesOrderId + '/update-document/' + docId;
        @else
            form.action = '#';
        @endif
    }
    
    // Tampilkan modal
    const modal = document.getElementById('editDocumentModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
};

    window.closeEditDocumentModal = function() {
        const modal = document.getElementById('editDocumentModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    };

    // Cek apakah ada session untuk membuka modal edit
    @if(session('open_edit_modal') && session('edit_document_id'))
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                openEditDocumentModal(
                    {{ session('edit_document_id') }}, 
                    {{ $salesOrder->id }}, 
                    {{ session('edit_type_doc_id', 0) }}
                );
            }, 100);
        });
    @endif

    // Close modal on backdrop click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('editDocumentModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeEditDocumentModal();
                }
            });
        }
    });
</script>