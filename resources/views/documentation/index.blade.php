<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dokumentasi PASS CLOUD | PT. Atap Teduh Lestari</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  
  <style>
    * {
      font-family: 'Inter', sans-serif;
    }
    .scroll-margin {
      scroll-margin-top: 5rem;
    }
    .doc-sidebar-sticky {
      position: sticky;
      top: 5rem;
      align-self: flex-start;
    }
    pre {
      background: #0f172a;
      padding: 1rem 1.5rem;
      border-radius: 16px;
      overflow-x: auto;
      color: #e2e8f0;
      font-family: 'Monaco', monospace;
      font-size: 0.85rem;
    }
    code {
      background: #f1f5f9;
      padding: 0.2rem 0.5rem;
      border-radius: 8px;
      font-size: 0.85rem;
      color: #c44536;
    }
    pre code {
      background: transparent;
      color: #b9e6f3;
      padding: 0;
    }
    .step-number {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      background: #2563eb;
      color: white;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: bold;
      margin-right: 10px;
    }
  </style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/atl new logo.png') }}" alt="Logo" class="h-10 w-auto">
        <div>
          <h1 class="font-bold text-gray-800 text-lg">PASS CLOUD</h1>
          <p class="text-xs text-gray-500 -mt-1">Partner Activity & Sales System</p>
        </div>
      </div>
      <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium shadow-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Aplikasi
      </a>
    </div>
  </div>
