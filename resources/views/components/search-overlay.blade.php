<div
    x-data="{
        open: false,
        searchTerm: '',
        selectedCategory: '',
        selectedType: 'all', // 'news', 'gallery', 'all'
        tagsInput: '',
        sortBy: 'latest', // 'latest', 'oldest'
        dateRange: '', // YYYY-MM-DD
        results: [],
        loading: false,
        categories: [],
        
        init() {
            this.$watch('open', (value) => {
                if (value) {
                    document.body.classList.add('overflow-hidden');
                    this.fetchCategories();
                } else {
                    document.body.classList.remove('overflow-hidden');
                }
            });
        },

        fetchCategories() {
            fetch('/api/categories')
                .then(response => response.json())
                .then(data => {
                    this.categories = data;
                })
                .catch(error => {
                    console.error('Gagal mengambil kategori:', error);
                });
        },

        performSearch() {
            this.loading = true;
            this.results = []; // Bersihkan hasil sebelumnya

            const params = new URLSearchParams();
            if (this.searchTerm) params.append('query', this.searchTerm);
            if (this.selectedCategory) params.append('category', this.selectedCategory);
            if (this.tagsInput) params.append('tags', this.tagsInput);
            if (this.sortBy) params.append('sort_by', this.sortBy);
            if (this.selectedType && this.selectedType !== 'all') params.append('type', this.selectedType);
            // dateRange akan lebih kompleks, untuk sekarang kita lewati atau gunakan input sederhana.
            // if (this.dateRange) params.append('date_range', this.dateRange);

            fetch(`/api/search?${params.toString()}`)
                .then(response => response.json())
                .then(data => {
                    this.results = data.data;
                })
                .catch(error => {
                    console.error('Gagal melakukan pencarian:', error);
                    this.results = [{
                        title: 'Kesalahan',
                        description: 'Gagal memuat hasil pencarian. Silakan coba lagi.',
                        type: 'error'
                    }];
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        closeAndNavigate(link) {
            this.open = false;
            window.location.href = link;
        }
    }"
    x-show="open"
    x-on:open-search-overlay.window="open = true"
    x-on:keydown.escape.window="open = false"
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
>
    <div class="flex items-center justify-center min-h-screen">
        <div x-on:click="open = false" class="fixed inset-0 bg-black opacity-75"></div>

        <div class="relative bg-white w-full max-w-4xl mx-auto p-8 rounded-lg shadow-lg"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 transform scale-90"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-90"
        >
            <button x-on:click="open = false" class="absolute top-4 right-4 text-gray-600 hover:text-gray-900 text-2xl">
                &times;
            </button>

            <h2 class="text-3xl font-bold mb-6 text-center">Pencarian</h2>

            <div class="mb-6">
                <input type="text"
                       x-model="searchTerm"
                       x-on:input.debounce.300ms="performSearch()"
                       placeholder="Cari berita, galeri..."
                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-p300 text-lg">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div>
                    <label for="category-filter" class="block text-sm font-medium text-gray-700">Kategori</label>
                    <select id="category-filter"
                            x-model="selectedCategory"
                            x-on:change="performSearch()"
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-p300">
                        <option value="">Semua Kategori</option>
                        <template x-for="category in categories" :key="category.id">
                            <option :value="category.id" x-text="category.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label for="type-filter" class="block text-sm font-medium text-gray-700">Tipe</label>
                    <select id="type-filter"
                            x-model="selectedType"
                            x-on:change="performSearch()"
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-p300">
                        <option value="all">Semua Tipe</option>
                        <option value="news">Berita</option>
                        <option value="gallery">Galeri</option>
                    </select>
                </div>
                <div>
                    <label for="tag-filter" class="block text-sm font-medium text-gray-700">Tag</label>
                    <input type="text" id="tag-filter" x-model="tagsInput" x-on:input.debounce.300ms="performSearch()" placeholder="Masukkan tag (pisahkan dengan koma)"
                           class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-p300">
                </div>
                <div>
                    <label for="sort-by" class="block text-sm font-medium text-gray-700">Urutkan Berdasarkan</label>
                    <select id="sort-by"
                            x-model="sortBy"
                            x-on:change="performSearch()"
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-p300">
                        <option value="latest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                    </select>
                </div>
            </div>

            <div class="text-center">
                <button x-on:click="performSearch()"
                        :disabled="loading"
                        class="px-6 py-3 bg-p200 text-white font-semibold rounded-lg hover:bg-p300 focus:outline-none focus:ring-2 focus:ring-p300 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!loading">Cari</span>
                    <span x-show="loading">Mencari...</span>
                </button>
            </div>

            <div class="mt-8 border-t pt-6">
                <h3 class="text-xl font-semibold mb-4">Hasil</h3>
                <div class="space-y-4">
                    <p x-show="!loading && results.length === 0" class="text-gray-500">Tidak ada hasil ditemukan. Coba pencarian lain.</p>
                    <p x-show="loading" class="text-gray-500">Memuat hasil...</p>

                    <template x-for="item in results" :key="item.id + item.type">
                        <a :href="item.link" x-on:click.prevent="closeAndNavigate(item.link)"
                           class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-150 ease-in-out">
                            <img x-show="item.image" :src="item.image" alt="Thumbnail" class="w-20 h-20 object-cover rounded-md flex-shrink-0">
                            <div class="flex-grow">
                                <h4 class="text-lg font-semibold text-gray-900" x-text="item.title"></h4>
                                <p class="text-sm text-gray-600 line-clamp-2" x-text="item.description"></p>
                                <div class="flex items-center text-xs text-gray-500 mt-1">
                                    <span x-text="item.type === 'news' ? 'Berita' : (item.type === 'gallery' ? 'Galeri' : item.type.charAt(0).toUpperCase() + item.type.slice(1))"></span>
                                    <span class="mx-1">•</span>
                                    <span x-text="item.category"></span>
                                    <span class="mx-1">•</span>
                                    <span x-text="item.date"></span>
                                </div>
                            </div>
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>