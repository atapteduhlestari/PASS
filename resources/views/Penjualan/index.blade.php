<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Forecast Pembelian') }}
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

<div class="py-12 px-4">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-6">Penjualan</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Bagian Kiri: Produk --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Kategori --}}
                <div>
                    <h2 class="font-semibold text-lg mb-2">Kategori</h2>
                    <div class="flex flex-wrap gap-2">
                        <button class="category-btn bg-gray-200 text-sm px-4 py-2 rounded hover:bg-gray-300"
                                data-category-id="all">
                            Semua
                        </button>
                        @foreach ($categories as $category)
                            <button class="category-btn bg-gray-100 text-sm px-4 py-2 rounded hover:bg-gray-200"
                                    data-category-id="{{ $category->id }}">
                                {{ $category->category_name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Produk --}}
                <div>
                    <h2 class="font-semibold text-lg mb-2">Produk</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($products as $product)
                            <div class="product-card border rounded-lg p-3 shadow-sm hover:shadow-md cursor-pointer"
                                 data-category-id="{{ $product->category_id }}"
                                 data-product='@json($product)'>
                                 <img src="{{ asset('images/' . $product->image_path) }}"
                                 onerror="this.src='https://via.placeholder.com/100'"
                                 class="w-full h-24 object-cover rounded mb-2" />                                
                                <div class="text-sm font-semibold truncate">{{ $product->product_name }}</div>
                                <div class="text-xs text-gray-600">
                                    Rp {{ number_format($product->unit_price, 0, ',', '.') }} / {{ $product->unit_name }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Keranjang --}}
            <div class="bg-gray-50 p-4 rounded-lg shadow-inner h-full flex flex-col justify-between">
                <div>
                    <h2 class="font-semibold text-lg mb-4">Keranjang</h2>
                    <div id="cart-items" class="space-y-3 max-h-[400px] overflow-y-auto"></div>
                </div>
                <div class="mt-4 border-t pt-4 space-y-3"
                    x-data="cartSummary()"
                    x-init="init()"
                    x-effect="updateTotal()">
                    <div class="flex justify-between font-semibold text-lg">
                        <span>Total:</span>
                        <span>Rp <span id="cart-total">0</span></span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Tunai Diterima (Rp)</label>
                        <input type="text"
                        id="input-uang-tunai"
                        inputmode="numeric"
                        class="w-full border px-3 py-2 rounded focus:outline-none focus:ring"
                        x-ref="inputTunai"
                        @input="formatInputTunai($event)"
                        :value="formattedTunai" />                                
                    </div>

                    <div class="flex justify-between text-sm">
                        <span>Kembalian:</span>
                        <span class="font-semibold text-green-700" x-text="'Rp ' + format(kembalian)"></span>
                    </div>

                    <button id="checkout-btn"
                            class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                        Bayar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Checkout -->
<div id="checkout-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden"
     x-data="{ invoicePreview: null, orderId: null, loading: false, showPrint: false }"
     x-cloak>
    <div class="bg-white p-6 rounded shadow w-full max-w-3xl relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-red-500" @click="$el.closest('#checkout-modal').classList.add('hidden')">✖</button>

        <template x-if="!showPrint">
            <div>
                <h2 class="text-xl font-bold mb-2">Konfirmasi Pembayaran</h2>
                <p class="text-gray-600 mb-4">Berikut adalah ringkasan pesanan Anda:</p>

                <!-- Invoice Preview -->
                <div class="border-t pt-3 max-h-64 overflow-y-auto text-sm" x-show="invoicePreview">
                    <table class="w-full text-left border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-2 py-1">Menu</th>
                                <th class="px-2 py-1">Qty</th>
                                <th class="px-2 py-1">Harga</th>
                                <th class="px-2 py-1">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="item in invoicePreview.items" :key="item.product_name">
                                <tr>
                                    <td class="px-2 py-1" x-text="item.product_name"></td>
                                    <td class="px-2 py-1" x-text="item.quantity"></td>
                                    <td class="px-2 py-1" x-text="'Rp ' + format(item.unit_price)"></td>
                                    <td class="px-2 py-1" x-text="'Rp ' + format(item.total_price)"></td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100">
                                <td colspan="3" class="text-right px-2 py-1 font-semibold">Total</td>
                                <td class="px-2 py-1 font-bold text-green-600" x-text="'Rp ' + format(invoicePreview.total)"></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right px-2 py-1">Tunai Diterima</td>
                                <td class="px-2 py-1" x-text="'Rp ' + format(invoicePreview.uang_tunai)"></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right px-2 py-1">Kembalian</td>
                                <td class="px-2 py-1 font-semibold text-green-700" x-text="'Rp ' + format(invoicePreview.kembalian)"></td>
                            </tr>                            
                        </tfoot>
                    </table>
                </div>

                <div class="flex justify-end mt-4 gap-2">
                    <button class="bg-gray-300 px-4 py-2 rounded" @click="$el.closest('#checkout-modal').classList.add('hidden')">Batal</button>
                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                            :disabled="loading"
                            @click="submitPayment()">
                        <span x-show="!loading">Bayar</span>
                        <span x-show="loading">Memproses...</span>
                    </button>
                </div>
            </div>
        </template>

        <template x-if="showPrint">
            <div class="text-center py-4">
                <h2 class="text-xl font-bold mb-4">Pembayaran Berhasil!</h2>
                <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700"
                        @click="window.open('/penjualan/invoice/' + orderId, '_blank')">
                    Cetak Invoice
                </button>
            </div>
        </template>
    </div>
