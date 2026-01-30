<x-guest-layout>
    <x-slot name="title">Register - SIAP Warmindo</x-slot>

    <div class="min-h-screen flex">
        <!-- Left Side - Image/Info -->
        <div class="hidden lg:block lg:w-1/2 bg-gradient-to-br from-blue-600 to-blue-800 relative">
            <div class="absolute inset-0 flex items-center justify-center p-12">
                <div class="text-white text-center">
                    <i class="fas fa-rocket text-8xl mb-8 opacity-80"></i>
                    <h2 class="text-4xl font-bold mb-4">Mulai Gratis 3 Hari!</h2>
                    <p class="text-xl text-blue-100 mb-8">Tidak perlu kartu kredit. Akses penuh ke semua fitur.</p>
                    <ul class="text-left space-y-4 max-w-md mx-auto">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-2xl mr-3 text-green-400"></i>
                            <div>
                                <div class="font-semibold">Setup Instant</div>
                                <div class="text-blue-200 text-sm">Mulai dalam 5 menit</div>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-2xl mr-3 text-green-400"></i>
                            <div>
                                <div class="font-semibold">Support 24/7</div>
                                <div class="text-blue-200 text-sm">Tim kami siap membantu</div>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-2xl mr-3 text-green-400"></i>
                            <div>
                                <div class="font-semibold">Batal Kapan Saja</div>
                                <div class="text-blue-200 text-sm">Tanpa biaya tersembunyi</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-md w-full space-y-8 py-12">
                <!-- Logo & Title -->
                <div class="text-center">
                    <a href="{{ route('landing') }}" class="inline-block">
                        <h1 class="text-4xl font-bold text-blue-600">SIAP Warmindo</h1>
                    </a>
                    <h2 class="mt-6 text-3xl font-bold text-gray-900">Create Account</h2>
                    <p class="mt-2 text-gray-600">Join SIAP Warmindo today</p>
                </div>

                <!-- Register Form -->
                <form class="mt-8 space-y-5" method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-gray-400"></i>Full Name
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name') }}"
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                            placeholder="Enter your full name">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-at mr-2 text-gray-400"></i>Username
                        </label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            required
                            value="{{ old('username') }}"
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('username') border-red-500 @enderror"
                            placeholder="Choose a unique username">
                        @error('username')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-gray-400"></i>Email Address
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            required
                            value="{{ old('email') }}"
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                            placeholder="Enter your email">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-gray-400"></i>Phone Number (WhatsApp)
                        </label>
                        <input
                            id="phone"
                            name="phone"
                            type="text"
                            value="{{ old('phone') }}"
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                            placeholder="08xxxxxxxxxx">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Warmindo Name -->
                    <div>
                        <label for="warmindo_name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-store mr-2 text-gray-400"></i>Warmindo Name
                        </label>
                        <input
                            id="warmindo_name"
                            name="warmindo_name"
                            type="text"
                            value="{{ old('warmindo_name') }}"
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., Warmindo Pak Budi">
                    </div>

                    <!-- Warmindo Location -->
                    <div>
                        <label for="warmindo_location" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>Location
                        </label>
                        <input
                            id="warmindo_location"
                            name="warmindo_location"
                            type="text"
                            value="{{ old('warmindo_location') }}"
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Kota/Kabupaten">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-gray-400"></i>Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                            placeholder="Create a strong password">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Must be at least 8 characters long</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-gray-400"></i>Confirm Password
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Re-enter your password">
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button
                            type="submit"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                            Create Account
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center">
                        <p class="text-sm text-gray-600">
                            Already have an account?
                            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">
                                Sign In Here
                            </a>
                        </p>
                    </div>

                    <!-- Terms -->
                    <p class="text-xs text-center text-gray-500 mt-4">
                        By creating an account, you agree to our Terms & Conditions. Your data is safe and will not be shared.
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
