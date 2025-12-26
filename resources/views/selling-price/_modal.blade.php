<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto px-2 py-6 hidden">
    <!-- Konten utama -->
    <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg p-4 md:p-6 overflow-y-auto max-h-[90vh]">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Selling Price Calculator</h2>
        <button onclick="closeModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
      </div>
      <input type="hidden" id="modal_idx">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
          <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="space-y-3">
              <div class="flex justify-between items-center">
                <span class="text-gray-600">Harga Jual Akhir:</span>
                <span id="harga_jual" class="text-3xl font-bold text-blue-600">Rp 0</span>
              </div>
              <hr class="my-2 border-blue-100">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-500">Margin Keuntungan:</p><p id="hasil_margin">Rp 0</p></div>
                <div><p class="text-gray-500">Harga Setelah Margin:</p><p id="harga_setelah_margin">Rp 0</p></div>
                <div><p class="text-gray-500">Harga Setelah Diskon:</p><p id="harga_diskon">Rp 0</p></div>
                <div><p class="text-gray-500">PPN:</p><p id="nilai_pajak">Rp 0</p></div>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
            <canvas id="profitChart"></canvas>
            <div class="mt-4 flex justify-center space-x-4" id="chartLegend"></div>
          </div>
        </div>
        <div class="space-y-4">
          <div><label>Nama Produk</label><input id="modal_menu_name" readonly class="w-full border p-2"></div>
          <div><label>Total HPP</label><input id="modal_hpp" readonly class="w-full border p-2"></div>
          <div><label>Margin (%)</label><input id="modal_margin" type="number" class="w-full border p-2"></div>
          <div><label>Atau Harga Target</label><input id="modal_target" type="number" class="w-full border p-2"></div>
          <div><label>Diskon (%)</label><input id="modal_diskon" type="number" class="w-full border p-2"></div>
          <div><label>Pajak (%)</label><input id="modal_pajak" type="number" class="w-full border p-2"></div>
        </div>
      </div>
      <div class="flex justify-end mt-6 space-x-4">
        <button onclick="closeModal()" class="bg-gray-200 px-4 py-2 rounded">Batal</button>
        <button onclick="saveModal()" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
  let profitChart;
  const ctx = document.getElementById('profitChart').getContext('2d');
  
  function initChart(hpp, profit) {
    if (profitChart) profitChart.destroy();
    const total = hpp + profit;
    const hppPercent = Math.round((hpp/total)*100);
    const profitPercent = Math.round((profit/total)*100);
    profitChart = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['HPP','Keuntungan'],
        datasets: [{ data: [hpp, profit], backgroundColor: ['#3b82f6','#10b981'], borderWidth: 0 }]
      },
      options: { cutout: '70%', plugins: { legend: { display: false } } }
    });
    document.getElementById('chartLegend').innerHTML = `
      <div class="flex items-center"><div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div><span>${hppPercent}% HPP</span></div>
      <div class="flex items-center"><div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div><span>${profitPercent}% Profit</span></div>`;
  }
  
  ['modal_margin','modal_target'].forEach(id => 
    document.getElementById(id).addEventListener('input', () => {
      if (id==='modal_margin') document.getElementById('modal_target').value='';
      if (id==='modal_target') document.getElementById('modal_margin').value='';
      calculateModal();
    })
  );
  ['modal_diskon','modal_pajak'].forEach(id => 
    document.getElementById(id).addEventListener('input', calculateModal)
  );
  
  function calculateModal(){
    const hpp = parseFloat(document.getElementById('modal_hpp').getAttribute('data-hpp')) || 0;
    const mp = parseFloat(document.getElementById('modal_margin').value) || 0;
    const tp = parseFloat(document.getElementById('modal_target').value) || 0;
    const dp = parseFloat(document.getElementById('modal_diskon').value) || 0;
    const pp = parseFloat(document.getElementById('modal_pajak').value) || 0;
  
    const marginValue = tp>0 ? tp-hpp : (mp/100)*hpp;
    const hargaMargin = hpp + marginValue;
    const diskonVal = (dp/100)*hargaMargin;
    const hargaDiskon = hargaMargin - diskonVal;
    const pajakVal = (pp/100)*hargaDiskon;
    const hargaFinal = hargaDiskon + pajakVal;
  
    
    document.getElementById('hasil_margin').textContent = 'Rp ' + Math.round(marginValue).toLocaleString('id-ID');
    document.getElementById('harga_setelah_margin').textContent = 'Rp ' + Math.round(hargaMargin).toLocaleString('id-ID');
    document.getElementById('harga_diskon').textContent = 'Rp ' + Math.round(hargaDiskon).toLocaleString('id-ID');
    document.getElementById('nilai_pajak').textContent = 'Rp ' + Math.round(pajakVal).toLocaleString('id-ID');
    document.getElementById('harga_jual').textContent = 'Rp ' + Math.round(hargaFinal).toLocaleString('id-ID');

  
    initChart(hpp, marginValue);
  }
  </script>
  