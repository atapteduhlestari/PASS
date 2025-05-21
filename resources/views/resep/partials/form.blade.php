    <div class="container mx-auto py-12">
        <h1 class="text-2xl font-bold">Tambah Resep Menu Baru</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="mb-4">
                    <label for="menu_name" class="block text-sm font-semibold">Nama Menu</label>
                    <input type="text" name="menu_name" id="menu_name" class="form-input w-full" value="{{ old('menu_name') }}" required>
                </div>

                <div class="mb-4">
                    <label for="gambar" class="block text-sm font-semibold">Gambar Menu</label>
                    <input type="file" name="gambar" id="gambar" class="form-input w-full" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="product_id" class="block text-sm font-semibold">Produk Utama</label>
                <select name="product_id" id="product_id" class="form-select w-full">
                    <option value="">Pilih Produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->product_id }}" {{ old('product_id') == $product->product_id ? 'selected' : '' }}>
                            {{ $product->product_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold">Bahan-Bahan</label>
                <div id="bahan-fields">
                    <div class="flex items-center mb-4">
                        <select name="bahan[0][product_id]" class="form-select w-1/3">
                            <option value="">Pilih Bahan</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->product_id }}">
                                    {{ $product->product_name }}
                                </option>
                            @endforeach
                        </select>
                        <input type="number" name="bahan[0][qty]" class="form-input w-1/3 ml-2" placeholder="Jumlah" required>
                        <input type="text" name="bahan[0][unit_kecil]" class="form-input w-1/3 ml-2" placeholder="Satuan" required>
                    </div>
                </div>
                <button type="button" class="mt-2 bg-blue-600 text-white px-4 py-2 rounded-lg" id="add-bahan">Tambah Bahan</button>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg mt-4">Simpan Resep</button>
        </form>
    </div>

    <script>
        let bahanIndex = 1;

        document.getElementById('add-bahan').addEventListener('click', function() {
            const bahanField = document.createElement('div');
            bahanField.classList.add('flex', 'items-center', 'mb-4');
            bahanField.innerHTML = `
                <select name="bahan[${bahanIndex}][product_id]" class="form-select w-1/3">
                    <option value="">Pilih Bahan</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->product_id }}">
                            {{ $product->product_name }}
                        </option>
                    @endforeach
                </select>
                <input type="number" name="bahan[${bahanIndex}][qty]" class="form-input w-1/3 ml-2" placeholder="Jumlah" required>
                <input type="text" name="bahan[${bahanIndex}][unit_kecil]" class="form-input w-1/3 ml-2" placeholder="Satuan" required>
            `;
            document.getElementById('bahan-fields').appendChild(bahanField);
            bahanIndex++;
        });
    </script>

