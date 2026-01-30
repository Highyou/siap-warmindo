<x-app-layout>
    <x-slot name="title">Subscription</x-slot>
    <x-slot name="header">Subscription</x-slot>

    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Current Subscription -->
        @if($subscription)
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-xl shadow-lg p-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold mb-2">{{ $subscription->plan->name }}</h2>
                        <p class="text-blue-100 mb-4">
                            @if($subscription->status === 'trial')
                                Trial berakhir: {{ $subscription->trial_ends_at->format('d M Y') }}
                                ({{ now()->diffInDays($subscription->trial_ends_at) }} hari lagi)
                            @elseif($subscription->status === 'active')
                                Aktif hingga: {{ $subscription->ends_at->format('d M Y') }}
                            @endif
                        </p>
                        <span class="inline-block px-4 py-2 bg-white bg-opacity-20 rounded-lg font-semibold">
                            <i class="fas fa-crown mr-2"></i>
                            Status: {{ ucfirst($subscription->status) }}
                        </span>
                    </div>
                    <div class="text-right">
                        @if($subscription->plan->price > 0)
                            <div class="text-5xl font-bold">Rp {{ number_format($subscription->plan->price, 0, ',', '.') }}</div>
                            <div class="text-blue-100">/bulan</div>
                        @else
                            <div class="text-5xl font-bold">Free</div>
                            <div class="text-blue-100">Trial 3 Hari</div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Available Plans -->
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Paket yang Tersedia</h3>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($plans as $plan)
                    <div class="bg-white border-2 {{ $plan->slug === 'pro' ? 'border-blue-600 shadow-xl' : 'border-gray-200' }} rounded-xl p-8 relative">
                        @if($plan->slug === 'pro')
                            <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                                <span class="bg-blue-600 text-white px-4 py-1 rounded-full text-sm font-semibold">
                                    <i class="fas fa-star mr-1"></i> Paling Populer
                                </span>
                            </div>
                        @endif

                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>

                        <div class="mb-6">
                            @if($plan->price == 0)
                                <div class="text-4xl font-bold text-gray-900">Gratis</div>
                                <div class="text-gray-600">3 Hari Trial</div>
                            @else
                                <div class="text-4xl font-bold text-gray-900">Rp {{ number_format($plan->price, 0, ',', '.') }}</div>
                                <div class="text-gray-600">/bulan</div>
                                <div class="text-sm text-gray-500 line-through">Harga normal: Rp 399.000</div>
                                <div class="text-red-600 font-semibold">Diskon 50%!</div>
                            @endif
                        </div>

                        <ul class="space-y-3 mb-8">
                            @foreach($plan->features as $feature)
                                <li class="flex items-start">
                                    <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                                    <span class="text-gray-700">{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if($subscription && $subscription->plan_id === $plan->id)
                            <button disabled class="w-full bg-gray-300 text-gray-600 py-3 rounded-lg font-semibold cursor-not-allowed">
                                <i class="fas fa-check mr-2"></i>Paket Aktif
                            </button>
                        @else
                            <form action="{{ route('subscription.checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <button
                                    type="submit"
                                    class="w-full {{ $plan->slug === 'pro' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-600 hover:bg-gray-700' }} text-white py-3 rounded-lg font-semibold">
                                    @if($plan->price == 0)
                                        Aktifkan Trial Gratis
                                    @else
                                        Upgrade ke {{ $plan->name }}
                                    @endif
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Features Comparison -->
        <div class="bg-white rounded-xl shadow-sm p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Perbandingan Fitur</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-4 px-6 font-semibold text-gray-900">Fitur</th>
                            @foreach($plans as $plan)
                                <th class="text-center py-4 px-6 font-semibold text-gray-900">{{ $plan->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr>
                            <td class="py-4 px-6 text-gray-700">Unlimited Pesanan</td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 text-gray-700">Cetak Label</td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 text-gray-700">Dashboard Real-time</td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-times text-gray-300 text-xl"></i></td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 text-gray-700">Laporan Bulanan</td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-times text-gray-300 text-xl"></i></td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 text-gray-700">Multi User</td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-times text-gray-300 text-xl"></i></td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 text-gray-700">Support 24/7</td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-times text-gray-300 text-xl"></i></td>
                            <td class="py-4 px-6 text-center"><i class="fas fa-check text-green-600 text-xl"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
