@extends('layouts.app')

@section('title', 'Menu - KHACE')

@section('content')
    <section class="menu-section" style="padding-top: calc(var(--navbar-height) + var(--space-12));">
        <div class="container" x-data="{
            activeCategory: 'all',
            searchQuery: '',
            items: {{ Js::from($items->map(fn ($item) => [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'category' => $item->category,
                'desc' => $item->description,
                'badge' => $item->badge,
                'image' => $item->image_url ?? $item->image_path,
            ])) }},

            get filteredItems() {
                return this.items.filter(item => {
                    const matchCategory = this.activeCategory === 'all' || item.category === this.activeCategory;
                    const matchSearch = this.searchQuery === '' || item.name.toLowerCase().includes(this.searchQuery.toLowerCase());
                    return matchCategory && matchSearch;
                });
            }
        }">
            <div class="menu-header fade-in">
                <h2>Menu <span class='text-green'>Kami</span></h2>
                <p>Eksplorasi ragam cita rasa yang kami siapkan khusus untuk Anda</p>
                <div class="menu-search">
                    <span class="menu-search-icon">🔍</span>
                    <input type="text" placeholder="Cari menu favorit..." x-model="searchQuery">
                </div>
            </div>

            <!-- Filter Pills -->
            <div class="menu-filters fade-in">
                <button class="menu-filter-pill" :class="activeCategory === 'all' && 'active'" @click="activeCategory = 'all'">Semua</button>
                <button class="menu-filter-pill" :class="activeCategory === 'kopi' && 'active'" @click="activeCategory = 'kopi'">☕ Kopi</button>
                <button class="menu-filter-pill" :class="activeCategory === 'non-kopi' && 'active'" @click="activeCategory = 'non-kopi'">🍵 Non-Kopi</button>
                <button class="menu-filter-pill" :class="activeCategory === 'makanan' && 'active'" @click="activeCategory = 'makanan'">🍽️ Makanan</button>
                <button class="menu-filter-pill" :class="activeCategory === 'dessert' && 'active'" @click="activeCategory = 'dessert'">🍰 Dessert</button>
            </div>

            <!-- Menu Grid -->
            <div class="menu-grid">
                <template x-for="item in filteredItems" :key="item.id">
                    <div class="menu-card fade-in">
                        <div class="menu-card-image">
                            <img :src="item.image" :alt="item.name" loading="lazy">
                            <div class="menu-card-badge" x-show="item.badge">
                                <span class="badge badge-green" x-text="item.badge"></span>
                            </div>
                        </div>
                        <div class="menu-card-body">
                            <div class="menu-card-category" x-text="item.category"></div>
                            <h4 class="menu-card-title" x-text="item.name"></h4>
                            <p class="menu-card-desc" x-text="item.desc"></p>
                            <div class="menu-card-footer">
                                <span class="menu-card-price">Rp <span x-text="new Intl.NumberFormat('id-ID').format(item.price)"></span></span>
                                <button class="menu-card-add"
                                    @click="$store.cart.add({ id: item.id, name: item.name, price: item.price })"
                                    aria-label="Tambah ke keranjang">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty state -->
            <div x-show="filteredItems.length === 0" class="text-center" style="padding: var(--space-16) 0; color: var(--color-text-muted);">
                <p style="font-size: var(--text-4xl); margin-bottom: var(--space-4);">🔍</p>
                <p>Menu tidak ditemukan. Coba kata kunci lain.</p>
            </div>
        </div>
    </section>
@endsection
