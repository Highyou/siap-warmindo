<x-app-layout>
    <x-slot name="title">POS System</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>POS System</span>
            <div class="text-sm bg-green-100 text-green-800 px-4 py-2 rounded-lg font-semibold">
                <i class="fas fa-circle text-xs mr-2 animate-pulse"></i>Live
            </div>
        </div>
    </x-slot>

    <div class="h-[calc(100vh-12rem)]">
        <div class="bg-white rounded-xl shadow-sm h-full flex flex-col">
            <!-- Tabs -->
            <div class="border-b">
                <div class="flex">
                    <button onclick="switchTab('input')" id="tab-input" class="px-6 py-4 font-semibold text-blue-600 border-b-2 border-blue-600">
                        <i class="fas fa-edit mr-2"></i>Input Pesanan
                    </button>
                    <button onclick="switchTab('dapur')" id="tab-dapur" class="px-6 py-4 font-semibold text-gray-600 hover:text-gray-900">
                        <i class="fas fa-fire mr-2"></i>Dapur
                        <span id="dapur-badge" class="hidden ml-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">0</span>
                    </button>
                    <button onclick="switchTab('pembayaran')" id="tab-pembayaran" class="px-6 py-4 font-semibold text-gray-600 hover:text-gray-900">
                        <i class="fas fa-cash-register mr-2"></i>Pembayaran
                        <span id="payment-badge" class="hidden ml-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">0</span>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 overflow-hidden">
                <!-- INPUT PESANAN TAB -->
                <div id="content-input" class="h-full flex">
                    <!-- Left: Menu Categories -->
                    <div class="w-2/3 border-r flex flex-col">
                        <!-- Category Tabs -->
                        <div class="border-b p-4">
                            <div class="flex space-x-2 overflow-x-auto">
                                @foreach($categories as $index => $category)
                                    <button
                                        onclick="showCategory({{ $category->id }})"
                                        id="cat-{{ $category->id }}"
                                        class="category-tab px-6 py-3 rounded-lg font-semibold whitespace-nowrap transition {{ $index === 0 ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                        {{ $category->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Menu Items -->
                        <div class="flex-1 overflow-y-auto p-4">
                            @foreach($categories as $category)
                                <div id="menu-{{ $category->id }}" class="menu-content {{ $loop->first ? '' : 'hidden' }}">
                                    @if($category->menus->count() > 0)
                                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                                            @foreach($category->menus as $menu)
                                                <button
                                                    onclick="addToCart({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->price }})"
                                                    class="bg-white border-2 border-gray-200 rounded-xl p-4 hover:border-blue-500 hover:shadow-md transition text-left">
                                                    <div class="font-semibold text-gray-900 mb-2">{{ $menu->name }}</div>
                                                    <div class="text-lg font-bold text-blue-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                                                </button>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-12 text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-3"></i>
                                            <p>Belum ada menu di kategori ini</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Right: Cart -->
                    <div class="w-1/3 flex flex-col">
                        <div class="p-4 border-b">
                            <h3 class="text-lg font-bold text-gray-900">Keranjang Pesanan</h3>
                        </div>

                        <!-- Cart Items -->
                        <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-3">
                            <div class="text-center py-12 text-gray-400">
                                <i class="fas fa-shopping-cart text-4xl mb-3"></i>
                                <p>Keranjang kosong</p>
                            </div>
                        </div>

                        <!-- Cart Summary -->
                        <div class="border-t p-4 space-y-4">
                            <div class="flex justify-between items-center text-xl font-bold">
                                <span>Total Tagihan:</span>
                                <span class="text-blue-600" id="cart-total">Rp 0</span>
                            </div>

                            <!-- Payment Method -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <button onclick="selectPayment('cash')" id="payment-cash" class="payment-method-btn border-2 border-blue-600 bg-blue-50 text-blue-600 px-4 py-3 rounded-lg font-semibold">
                                        <i class="fas fa-money-bill-wave mr-2"></i>Cash
                                    </button>
                                    <button onclick="selectPayment('qris')" id="payment-qris" class="payment-method-btn border-2 border-gray-300 bg-white text-gray-700 px-4 py-3 rounded-lg font-semibold hover:border-gray-400">
                                        <i class="fas fa-qrcode mr-2"></i>QRIS
                                    </button>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                                <input
                                    type="text"
                                    id="order-notes"
                                    placeholder="Tambahkan catatan..."
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>

                            <button
                                onclick="saveOrder()"
                                id="save-btn"
                                disabled
                                class="w-full bg-blue-600 text-white py-4 rounded-lg font-bold text-lg hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition">
                                <i class="fas fa-save mr-2"></i>SIMPAN & CETAK NOMOR PESANAN
                            </button>
                        </div>
                    </div>
                </div>

                <!-- DAPUR TAB -->
                <div id="content-dapur" class="h-full hidden p-6 overflow-y-auto">
                    <div class="grid md:grid-cols-3 gap-6">
                        <!-- Antrian / Masuk -->
                        <div>
                            <div class="bg-gray-100 rounded-t-xl px-4 py-3">
                                <h3 class="font-bold text-gray-900">ANTRIAN / MASUK</h3>
                                <p class="text-sm text-gray-600"><span id="pending-count">0</span> pesanan</p>
                            </div>
                            <div id="pending-orders" class="space-y-3 mt-3">
                                <div class="text-center py-8 text-gray-400">
                                    <i class="fas fa-inbox text-3xl mb-2"></i>
                                    <p class="text-sm">Tidak ada pesanan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Sedang Dimasak -->
                        <div>
                            <div class="bg-yellow-100 rounded-t-xl px-4 py-3">
                                <h3 class="font-bold text-gray-900">SEDANG DIMASAK</h3>
                                <p class="text-sm text-gray-600"><span id="cooking-count">0</span> pesanan</p>
                            </div>
                            <div id="cooking-orders" class="space-y-3 mt-3">
                                <div class="text-center py-8 text-gray-400">
                                    <i class="fas fa-inbox text-3xl mb-2"></i>
                                    <p class="text-sm">Tidak ada pesanan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Siap Antar -->
                        <div>
                            <div class="bg-green-100 rounded-t-xl px-4 py-3">
                                <h3 class="font-bold text-gray-900">SIAP ANTAR</h3>
                                <p class="text-sm text-gray-600"><span id="ready-count">0</span> pesanan</p>
                            </div>
                            <div id="ready-orders" class="space-y-3 mt-3">
                                <div class="text-center py-8 text-gray-400">
                                    <i class="fas fa-inbox text-3xl mb-2"></i>
                                    <p class="text-sm">Tidak ada pesanan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PEMBAYARAN TAB -->
                <div id="content-pembayaran" class="h-full hidden p-6 overflow-y-auto">
                    <div class="max-w-4xl mx-auto">
                        <h3 class="text-xl font-bold mb-4">Pesanan Siap Bayar</h3>
                        <div id="payment-orders" class="space-y-4">
                            <div class="text-center py-12 text-gray-400">
                                <i class="fas fa-receipt text-4xl mb-3"></i>
                                <p>Tidak ada pesanan siap bayar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let cart = [];
        let selectedPayment = 'cash';

        // Tab switching
        function switchTab(tab) {
            // Hide all contents
            document.getElementById('content-input').classList.add('hidden');
            document.getElementById('content-dapur').classList.add('hidden');
            document.getElementById('content-pembayaran').classList.add('hidden');

            // Remove active class from all tabs
            document.getElementById('tab-input').classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
            document.getElementById('tab-dapur').classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
            document.getElementById('tab-pembayaran').classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');

            // Show selected content and activate tab
            document.getElementById('content-' + tab).classList.remove('hidden');
            const activeTab = document.getElementById('tab-' + tab);
            activeTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');

            // Load data if needed
            if (tab === 'dapur') {
                loadKitchenOrders();
            } else if (tab === 'pembayaran') {
                loadPaymentOrders();
            }
        }

        // Category switching
        function showCategory(categoryId) {
            // Hide all menu contents
            document.querySelectorAll('.menu-content').forEach(el => el.classList.add('hidden'));

            // Remove active class from all category tabs
            document.querySelectorAll('.category-tab').forEach(el => {
                el.classList.remove('bg-blue-600', 'text-white');
                el.classList.add('bg-gray-100', 'text-gray-700');
            });

            // Show selected category
            document.getElementById('menu-' + categoryId).classList.remove('hidden');

            // Activate selected tab
            const activeTab = document.getElementById('cat-' + categoryId);
            activeTab.classList.remove('bg-gray-100', 'text-gray-700');
            activeTab.classList.add('bg-blue-600', 'text-white');
        }

        // Payment method selection
        function selectPayment(method) {
            selectedPayment = method;

            document.querySelectorAll('.payment-method-btn').forEach(btn => {
                btn.classList.remove('border-blue-600', 'bg-blue-50', 'text-blue-600');
                btn.classList.add('border-gray-300', 'bg-white', 'text-gray-700');
            });

            const selectedBtn = document.getElementById('payment-' + method);
            selectedBtn.classList.remove('border-gray-300', 'bg-white', 'text-gray-700');
            selectedBtn.classList.add('border-blue-600', 'bg-blue-50', 'text-blue-600');
        }

        // Add to cart
        function addToCart(menuId, menuName, price) {
            const existingItem = cart.find(item => item.menu_id === menuId);

            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    menu_id: menuId,
                    name: menuName,
                    price: price,
                    quantity: 1
                });
            }

            renderCart();
        }

        // Remove from cart
        function removeFromCart(menuId) {
            cart = cart.filter(item => item.menu_id !== menuId);
            renderCart();
        }

        // Update quantity
        function updateQuantity(menuId, change) {
            const item = cart.find(item => item.menu_id === menuId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(menuId);
                } else {
                    renderCart();
                }
            }
        }

        // Render cart
        function renderCart() {
            const cartContainer = document.getElementById('cart-items');
            const saveBtn = document.getElementById('save-btn');

            if (cart.length === 0) {
                cartContainer.innerHTML = `
                    <div class="text-center py-12 text-gray-400">
                        <i class="fas fa-shopping-cart text-4xl mb-3"></i>
                        <p>Keranjang kosong</p>
                    </div>
                `;
                document.getElementById('cart-total').textContent = 'Rp 0';
                saveBtn.disabled = true;
                return;
            }

            let total = 0;
            let html = '';

            cart.forEach(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;

                html += `
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">${item.name}</h4>
                                <p class="text-sm text-gray-600">Rp ${item.price.toLocaleString('id-ID')}</p>
                            </div>
                            <button onclick="removeFromCart(${item.menu_id})" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <button onclick="updateQuantity(${item.menu_id}, -1)" class="w-8 h-8 bg-white border border-gray-300 rounded hover:bg-gray-100">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <span class="w-8 text-center font-semibold">${item.quantity}</span>
                                <button onclick="updateQuantity(${item.menu_id}, 1)" class="w-8 h-8 bg-white border border-gray-300 rounded hover:bg-gray-100">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                            <div class="font-bold text-blue-600">Rp ${subtotal.toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                `;
            });

            cartContainer.innerHTML = html;
            document.getElementById('cart-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
            saveBtn.disabled = false;
        }

        // Save order
        async function saveOrder() {
            if (cart.length === 0) {
                alert('Keranjang masih kosong!');
                return;
            }

            const saveBtn = document.getElementById('save-btn');
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';

            try {
                const response = await fetch('{{ route("pos.create-order") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        items: cart,
                        payment_method: selectedPayment,
                        notes: document.getElementById('order-notes').value
                    })
                });

                const data = await response.json();

                if (data.success) {
                    alert('✅ Pesanan berhasil disimpan!\n\nNomor Pesanan: #' + data.order.order_number);

                    // Reset cart
                    cart = [];
                    renderCart();
                    document.getElementById('order-notes').value = '';

                    // Switch to dapur tab
                    switchTab('dapur');
                } else {
                    alert('❌ Gagal menyimpan pesanan: ' + data.message);
                }
            } catch (error) {
                alert('❌ Terjadi kesalahan: ' + error.message);
            } finally {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fas fa-save mr-2"></i>SIMPAN & CETAK NOMOR PESANAN';
            }
        }

        // Load kitchen orders
        async function loadKitchenOrders() {
            try {
                const response = await fetch('{{ route("pos.get-orders") }}');
                const orders = await response.json();

                const pending = orders.filter(o => o.status === 'pending');
                const cooking = orders.filter(o => o.status === 'cooking');
                const ready = orders.filter(o => o.status === 'ready');

                renderKitchenOrders('pending', pending);
                renderKitchenOrders('cooking', cooking);
                renderKitchenOrders('ready', ready);

                // Update badges
                const totalOrders = pending.length + cooking.length;
                const badge = document.getElementById('dapur-badge');
                if (totalOrders > 0) {
                    badge.textContent = totalOrders;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            } catch (error) {
                console.error('Error loading orders:', error);
            }
        }

        function renderKitchenOrders(status, orders) {
            const container = document.getElementById(status + '-orders');
            const countEl = document.getElementById(status + '-count');

            countEl.textContent = orders.length;

            if (orders.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p class="text-sm">Tidak ada pesanan</p>
                    </div>
                `;
                return;
            }

            let html = '';
            orders.forEach(order => {
                const time = new Date(order.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

                html += `
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="flex justify-between items-start mb-3">
                            <div class="text-2xl font-bold text-gray-900">#${order.order_number}</div>
                            <div class="text-sm text-gray-500">${time}</div>
                        </div>
                        <div class="space-y-1 mb-3 text-sm">
                            ${order.items.map(item => `
                                <div>• ${item.menu_name} (${item.quantity}x)</div>
                            `).join('')}
                        </div>
                        <div class="font-bold text-blue-600 mb-3">Total: Rp ${parseInt(order.total_amount).toLocaleString('id-ID')}</div>
                        ${getOrderButtons(order.id, status)}
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function getOrderButtons(orderId, currentStatus) {
            if (currentStatus === 'pending') {
                return `<button onclick="updateOrderStatus(${orderId}, 'cooking')" class="w-full bg-yellow-500 text-white py-2 rounded hover:bg-yellow-600 font-semibold">Mulai Masak</button>`;
            } else if (currentStatus === 'cooking') {
                return `<button onclick="updateOrderStatus(${orderId}, 'ready')" class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600 font-semibold">Siap Antar</button>`;
            } else if (currentStatus === 'ready') {
                return `<button onclick="updateOrderStatus(${orderId}, 'completed')" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600 font-semibold">Selesai</button>`;
            }
        }

        async function updateOrderStatus(orderId, status) {
            try {
                const response = await fetch(`/pos/order/${orderId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status })
                });

                const data = await response.json();
                if (data.success) {
                    loadKitchenOrders();
                }
            } catch (error) {
                console.error('Error updating status:', error);
            }
        }

        // Load payment orders
        async function loadPaymentOrders() {
            try {
                const response = await fetch('{{ route("pos.get-orders") }}');
                const orders = await response.json();
                const readyOrders = orders.filter(o => o.status === 'ready');

                const container = document.getElementById('payment-orders');
                const badge = document.getElementById('payment-badge');

                if (readyOrders.length > 0) {
                    badge.textContent = readyOrders.length;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }

                if (readyOrders.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-12 text-gray-400">
                            <i class="fas fa-receipt text-4xl mb-3"></i>
                            <p>Tidak ada pesanan siap bayar</p>
                        </div>
                    `;
                    return;
                }

                let html = '';
                readyOrders.forEach(order => {
                    const time = new Date(order.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

                    html += `
                        <div class="bg-white border rounded-xl p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <div class="text-3xl font-bold text-gray-900">#${order.order_number}</div>
                                    <div class="text-sm text-gray-500">${time}</div>
                                </div>
                                <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">
                                    <i class="fas fa-${order.payment_method === 'cash' ? 'money-bill-wave' : 'qrcode'} mr-2"></i>
                                    ${order.payment_method.toUpperCase()}
                                </span>
                            </div>
                            <div class="space-y-2 mb-4">
                                ${order.items.map(item => `
                                    <div class="flex justify-between text-sm">
                                        <span>${item.menu_name} × ${item.quantity}</span>
                                        <span class="font-semibold">Rp ${parseInt(item.subtotal).toLocaleString('id-ID')}</span>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="flex justify-between items-center pt-4 border-t">
                                <div class="text-xl font-bold">Total: Rp ${parseInt(order.total_amount).toLocaleString('id-ID')}</div>
                                <button onclick="completePayment(${order.id})" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-bold">
                                    <i class="fas fa-check mr-2"></i>LUNAS
                                </button>
                            </div>
                        </div>
                    `;
                });

                container.innerHTML = html;
            } catch (error) {
                console.error('Error loading payment orders:', error);
            }
        }

        async function completePayment(orderId) {
            if (!confirm('Konfirmasi pembayaran telah diterima?')) return;

            try {
                const response = await fetch(`/pos/order/${orderId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: 'completed' })
                });

                const data = await response.json();
                if (data.success) {
                    alert('✅ Pembayaran berhasil dikonfirmasi!');
                    loadPaymentOrders();
                    loadKitchenOrders();
                }
            } catch (error) {
                console.error('Error completing payment:', error);
                alert('❌ Terjadi kesalahan');
            }
        }

        // Auto refresh kitchen orders every 10 seconds
        setInterval(() => {
            const activeTab = document.querySelector('[id^="tab-"][class*="border-blue-600"]').id;
            if (activeTab === 'tab-dapur') {
                loadKitchenOrders();
            } else if (activeTab === 'tab-pembayaran') {
                loadPaymentOrders();
            }
        }, 10000);

        // Initial load
        loadKitchenOrders();
    </script>
    @endpush
</x-app-layout>
