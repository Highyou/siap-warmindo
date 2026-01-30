<x-guest-layout>
    <x-slot name="title">SIAP Warmindo - Solusi Anti Salah Antar & Lupa Pesanan</x-slot>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-blue-600">SIAP Warmindo</h1>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl font-bold mb-6">SIAP Warmindo: Solusi Anti Salah Antar & Lupa Pesanan</h1>
                    <p class="text-xl mb-8 text-blue-100">Kurangi kesalahan pengantaran hingga 95% dengan sistem label otomatis. Hemat waktu, hemat bahan baku, tingkatkan kepuasan pelanggan.</p>
                    <div class="flex space-x-4">
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 inline-flex items-center">
                            COBA DEMO 3 HARI GRATIS
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                    <div class="mt-8 flex items-center space-x-6 text-sm">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>500+ Warmindo</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>15,000+ Pesanan</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>Hemat Rp 200rb/Bulan</span>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-2xl p-6">
                    <img src="https://cdn.discordapp.com/attachments/1462018085782552661/1466421711095201913/istockphoto-1365404980-612x612.jpg?ex=697caf24&is=697b5da4&hm=796d43802e93af8c05ec9e9b1d0d14ee24bb483076ecac55187fa49185c8f487" alt="Dashboard" class="rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Problems Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Masalah yang Sering Dialami Warmindo</h2>
                <p class="text-xl text-gray-600">Tanpa sistem yang baik, masalah kecil bisa jadi kerugian besar</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-red-50 p-8 rounded-xl">
                    <div class="text-red-600 text-4xl mb-4">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Salah Antar Pesanan</h3>
                    <p class="text-gray-600 mb-4">Pelanggan komplain karena menerima pesanan yang salah. Reputasi warung terancam.</p>
                    <div class="bg-red-600 text-white px-4 py-2 rounded-lg inline-block">
                        <span class="text-sm">Kerugian/Bulan</span>
                        <div class="text-2xl font-bold">Rp 450.000</div>
                    </div>
                </div>

                <div class="bg-yellow-50 p-8 rounded-xl">
                    <div class="text-yellow-600 text-4xl mb-4">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Lupa Pesanan</h3>
                    <p class="text-gray-600 mb-4">Pesanan tertinggal di dapur. Pelanggan menunggu lama, akhirnya batal pesan.</p>
                    <div class="bg-yellow-600 text-white px-4 py-2 rounded-lg inline-block">
                        <span class="text-sm">Kehilangan Omset/Bulan</span>
                        <div class="text-2xl font-bold">Rp 320.000</div>
                    </div>
                </div>

                <div class="bg-orange-50 p-8 rounded-xl">
                    <div class="text-orange-600 text-4xl mb-4">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Boros Bahan Baku</h3>
                    <p class="text-gray-600 mb-4">Kesalahan pencatatan membuat stok bahan tidak terkontrol. Pembelian berlebih atau kehabisan.</p>
                    <div class="bg-orange-600 text-white px-4 py-2 rounded-lg inline-block">
                        <span class="text-sm">Pemborosan/Bulan</span>
                        <div class="text-2xl font-bold">Rp 280.000</div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-8">
                <div class="text-5xl font-bold text-red-600">Total Kerugian: Rp 1.050.000/Bulan</div>
            </div>
        </div>
    </section>

    <!-- How it Works -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Cara Kerja SIAP Warmindo</h2>
                <p class="text-xl text-gray-600">4 langkah sederhana untuk operasional warmindo yang lebih efisien dan akurat</p>
            </div>
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
                    <h3 class="text-xl font-bold mb-3">Input Pesanan</h3>
                    <p class="text-gray-600">Catat pesanan pelanggan langsung di aplikasi. Pilih menu, tambahan, dan catatan khusus.</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
                    <h3 class="text-xl font-bold mb-3">Cetak Label</h3>
                    <p class="text-gray-600">Label otomatis tercetak dengan nomor unik, detail pesanan, dan barcode verifikasi.</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
                    <h3 class="text-xl font-bold mb-3">Tempel di Mangkok</h3>
                    <p class="text-gray-600">Tempelkan label di mangkok atau wadah. Setiap pesanan jelas teridentifikasi.</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">4</div>
                    <h3 class="text-xl font-bold mb-3">Antar Akurat</h3>
                    <p class="text-gray-600">Scan barcode sebelum diantar. Pastikan pesanan 100% sesuai dengan pemesan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-20 bg-white" id="pricing">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Harga yang Terjangkau</h2>
                <p class="text-xl text-gray-600">Investasi kecil untuk hasil yang luar biasa</p>
            </div>
            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                @foreach($plans as $plan)
                <div class="bg-white border-2 {{ $plan->slug === 'pro' ? 'border-blue-600 shadow-xl scale-105' : 'border-gray-200' }} rounded-2xl p-8 relative">
                    @if($plan->slug === 'pro')
                        <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-blue-600 text-white px-4 py-1 rounded-full text-sm font-semibold">
                                <i class="fas fa-star mr-1"></i> Paling Populer
                            </span>
                        </div>
                    @endif

                    <h3 class="text-2xl font-bold mb-2">{{ $plan->name }}</h3>
                    <div class="mb-6">
                        @if($plan->price == 0)
                            <div class="text-4xl font-bold">Gratis</div>
                            <div class="text-gray-600">3 Hari Trial</div>
                        @else
                            <div class="text-4xl font-bold">Rp {{ number_format($plan->price, 0, ',', '.') }}</div>
                            <div class="text-gray-600">/bulan</div>
                            <div class="text-sm text-gray-500 line-through">Harga normal: Rp 399.000</div>
                            <div class="text-red-600 font-semibold">Diskon 50%!</div>
                        @endif
                    </div>

                    <ul class="space-y-3 mb-8">
                        @foreach($plan->features as $feature)
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('register') }}" class="block w-full text-center {{ $plan->slug === 'pro' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-200 hover:bg-gray-300' }} text-{{ $plan->slug === 'pro' ? 'white' : 'gray-800' }} font-semibold py-3 rounded-lg">
                        Mulai Trial 3 Hari Gratis
                    </a>
                    <p class="text-xs text-center text-gray-500 mt-2">Tidak perlu kartu kredit • Batal kapan saja</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h2 class="text-4xl font-bold mb-6">Mulai Transformasi Warmindo Anda</h2>
            <p class="text-xl mb-8 text-blue-100">Dapatkan akses gratis selama 3 hari untuk mencoba semua fitur SIAP Warmindo</p>
            <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 inline-flex items-center text-lg">
                Daftar Sekarang - Gratis 3 Hari
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
            <p class="text-sm mt-4 text-blue-100">
                <i class="fas fa-lock mr-1"></i> Data Anda aman • Tanpa biaya tersembunyi • Aktivasi instan
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">SIAP Warmindo</h3>
                    <p class="text-gray-400">Solusi POS terpercaya untuk warmindo dan usaha kuliner di Indonesia.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Menu</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Solusi</a></li>
                        <li><a href="#" class="hover:text-white">Fitur</a></li>
                        <li><a href="#pricing" class="hover:text-white">Harga</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-phone mr-2"></i> +62 812 3456-789</li>
                        <li><i class="fas fa-envelope mr-2"></i> hello@siapwarmindo.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook text-2xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram text-2xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter text-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 SIAP Warmindo. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
</x-guest-layout>