</nav>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="flex flex-col lg:flex-row gap-8">
    
    <!-- Sidebar Navigasi -->
    <aside class="lg:w-72 flex-shrink-0">
      <div class="doc-sidebar-sticky bg-white rounded-xl shadow-sm border border-gray-200 p-5">
        <div class="flex items-center gap-2 pb-4 border-b border-gray-200 mb-4">
          <i class="fas fa-compass text-blue-600"></i>
          <span class="font-semibold text-gray-700">Navigasi Dokumentasi</span>
        </div>
        <nav class="space-y-1">
          <a href="#login-tutorial" class="nav-link flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
            <i class="fas fa-sign-in-alt w-5"></i> Tutorial Login
          </a>
          <a href="#dashboard-overview" class="nav-link flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
            <i class="fas fa-tachometer-alt w-5"></i> Ikhtisar Dashboard
          </a>
          <a href="#kpi-cards" class="nav-link flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
            <i class="fas fa-chart-simple w-5"></i> Kartu KPI & Metrik
          </a>
          <a href="#charts" class="nav-link flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
            <i class="fas fa-chart-line w-5"></i> Grafik & Visualisasi
          </a>
          <a href="#recent-activities" class="nav-link flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
            <i class="fas fa-clock w-5"></i> Aktivitas Terbaru
          </a>
          <a href="#quick-actions" class="nav-link flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
            <i class="fas fa-bolt w-5"></i> Aksi Cepat
          </a>
          <a href="#tips-dashboard" class="nav-link flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
            <i class="fas fa-lightbulb w-5"></i> Tips Dashboard
          </a>
        </nav>
      </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 space-y-8">
      
      <!-- ==================== LOGIN TUTORIAL SECTION ==================== -->
      <section id="login-tutorial" class="scroll-margin bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-4">
          <i class="fas fa-sign-in-alt text-xl text-blue-600"></i>
          <h2 class="text-xl font-semibold text-gray-800">Tutorial Login PASS CLOUD</h2>
        </div>
        
        <!-- Info Penting -->
        <div class="bg-blue-50 border-l-4 border-blue-600 rounded-lg p-4 mb-6">
          <div class="flex items-center gap-2">
            <i class="fas fa-info-circle text-blue-600"></i>
            <span class="font-semibold text-blue-800">Informasi Penting</span>
          </div>
          <p class="text-sm text-blue-700 mt-1">Email dan Password akan diberikan oleh <strong>Administrator PT. Atap Teduh Lestari</strong> kepada setiap partner/pengguna yang telah terdaftar.</p>
        </div>

        <!-- Langkah-langkah Login -->
        <div class="space-y-6">
          <div class="flex gap-4">
            <div class="step-number">1</div>
            <div class="flex-1">
              <h3 class="font-semibold text-gray-800">Akses Halaman Login</h3>
              <p class="text-gray-600 text-sm mt-1">Buka browser (Chrome/Firefox/Edge) dan kunjungi alamat website PASS CLOUD yang diberikan oleh PT. Atap Teduh Lestari.</p>
              <div class="mt-2 bg-gray-100 rounded-lg p-2 inline-block">
                <code class="text-sm">https://passcloud.atap-teduh.com/login</code>
              </div>
            </div>
          </div>

          <div class="flex gap-4">
            <div class="step-number">2</div>
            <div class="flex-1">
              <h3 class="font-semibold text-gray-800">Masukkan Email</h3>
              <p class="text-gray-600 text-sm mt-1">Isi kolom <strong>Email</strong> dengan alamat email yang telah diberikan oleh pihak ATL.</p>
              <div class="mt-3 bg-gray-50 rounded-lg p-3 border border-gray-200">
                <p class="text-xs text-gray-500 mb-1">Contoh format email partner:</p>
                <code class="text-sm">partner_nama@atap-teduh.com</code>
                <p class="text-xs text-gray-500 mt-2">atau</p>
                <code class="text-sm">nama.perusahaan@atl.co.id</code>
              </div>
            </div>
          </div>

          <div class="flex gap-4">
            <div class="step-number">3</div>
            <div class="flex-1">
              <h3 class="font-semibold text-gray-800">Masukkan Password</h3>
              <p class="text-gray-600 text-sm mt-1">Isi kolom <strong>Password</strong> dengan kata sandi yang telah diberikan.</p>
              <div class="mt-3 bg-yellow-50 rounded-lg p-3 border border-yellow-200">
                <div class="flex items-center gap-2">
                  <i class="fas fa-key text-yellow-600"></i>
                  <span class="text-sm font-medium text-yellow-800">Password Default untuk pertama kali login:</span>
                </div>
                <code class="text-sm block mt-1">password123</code>
                <p class="text-xs text-yellow-700 mt-2">
                  <i class="fas fa-exclamation-triangle"></i> <strong>Catatan:</strong> Setelah login pertama, Anda akan diminta untuk mengganti password dengan milik sendiri.
                </p>
              </div>
            </div>
          </div>

          <div class="flex gap-4">
            <div class="step-number">4</div>
            <div class="flex-1">
              <h3 class="font-semibold text-gray-800">Klik Tombol Login</h3>
              <p class="text-gray-600 text-sm mt-1">Setelah mengisi email dan password, klik tombol <strong>"Login"</strong> berwarna biru untuk masuk ke sistem.</p>
              <div class="mt-3">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg shadow-sm">
                  <i class="fas fa-sign-in-alt"></i>
                  <span>Login</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Fitur Show/Hide Password -->
        <div class="mt-6 bg-gray-50 rounded-xl p-4">
          <div class="flex items-center gap-2 mb-2">
            <i class="fas fa-eye-slash text-gray-600"></i>
            <h4 class="font-semibold text-gray-700">Fitur Show/Hide Password</h4>
          </div>
          <p class="text-sm text-gray-600">Pada form login terdapat ikon <i class="fas fa-eye"></i> di sebelah kanan kolom password. Klik ikon tersebut untuk melihat password yang Anda ketik (berguna untuk memastikan tidak salah ketika mengetik).</p>
        </div>

        <!-- Jika Lupa Password -->
        <div class="mt-6 bg-red-50 border border-red-200 rounded-xl p-4">
          <div class="flex items-center gap-2 mb-2">
            <i class="fas fa-question-circle text-red-600"></i>
            <h4 class="font-semibold text-red-800">Lupa Password?</h4>
          </div>
          <p class="text-sm text-red-700">Jika Anda lupa password, segera hubungi <strong>Administrator PT. Atap Teduh Lestari</strong> melalui:</p>
          <ul class="text-sm text-red-700 mt-2 space-y-1 list-disc list-inside">
            <li>Email: <code class="bg-red-100">admin@atap-teduh.com</code></li>
            <li>Telepon/WA: <code class="bg-red-100">+62 812-3456-7890</code></li>
          </ul>
          <p class="text-xs text-red-600 mt-2">
            <i class="fas fa-clock"></i> Proses reset password biasanya memakan waktu 1x24 jam kerja.
          </p>
        </div>

        <!-- Troubleshooting -->
        <div class="mt-6 bg-gray-100 rounded-xl p-4">
          <div class="flex items-center gap-2 mb-3">
            <i class="fas fa-wrench text-gray-700"></i>
            <h4 class="font-semibold text-gray-700">Troubleshooting Login</h4>
          </div>
          <div class="space-y-3 text-sm">
            <div class="flex gap-2">
              <span class="font-medium w-32">Email tidak terdaftar</span>
              <span class="text-gray-600">: Pastikan email yang dimasukkan sesuai dengan yang diberikan oleh ATL. Hubungi admin jika masih gagal.</span>
            </div>
            <div class="flex gap-2">
              <span class="font-medium w-32">Password salah</span>
              <span class="text-gray-600">: Periksa capslock, pastikan tidak ada spasi. Gunakan fitur show/hide password untuk memastikan.</span>
            </div>
            <div class="flex gap-2">
              <span class="font-medium w-32">Halaman tidak loading</span>
              <span class="text-gray-600">: Periksa koneksi internet, coba refresh (F5) atau buka di mode incognito.</span>
            </div>
            <div class="flex gap-2">
              <span class="font-medium w-32">Lupa password</span>
              <span class="text-gray-600">: Hubungi admin PT. Atap Teduh Lestari untuk reset password.</span>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== DASHBOARD OVERVIEW SECTION ==================== -->
      <section id="dashboard-overview" class="scroll-margin bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-4">
          <i class="fas fa-tachometer-alt text-xl text-blue-600"></i>
          <h2 class="text-xl font-semibold text-gray-800">Ikhtisar Dashboard</h2>
        </div>
        <p class="text-gray-600 mb-4">Dashboard PASS CLOUD dirancang untuk memberikan gambaran real-time tentang aktivitas dan performa bisnis Anda. Setelah login, Anda akan langsung diarahkan ke halaman dashboard dengan komponen-komponen berikut:</p>
        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-2">
          <li><strong>Header & Navigasi</strong> - Menu utama untuk mengakses semua modul (Partner, Sales, Laporan, Pengaturan).</li>
          <li><strong>Selamat Datang</strong> - Menampilkan nama pengguna yang sedang login dan waktu terakhir akses.</li>
          <li><strong>Ringkasan KPI</strong> - 4-6 kartu metrik utama yang dapat diklik untuk melihat detail.</li>
          <li><strong>Grafik Performa</strong> - Visualisasi tren penjualan dan aktivitas partner.</li>
          <li><strong>Aktivitas Terbaru</strong> - Log aktivitas partner dan transaksi terbaru.</li>
        </ul>
        <div class="mt-4 bg-blue-50 rounded-xl p-4">
          <i class="fas fa-info-circle text-blue-600 mr-2"></i>
          <span class="text-sm text-blue-800">💡 Dashboard dapat diakses 24/7 dan otomatis memperbarui data setiap 5 menit.</span>
        </div>
      </section>

      <!-- 2. Kartu KPI & Metrik -->
      <section id="kpi-cards" class="scroll-margin bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-4">
          <i class="fas fa-chart-simple text-xl text-blue-600"></i>
          <h2 class="text-xl font-semibold text-gray-800">Kartu KPI & Metrik Utama</h2>
        </div>
        <p class="text-gray-600 mb-4">Dashboard menampilkan kartu metrik yang memberikan informasi cepat tentang performa bisnis:</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
            <i class="fas fa-users text-blue-500 text-lg"></i>
            <h3 class="font-semibold mt-1">Total Partner Aktif</h3>
            <p class="text-sm text-gray-500">Jumlah partner yang sedang aktif bekerja sama.</p>
          </div>
          <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
            <i class="fas fa-chart-line text-green-500 text-lg"></i>
            <h3 class="font-semibold mt-1">Total Sales (Bulan Ini)</h3>
            <p class="text-sm text-gray-500">Akumulasi penjualan periode berjalan.</p>
          </div>
          <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
            <i class="fas fa-percent text-purple-500 text-lg"></i>
            <h3 class="font-semibold mt-1">Target Tercapai</h3>
            <p class="text-sm text-gray-500">Persentase pencapaian target bulanan.</p>
          </div>
          <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
            <i class="fas fa-file-invoice text-orange-500 text-lg"></i>
            <h3 class="font-semibold mt-1">Total Transaksi</h3>
            <p class="text-sm text-gray-500">Jumlah transaksi yang telah diproses.</p>
          </div>
        </div>
        <div class="bg-yellow-50 rounded-xl p-4">
          <i class="fas fa-hand-pointer text-yellow-600 mr-2"></i>
          <span class="text-sm text-yellow-800"><strong>Pro tip:</strong> Klik pada kartu KPI untuk melihat detail laporan lengkapnya.</span>
        </div>
      </section>

      <!-- 3. Grafik & Visualisasi -->
      <section id="charts" class="scroll-margin bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-4">
          <i class="fas fa-chart-line text-xl text-blue-600"></i>
          <h2 class="text-xl font-semibold text-gray-800">Grafik & Visualisasi Data</h2>
        </div>
        <p class="text-gray-600 mb-3">Dashboard menyediakan grafik interaktif untuk memudahkan analisis tren:</p>
        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-2 mb-4">
          <li><strong>Grafik Penjualan Bulanan</strong> - Perbandingan penjualan per bulan (line chart/bar chart).</li>
          <li><strong>Top Performing Partners</strong> - 5 partner dengan performa terbaik.</li>
          <li><strong>Distribusi Aktivitas Partner</strong> - Pie chart aktivitas berdasarkan region/kategori.</li>
        </ul>
        <pre><code>// Filter grafik berdasarkan periode