</div>

<script>
    const cart = [];
    const formatter = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });

    function format(val) {
        return formatter.format(val);
    }

    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', () => {
            const product = JSON.parse(card.dataset.product);
            const existing = cart.find(item => item.product_unit_id == product.product_unit_id);
            if (existing) {
                existing.quantity++;
            } else {
                cart.push({ ...product, quantity: 1 });
            }
            renderCart();
        });
    });

    function updateQuantity(index, delta) {
        cart[index].quantity += delta;
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
        renderCart();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        container.innerHTML = '';
        let total = 0;
        cart.forEach((item, index) => {
            const itemTotal = item.quantity * item.unit_price;
            total += itemTotal;

            const el = document.createElement('div');
            el.className = 'flex justify-between items-center border p-2 rounded';

            el.innerHTML = `
                <div>
                    <div class="font-semibold text-sm">${item.product_name}</div>
                    <div class="text-xs text-gray-500">
                        ${item.quantity} x Rp ${formatter.format(item.unit_price)} = Rp ${formatter.format(itemTotal)}
                    </div>
                    <div class="flex items-center space-x-2 mt-1">
                        <button onclick="updateQuantity(${index}, -1)" class="bg-gray-200 px-2 rounded">–</button>
                        <button onclick="updateQuantity(${index}, 1)" class="bg-gray-200 px-2 rounded">+</button>
                        <button onclick="removeItem(${index})" class="flex items-center bg-red-100 text-red-600 px-2 py-1 rounded text-xs hover:bg-red-200">
                            Hapus
                        </button>
                    </div>
                </div>
            `;

            container.appendChild(el);
        });

        document.getElementById('cart-total').innerText = formatter.format(total);
    }

    async function openCheckoutModal(cart) {
    const modal = document.querySelector('#checkout-modal');
    const vm = Alpine.$data(modal);

    const uangTunaiInput = document.getElementById('input-uang-tunai');
    const uangTunai = parseInt((uangTunaiInput.value || "0").replace(/\D/g, '')) || 0;

    const items = cart.map(item => ({
        product_name: item.product_name,
        quantity: item.quantity,
        unit_price: item.unit_price,
        total_price: item.quantity * item.unit_price
    }));

    const total = items.reduce((sum, i) => sum + i.total_price, 0);
    const kembalian = uangTunai - total;

    vm.invoicePreview = {
        items,
        total,
        uang_tunai: uangTunai,
        kembalian: kembalian > 0 ? kembalian : 0
    };

    vm.showPrint = false;
    vm.loading = false;
    modal.classList.remove('hidden');
    }

    async function submitPayment() {
        const modal = document.querySelector('#checkout-modal');
        const vm = Alpine.$data(modal);

        vm.loading = true;

        const response = await fetch("{{ route('penjualan.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                items: cart.map(p => ({
                    product_unit_id: p.product_unit_id,
                    quantity: p.quantity,
                    unit_price: p.unit_price
                })),
                uang_tunai: vm.invoicePreview.uang_tunai
            })
        });

        const result = await response.json();
        if (result.success) {
            vm.orderId = result.order_id;
            vm.showPrint = true;
            cart.length = 0;
            renderCart();
        } else {
            alert('Gagal menyimpan transaksi: ' + result.message);
        }

        vm.loading = false;
        const summary = Alpine.$data(document.querySelector('[x-data="cartSummary()"]'));
        summary.uangTunai = 0;
        summary.formattedTunai = '';
        summary.kembalian = 0;


        document.getElementById('input-uang-tunai').value = '';
        }

        document.addEventListener('alpine:init', () => {
        Alpine.data('cartSummary', cartSummary);
        });

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('checkout-btn').addEventListener('click', () => {
            if (cart.length === 0) return alert('Keranjang kosong!');
            openCheckoutModal(cart);
        });
    });

    const categoryButtons = document.querySelectorAll('.category-btn');
    const productCards = document.querySelectorAll('.product-card');

    categoryButtons.forEach(button => {
        button.addEventListener('click', () => {
            const selectedCategory = button.dataset.categoryId;

            productCards.forEach(card => {
                const cardCategory = card.dataset.categoryId;

                if (selectedCategory === "all" || selectedCategory === cardCategory) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });
    function cartSummary() {
    return {
        uangTunai: 0,
        formattedTunai: '',
        total: 0,
        kembalian: 0,

        init() {
            this.updateTotal();

            this.$watch('uangTunai', val => {
                this.kembalian = Math.max(0, val - this.total);
                this.formattedTunai = val ? format(val) : '';
            });

            // Trigger awal
            this.formattedTunai = '';
        },

        updateTotal() {
            const totalText = document.getElementById('cart-total')?.innerText || '0';
            this.total = parseInt(totalText.replace(/\D/g, '')) || 0;
            this.kembalian = Math.max(0, this.uangTunai - this.total);
        },

        formatInputTunai(e) {
            const raw = e.target.value.replace(/\D/g, ''); // Ambil hanya angka
            this.uangTunai = parseInt(raw || '0');
            this.formattedTunai = this.uangTunai ? format(this.uangTunai) : '';
            this.kembalian = Math.max(0, this.uangTunai - this.total);
        }
    }
}
</script>


</x-app-layout>