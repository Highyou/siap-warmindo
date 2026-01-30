<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="header">Dashboard</x-slot>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Today Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Pesanan Hari Ini</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $todayOrders }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-green-600 font-semibold">+8.5%</span>
                <span class="text-gray-500 ml-2">dari kemarin</span>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Pesanan Pending</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $pendingOrders }}</h3>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-yellow-600 font-semibold">{{ $pendingOrders }} pending</span>
                <span class="text-gray-500 ml-2">perlu diproses</span>
            </div>
        </div>

        <!-- Completed Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Pesanan Selesai</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $completedOrders }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-green-600 font-semibold">+16.9%</span>
                <span class="text-gray-500 ml-2">dari kemarin</span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Pendapatan Hari Ini</p>
                    <h3 class="text-3xl font-bold text-gray-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-wallet text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-green-600 font-semibold">+12.3%</span>
                <span class="text-gray-500 ml-2">dari kemarin</span>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Recent Orders</h3>
                <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">
                    View all <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            @if($recentOrders->count() > 0)
                <div class="space-y-4">
                    @foreach($recentOrders as $order)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-receipt text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">#{{ $order->order_number }}</h4>
                                    <p class="text-sm text-gray-500">
                                        {{ $order->items->count() }} items •
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                    @if($order->status === 'completed') bg-green-100 text-green-800
                                    @elseif($order->status === 'cooking') bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'ready') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500">Belum ada pesanan hari ini</p>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('pos.index') }}" class="flex items-center space-x-3 p-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-plus text-xl"></i>
                    </div>
                    <span class="font-semibold">New Order</span>
                </a>

                <a href="{{ route('orders.index') }}" class="flex items-center space-x-3 p-4 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <i class="fas fa-history"></i>
                    </div>
                    <span class="font-semibold">View History</span>
                </a>

                <a href="{{ route('menus.index') }}" class="flex items-center space-x-3 p-4 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <span class="font-semibold">Manage Menu</span>
                </a>

                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 p-4 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="font-semibold">Edit Profile</span>
                </a>
            </div>

            <!-- Subscription Info -->
            @if(auth()->user()->isInTrial())
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-crown text-yellow-600 text-xl mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-yellow-900 mb-1">Trial Period</h4>
                            <p class="text-sm text-yellow-700 mb-2">
                                Trial Anda berakhir dalam {{ now()->diffInDays(auth()->user()->subscriptions()->first()->trial_ends_at) }} hari
                            </p>
                            <a href="{{ route('subscription.index') }}" class="text-sm text-yellow-800 font-semibold hover:underline">
                                Upgrade sekarang <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
