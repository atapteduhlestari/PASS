<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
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

    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <strong>Terjadi kesalahan:</strong>
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="py-12 px-4">
    <div class="bg-white shadow rounded-lg p-6">
      
      <div class="py-6 px-4">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Hitung Harga Jual</h1>
  
        <form action="{{ route('selling-price.store') }}" method="POST" id="formSellingPrice">
          @csrf
          <input type="hidden" name="products" id="products_json">
  
          <!-- Pilih Forecast -->
          <div class="mb-6">
            <label for="forecast_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Forecast</label>
            <select name="forecast_id" id="forecast_id" class="border border-gray-300 px-4 py-2 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
              <option value="">-- Pilih --</option>
              @foreach($forecasts as $forecast)
                <option value="{{ $forecast->forecast_id }}">
                  {{ $forecast->forecast_no }} – {{ \Carbon\Carbon::parse($forecast->forecast_date)->format('d M Y') }}
                </option>
              @endforeach
            </select>
          </div>
  
          <!-- Tabel Produk -->
          <div id="produkTableWrapper" class="hidden">
            <h2 class="text-lg font-semibold mb-4 text-gray-800">Daftar Produk</h2>
            <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
              <table class="min-w-full divide-y divide-gray-200" id="produkTable">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nama Menu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Total HPP</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Harga Jual</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Aksi</th>
                  </tr>
                </thead>
                <tbody id="produkBody" class="bg-white divide-y divide-gray-100">
                  <!-- Baris produk akan diisi secara dinamis -->
                </tbody>
              </table>
            </div>
          </div>
  
          <!-- Tombol -->
          <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('selling-price.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition duration-150">
              Kembali
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-150">
              Simpan
            </button>
          </div>
        </form>
      </div>
  
    </div>
  </div>
  
      
      @include('selling-price._modal') <!-- masukkan modal kalkulasi -->
      
      <script>
      document.getElementById('forecast_id').addEventListener('change', function(){
        const fid = this.value;
        if(!fid) return hideTable();
      
        fetch(`{{ url('selling-price/forecast') }}/${fid}/menus`)
          .then(res => res.json()).then(data => loadProducts(data))
          .catch(err => console.error(err));
      });
      
      let products = [];
      
      function hideTable(){
        products = [];
        document.querySelector('#produkTableWrapper').classList.add('hidden');
        document.querySelector('#produkBody').innerHTML = '';
      }
      
      function loadProducts(data){
        products = data.map(item => ({
            menu_id: item.menu_id,
            menu_name: item.menu_name,
            hpp_final: parseFloat(item.hpp_final || 0),
            margin_percent: 0,
            margin_value: 0,
            harga_setelah_margin: 0,
            diskon_percent: 0,
            nilai_diskon: 0,
            pajak_percent: 0,
            nilai_pajak: 0,
            harga_jual_final: 0,
        }));
        renderTable();
        }

      
      function renderTable(){
        const body = document.getElementById('produkBody');
        body.innerHTML = '';
        products.forEach((p, i) => {
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td class="px-4 py-2">${p.menu_name}</td>
            <td class="px-4 py-2">Rp ${Math.round(p.hpp_final).toLocaleString('id-ID')}</td>
            <td class="px-4 py-2" id="col_hp_${i}">${p.harga_jual_final ? 'Rp '+p.harga_jual_final.toLocaleString('id') : '-'}</td>
            <td class="px-4 py-2">
              <button type="button" class="bg-green-500 text-white px-2 py-1 rounded" onclick="openModal(${i})">Hitung Harga Jual</button>
            </td>`;
          body.appendChild(tr);
        });
        document.querySelector('#produkTableWrapper').classList.remove('hidden');
      }
      
      function openModal(idx){
        const p = products[idx];
        document.getElementById('modal_menu_name').value = p.menu_name;
        document.getElementById('modal_hpp').value = 'Rp ' + Math.round(p.hpp_final).toLocaleString('id-ID');
        document.getElementById('modal_hpp').setAttribute('data-hpp', p.hpp_final);
        document.getElementById('modal_margin').value = '';
        document.getElementById('modal_target').value = '';
        document.getElementById('modal_diskon').value = '';
        document.getElementById('modal_pajak').value = '';
        document.getElementById('modal_idx').value = idx;
      
        document.getElementById('hasil_margin').textContent = 'Rp 0';
        document.getElementById('harga_setelah_margin').textContent = 'Rp 0';
        document.getElementById('harga_diskon').textContent = 'Rp 0';
        document.getElementById('nilai_pajak').textContent = 'Rp 0';
        document.getElementById('harga_jual').textContent = 'Rp 0';
        initChart(p.hpp_final, 0);
      
        document.getElementById('modal').classList.remove('hidden');
      }
      
      function closeModal(){
        document.getElementById('modal').classList.add('hidden');
      }
      
      function saveModal(){
        const idx = +document.getElementById('modal_idx').value;
        const p = products[idx];
      
        const mp = parseFloat(document.getElementById('modal_margin').value) || 0;
        const tp = parseFloat(document.getElementById('modal_target').value) || 0;
        const dp = parseFloat(document.getElementById('modal_diskon').value) || 0;
        const pp = parseFloat(document.getElementById('modal_pajak').value) || 0;
      
        let marginValue = tp > 0 ? (tp - p.hpp_final) : (mp/100)*p.hpp_final;
        let hargaMargin = p.hpp_final + marginValue;
        let diskonVal = (dp/100)*hargaMargin;
        let hargaDiskon = hargaMargin - diskonVal;
        let pajakVal = (pp/100)*hargaDiskon;
        let hargaFinal = hargaDiskon + pajakVal;
      
        p.margin_percent = mp;
        p.margin_value = marginValue;
        p.target_price = tp > 0 ? tp : null;
        p.harga_setelah_margin = hargaMargin;
        p.diskon_percent = dp;
        p.nilai_diskon = diskonVal;
        p.pajak_percent = pp;
        p.nilai_pajak = pajakVal;
        p.harga_jual_final = hargaFinal;
      
        document.getElementById(`col_hp_${idx}`).textContent = 'Rp ' + Math.round(hargaFinal).toLocaleString('id-ID');

      
        closeModal();
      }
      
      function submitForm(e){
        document.getElementById('products_json').value = JSON.stringify(products);
      }
      
      document.getElementById('formSellingPrice').addEventListener('submit', submitForm);
      </script>



</x-app-layout>