<x-app-layout>
    <x-slot name="title">Menu Management</x-slot>
    <x-slot name="header">Menu Management</x-slot>

    <div class="space-y-6">
        <!-- Header Actions -->
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Daftar Menu</h3>
                <p class="text-sm text-gray-600">Kelola menu warmindo Anda</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="openCategoryModal()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 font-semibold">
                    <i class="fas fa-folder-plus mr-2"></i>Kelola Kategori
                </button>
                <a href="{{ route('menus.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                    <i class="fas fa-plus mr-2"></i>Tambah Menu
                </a>
            </div>
        </div>

        <!-- Menu Grid -->
        @if($menus->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($menus as $menu)
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                        <!-- Image -->
                        <div class="h-48 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                            @if($menu->image)
                                <img src="{{ Storage::url($menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-utensils text-6xl text-blue-300"></i>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex-1">
                                    <span class="inline-block px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full mb-2">
                                        {{ $menu->category->name }}
                                    </span>
                                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $menu->name }}</h3>
                                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="flex flex-col space-y-2">
                                    @if($menu->is_available)
                                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded">Tersedia</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded">Habis</span>
                                    @endif
                                </div>
                            </div>

                            @if($menu->description)
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $menu->description }}</p>
                            @endif

                            <!-- Actions -->
                            <div class="flex items-center space-x-2 pt-4 border-t">
                                <a href="{{ route('menus.edit', $menu) }}" class="flex-1 text-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 font-semibold text-sm">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 font-semibold text-sm">
                                        <i class="fas fa-trash mr-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <i class="fas fa-utensils text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Menu</h3>
                <p class="text-gray-600 mb-6">Mulai tambahkan menu pertama Anda</p>
                <a href="{{ route('menus.create') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                    <i class="fas fa-plus mr-2"></i>Tambah Menu Pertama
                </a>
            </div>
        @endif
    </div>

    <!-- Category Modal -->
    <div id="categoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Kelola Kategori</h3>
                <button onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <div class="p-6">
                <!-- Add Category Form -->
                <form action="{{ route('categories.store') }}" method="POST" class="mb-6">
                    @csrf
                    <div class="flex space-x-3">
                        <input
                            type="text"
                            name="name"
                            placeholder="Nama kategori baru..."
                            required
                            class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold whitespace-nowrap">
                            <i class="fas fa-plus mr-2"></i>Tambah
                        </button>
                    </div>
                </form>

                <!-- Categories List -->
                <div class="space-y-3">
                    @php
                        $categories = \App\Models\Category::where('user_id', auth()->id())->withCount('menus')->orderBy('order')->get();
                    @endphp

                    @forelse($categories as $category)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-grip-vertical text-gray-400"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $category->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $category->menus_count }} menu</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button onclick="editCategory({{ $category->id }}, '{{ $category->name }}')" class="text-blue-600 hover:text-blue-700 px-3 py-1">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 px-3 py-1">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-4">Belum ada kategori</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div id="editCategoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full">
            <div class="border-b px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Edit Kategori</h3>
                <button onclick="closeEditCategoryModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="editCategoryForm" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
                    <input
                        type="text"
                        id="editCategoryName"
                        name="name"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openCategoryModal() {
            document.getElementById('categoryModal').classList.remove('hidden');
        }

        function closeCategoryModal() {
            document.getElementById('categoryModal').classList.add('hidden');
        }

        function editCategory(id, name) {
            document.getElementById('editCategoryForm').action = '/categories/' + id;
            document.getElementById('editCategoryName').value = name;
            document.getElementById('editCategoryModal').classList.remove('hidden');
        }

        function closeEditCategoryModal() {
            document.getElementById('editCategoryModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('categoryModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeCategoryModal();
        });

        document.getElementById('editCategoryModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeEditCategoryModal();
        });
    </script>
    @endpush
</x-app-layout>