Pilih rentang waktu: Hari ini | Minggu ini | Bulan ini | Kustom</code></pre>
        <div class="mt-3 text-sm text-gray-500">
          <i class="fas fa-chart-pie"></i> Grafik bersifat interaktif — hover untuk melihat nilai detail.
        </div>
      </section>

      <!-- 4. Aktivitas Terbaru -->
      <section id="recent-activities" class="scroll-margin bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-4">
          <i class="fas fa-clock text-xl text-blue-600"></i>
          <h2 class="text-xl font-semibold text-gray-800">Aktivitas Terbaru</h2>
        </div>
        <p class="text-gray-600 mb-4">Bagian ini menampilkan log aktivitas terkini dari partner dan transaksi sales:</p>
        <div class="space-y-3">
          <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
            <i class="fas fa-user-check text-green-500 mt-0.5"></i>
            <div class="flex-1">
              <p class="text-sm font-medium">Partner baru mendaftar</p>
              <p class="text-xs text-gray-500">PT. Sukses Mandiri - 2 menit lalu</p>
            </div>
          </div>
          <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
            <i class="fas fa-file-invoice text-blue-500 mt-0.5"></i>
            <div class="flex-1">
              <p class="text-sm font-medium">Transaksi baru #INV-2025-001</p>
              <p class="text-xs text-gray-500">Nominal Rp 25.000.000 - 15 menit lalu</p>
            </div>
          </div>
          <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
            <i class="fas fa-chart-line text-purple-500 mt-0.5"></i>
            <div class="flex-1">
              <p class="text-sm font-medium">Target bulan ini tercapai 75%</p>
              <p class="text-xs text-gray-500">Update otomatis - 1 jam lalu</p>
            </div>
          </div>
        </div>
        <div class="mt-4 text-center">
          <a href="#" class="text-sm text-blue-600 hover:underline">Lihat semua aktivitas →</a>
        </div>
      </section>

      <!-- 5. Aksi Cepat -->
      <section id="quick-actions" class="scroll-margin bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-4">
          <i class="fas fa-bolt text-xl text-blue-600"></i>
          <h2 class="text-xl font-semibold text-gray-800">Aksi Cepat (Quick Actions)</h2>
        </div>
        <p class="text-gray-600 mb-4">Tombol aksi cepat untuk mempercepat workflow Anda:</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <div class="text-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition">
            <i class="fas fa-user-plus text-2xl text-blue-500"></i>
            <p class="text-xs mt-1">Tambah Partner</p>
          </div>
          <div class="text-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition">
            <i class="fas fa-file-invoice text-2xl text-green-500"></i>
            <p class="text-xs mt-1">Buat Transaksi</p>
          </div>
          <div class="text-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition">
            <i class="fas fa-chart-line text-2xl text-purple-500"></i>
            <p class="text-xs mt-1">Lihat Laporan</p>
          </div>
          <div class="text-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition">
            <i class="fas fa-download text-2xl text-orange-500"></i>
            <p class="text-xs mt-1">Ekspor Data</p>
          </div>
        </div>
      </section>

      <!-- 6. Tips Dashboard -->
      <section id="tips-dashboard" class="scroll-margin bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl shadow-sm border border-blue-100 p-6">
        <div class="flex items-center gap-3 mb-4">
          <i class="fas fa-lightbulb text-xl text-yellow-600"></i>
          <h2 class="text-xl font-semibold text-gray-800">💡 Tips & Trik Dashboard</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="flex gap-2">
            <i class="fas fa-mobile-alt text-blue-500 mt-1"></i>
            <div>
              <h4 class="font-semibold text-sm">Responsif Mobile</h4>
              <p class="text-xs text-gray-600">Dashboard dapat diakses dari smartphone dengan tampilan yang optimal.</p>
            </div>
          </div>
          <div class="flex gap-2">
            <i class="fas fa-download text-blue-500 mt-1"></i>
            <div>
              <h4 class="font-semibold text-sm">Ekspor Data</h4>
              <p class="text-xs text-gray-600">Setiap grafik dapat diekspor ke PNG/CSV dengan klik ikon titik tiga.</p>
            </div>
          </div>
          <div class="flex gap-2">
            <i class="fas fa-bell text-blue-500 mt-1"></i>
            <div>
              <h4 class="font-semibold text-sm">Notifikasi Real-time</h4>
              <p class="text-xs text-gray-600">Aktifkan notifikasi untuk update aktivitas partner.</p>
            </div>
          </div>
          <div class="flex gap-2">
            <i class="fas fa-calendar text-blue-500 mt-1"></i>
            <div>
              <h4 class="font-semibold text-sm">Filter Tanggal</h4>
              <p class="text-xs text-gray-600">Gunakan filter tanggal untuk melihat data periode tertentu.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Footer -->
      <div class="text-center py-6 text-gray-400 text-sm border-t border-gray-200">
        <i class="far fa-copyright"></i> {{ date('Y') }} PT. Atap Teduh Lestari - PASS CLOUD Documentation
        <br>
        <span class="text-xs">Dokumentasi versi 1.0 | Terakhir diperbarui: {{ date('d F Y') }}</span>
      </div>
    </main>
  </div>
</div>

<!-- Script untuk active nav on scroll -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    
    function setActiveLink() {
      let current = '';
      const scrollPos = window.scrollY + 150;
      
      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionBottom = sectionTop + section.offsetHeight;
        if (scrollPos >= sectionTop && scrollPos < sectionBottom) {
          current = section.getAttribute('id');
        }
      });
      
      navLinks.forEach(link => {
        link.classList.remove('bg-blue-50', 'text-blue-700', 'border-l-4', 'border-blue-600');
        const href = link.getAttribute('href').substring(1);
        if (href === current) {
          link.classList.add('bg-blue-50', 'text-blue-700', 'border-l-4', 'border-blue-600');
        }
      });
    }
    
    window.addEventListener('scroll', setActiveLink);
    window.addEventListener('load', setActiveLink);
    
    navLinks.forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        if (targetElement) {
          targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  });
</script>
</body>
</html>