<x-app-layout>
    <x-slot name="title">Detail Pesanan #{{ $order->order_number }}</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-700 mb-2 inline-block">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Riwayat
                </a>
                <h2 class="text-2xl font-bold">Detail Pesanan #{{ $order->order_number }}</h2>
            </div>
            @php
                $statusColors = [
                    'pending' => 'bg-gray-100 text-gray-800',
                    'cooking' => 'bg-yellow-100 text-yellow-800',
                    'ready' => 'bg-blue-100 text-blue-800',
                    'completed' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                ];
            @endphp
            <span class="px-6 py-3 rounded-lg text-lg font-bold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Order Info -->
        <div class="bg-white rounded-xl shadow-sm p-8">
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pesanan</h3>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Nomor Pesanan:</dt>
                            <dd class="font-semibold text-gray-900">#{{ $order->order_number }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Tanggal:</dt>
                            <dd class="font-semibold text-gray-900">{{ $order->created_at->format('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Waktu:</dt>
                            <dd class="font-semibold text-gray-900">{{ $order->created_at->format('H:i:s') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Metode Pembayaran:</dt>
                            <dd class="font-semibold text-gray-900">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $order->payment_method === 'cash' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    <i class="fas fa-{{ $order->payment_method === 'cash' ? 'money-bill-wave' : 'qrcode' }} mr-1"></i>
                                    {{ strtoupper($order->payment_method) }}
                                </span>
                            </dd>
                        </div>
                        @if($order->completed_at)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Selesai pada:</dt>
                                <dd class="font-semibold text-gray-900">{{ $order->completed_at->format('d M Y, H:i') }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Status Timeline</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 rounded-full {{ in_array($order->status, ['pending', 'cooking', 'ready', 'completed']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Pesanan Dibuat</div>
                                <div class="text-sm text-gray-500">{{ $order->created_at->format('H:i') }}</div>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 rounded-full {{ in_array($order->status, ['cooking', 'ready', 'completed']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ in_array($order->status, ['cooking', 'ready', 'completed']) ? 'check' : 'clock' }} text-white text-xs"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Sedang Dimasak</div>
                                @if(in_array($order->status, ['cooking', 'ready', 'completed']))
                                    <div class="text-sm text-gray-500">Diproses</div>
                                @else
                                    <div class="text-sm text-gray-400">Menunggu</div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 rounded-full {{ in_array($order->status, ['ready', 'completed']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ in_array($order->status, ['ready', 'completed']) ? 'check' : 'clock' }} text-white text-xs"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Siap Diantar</div>
                                @if(in_array($order->status, ['ready', 'completed']))
                                    <div class="text-sm text-gray-500">Siap</div>
                                @else
                                    <div class="text-sm text-gray-400">Menunggu</div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 rounded-full {{ $order->status === 'completed' ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ $order->status === 'completed' ? 'check' : 'clock' }} text-white text-xs"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Selesai</div>
                                @if($order->status === 'completed')
                                    <div class="text-sm text-gray-500">{{ $order->completed_at->format('H:i') }}</div>
                                @else
                                    <div class="text-sm text-gray-400">Menunggu</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($order->notes)
                <div class="mt-6 pt-6 border-t">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Catatan:</h3>
                    <p class="text-gray-600 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <i class="fas fa-sticky-note text-yellow-600 mr-2"></i>
                        {{ $order->notes }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-sm p-8">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Detail Pesanan</h3>

            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg flex items-center justify-center">
                                @if($item->menu && $item->menu->image)
                                    <img src="{{ Storage::url($item->menu->image) }}" alt="{{ $item->menu_name }}" class="w-full h-full object-cover rounded-lg">
                                @else
                                    <i class="fas fa-utensils text-blue-400 text-2xl"></i>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $item->menu_name }}</h4>
                                <p class="text-sm text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Total -->
            <div class="mt-6 pt-6 border-t">
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold text-gray-900">Total Pembayaran:</span>
                    <span class="text-3xl font-bold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Print Button -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Cetak Struk</h3>
                    <p class="text-sm text-gray-600">Download atau cetak struk pesanan ini</p>
                </div>
                <button
                    onclick="window.print()"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                    <i class="fas fa-print mr-2"></i>Print Struk
                </button>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .print-area, .print-area * {
                visibility: visible;
            }
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
    @endpush
</x-app-layout>
