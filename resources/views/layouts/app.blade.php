<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ATL - PASS SYSTEM') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/atl new logo.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <!-- SweetAlert2 CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Mobile styles */
        @media (max-width: 768px) {
            #sidebar {
                position: fixed !important;
                top: 0;
                left: 0;
                bottom: 0;
                width: 280px;
                z-index: 9999;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            #sidebar.open {
                transform: translateX(0);
            }
            
            #mobileOverlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 9998;
                display: none;
            }
            
            #mobileOverlay.show {
                display: block;
            }
            
            #mobileMenuButton {
                position: fixed;
                top: 16px;
                right: 16px;
                z-index: 10000;
                background: linear-gradient(135deg, #2563eb, #4f46e5);
                border: none;
                border-radius: 12px;
                padding: 10px;
                color: white;
                cursor: pointer;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            }
            
            /* Sembunyikan tombol hamburger saat sidebar terbuka */
            body.sidebar-open #mobileMenuButton {
                opacity: 0;
                visibility: hidden;
                transform: scale(0.8);
            }
        }
        
        @media (min-width: 769px) {
            #sidebar {
                position: relative !important;
                transform: translateX(0) !important;
            }
            
            #mobileMenuButton, #closeSidebarBtn, #mobileOverlay {
                display: none !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100">

    <div class="flex h-screen overflow-hidden">
        {{-- Mobile Overlay --}}
        <div id="mobileOverlay"></div>

        {{-- Tombol Menu Mobile --}}
        <button id="mobileMenuButton">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Main content --}}
        <div class="flex-1 flex flex-col overflow-y-auto w-full">
            @if (isset($header))
                <header class="bg-white shadow sticky top-0 z-30">
                    <div class="py-4 px-5 sm:px-8 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main class="flex-1 px-4 py-6">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')

    <!-- Global SweetAlert Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ========== SIDEBAR HANDLER ==========
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');
            const menuBtn = document.getElementById('mobileMenuButton');
            const closeBtn = document.getElementById('closeSidebarBtn');
            
            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('show');
                document.body.classList.add('sidebar-open');
                document.body.style.overflow = 'hidden';
            }
            
            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                document.body.classList.remove('sidebar-open');
                document.body.style.overflow = '';
            }
            
            if (menuBtn) menuBtn.onclick = openSidebar;
            if (closeBtn) closeBtn.onclick = closeSidebar;
            if (overlay) overlay.onclick = closeSidebar;
            
            const allLinks = sidebar?.querySelectorAll('a') || [];
            allLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!this.closest('#logout-form')) {
                        if (window.innerWidth < 768) {
                            closeSidebar();
                        }
                    }
                });
            });
            
            // ========== GLOBAL SWEETALERT FUNCTIONS ==========
            
            /**
             * Show success toast notification
             * @param {string} message - Pesan sukses
             * @param {number} duration - Durasi dalam ms (default 3000)
             */
            window.showSuccess = function(message, duration = 3000) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: duration,
                    timerProgressBar: true,
                    background: '#10b981',
                    color: '#fff',
                    iconColor: '#fff',
                    customClass: {
                        popup: 'rounded-xl shadow-xl'
                    }
                });
            };
            
            /**
             * Show error toast notification
             * @param {string} message - Pesan error
             * @param {number} duration - Durasi dalam ms (default 4000)
             */
            window.showError = function(message, duration = 4000) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: duration,
                    timerProgressBar: true,
                    background: '#ef4444',
                    color: '#fff',
                    iconColor: '#fff',
                    customClass: {
                        popup: 'rounded-xl shadow-xl'
                    }
                });
            };
            
            /**
             * Show warning toast notification
             * @param {string} message - Pesan warning
             * @param {number} duration - Durasi dalam ms (default 3000)
             */
            window.showWarning = function(message, duration = 3000) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan!',
                    text: message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: duration,
                    timerProgressBar: true,
                    background: '#f59e0b',
                    color: '#fff',
                    iconColor: '#fff',
                    customClass: {
                        popup: 'rounded-xl shadow-xl'
                    }
                });
            };
            
            /**
             * Show info toast notification
             * @param {string} message - Pesan info
             * @param {number} duration - Durasi dalam ms (default 3000)
             */
            window.showInfo = function(message, duration = 3000) {
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: duration,
                    timerProgressBar: true,
                    background: '#3b82f6',
                    color: '#fff',
                    iconColor: '#fff',
                    customClass: {
                        popup: 'rounded-xl shadow-xl'
                    }
                });
            };
            
            /**
             * Show confirmation dialog
             * @param {string} title - Judul dialog
             * @param {string} text - Pesan konfirmasi
             * @param {string} confirmText - Teks tombol konfirmasi
             * @param {string} cancelText - Teks tombol batal
             * @param {function} onConfirm - Callback saat konfirmasi
             * @param {function} onCancel - Callback saat batal (opsional)
             */
            window.showConfirm = function(title, text, confirmText = 'Ya, lanjutkan!', cancelText = 'Batal', onConfirm, onCancel) {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: confirmText,
                    cancelButtonText: cancelText,
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-xl',
                        confirmButton: 'rounded-lg px-4 py-2',
                        cancelButton: 'rounded-lg px-4 py-2'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (onConfirm && typeof onConfirm === 'function') {
                            onConfirm();
                        }
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        if (onCancel && typeof onCancel === 'function') {
                            onCancel();
                        }
                    }
                });
            };
            
            /**
             * Show delete confirmation dialog
             * @param {string} itemName - Nama item yang akan dihapus
             * @param {function} onDelete - Callback saat konfirmasi hapus
             */
            window.showDeleteConfirm = function(itemName, onDelete) {
                Swal.fire({
                    title: 'Hapus Data?',
                    html: `Apakah Anda yakin ingin menghapus <strong>${itemName}</strong>?<br><span class="text-red-500 text-sm">Tindakan ini tidak dapat dibatalkan!</span>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-xl',
                        confirmButton: 'rounded-lg px-4 py-2 bg-red-600 hover:bg-red-700',
                        cancelButton: 'rounded-lg px-4 py-2'
                    }
                }).then((result) => {
                    if (result.isConfirmed && onDelete && typeof onDelete === 'function') {
                        onDelete();
                    }
                });
            };
            
            /**
             * Show loading indicator
             * @param {string} message - Pesan loading (default: 'Mohon tunggu...')
             * @returns {object} - Swal instance untuk dikelola
             */
            window.showLoading = function(message = 'Mohon tunggu...') {
                return Swal.fire({
                    title: 'Memproses...',
                    text: message,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                    customClass: {
                        popup: 'rounded-xl'
                    }
                });
            };
            
            /**
             * Close current SweetAlert
             */
            window.closeSwal = function() {
                Swal.close();
            };
            
            // Auto handle flash messages dari session Laravel
            @if(session('success'))
                setTimeout(() => {
                    showSuccess('{{ session('success') }}');
                }, 100);
            @endif
            
            @if(session('error'))
                setTimeout(() => {
                    showError('{{ session('error') }}');
                }, 100);
            @endif
            
            @if(session('warning'))
                setTimeout(() => {
                    showWarning('{{ session('warning') }}');
                }, 100);
            @endif
            
            @if(session('info'))
                setTimeout(() => {
                    showInfo('{{ session('info') }}');
                }, 100);
            @endif
        });
        
        // Global handler untuk AJAX error
        $(document).ajaxError(function(event, jqXHR, settings, error) {
            if (jqXHR.status === 403) {
                showError('Anda tidak memiliki izin untuk melakukan tindakan ini.');
            } else if (jqXHR.status === 404) {
                showError('Data yang diminta tidak ditemukan.');
            } else if (jqXHR.status === 500) {
                showError('Terjadi kesalahan server. Silakan coba lagi nanti.');
            } else if (jqXHR.status === 422) {
                const errors = jqXHR.responseJSON?.errors;
                if (errors) {
                    const firstError = Object.values(errors)[0]?.[0];
                    if (firstError) showError(firstError);
                } else {
                    showError('Validasi gagal. Silakan periksa kembali data Anda.');
                }
            } else if (!jqXHR.status || jqXHR.status === 0) {
                showError('Koneksi terputus. Periksa koneksi internet Anda.');
            } else {
                showError('Terjadi kesalahan. Silakan coba lagi.');
            }
        });
    </script>
</body>
</html>