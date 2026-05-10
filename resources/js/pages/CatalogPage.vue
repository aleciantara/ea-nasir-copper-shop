<template>
    <div class="mx-auto max-w-7xl px-4 pb-20 pt-8 sm:px-6 lg:px-8 lg:pt-12">
        <nav class="text-sm text-stone-500" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-2">
                <li>
                    <RouterLink class="transition hover:text-copper-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500" to="/">Home</RouterLink>
                </li>
                <li aria-hidden="true">/</li>
                <li class="font-medium text-stone-800">Shop</li>
            </ol>
        </nav>

        <header class="mt-6 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">Shop copper</h1>
                <p class="mt-2 max-w-2xl text-stone-600">Filter by category, sort by price or name, and open any piece for details.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <label class="sr-only" for="catalog-sort">Sort</label>
                <select
                    id="catalog-sort"
                    v-model="sortLocal"
                    class="min-h-11 rounded-xl border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-900 shadow-sm focus:border-copper-400 focus:outline-none focus:ring-2 focus:ring-copper-300/60"
                    @change="applySort"
                >
                    <option value="newest">Newest</option>
                    <option value="price_asc">Price · Low to high</option>
                    <option value="price_desc">Price · High to low</option>
                    <option value="name">Name A–Z</option>
                </select>
            </div>
        </header>

        <div v-if="categories.length" class="mt-8 flex flex-wrap gap-2">
            <button
                type="button"
                class="min-h-10 rounded-full border px-4 text-sm font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-400"
                :class="
                    !activeCategory
                        ? 'border-copper-500 bg-copper-100 text-copper-950'
                        : 'border-stone-200 bg-white text-stone-700 hover:border-copper-300'
                "
                @click="setCategory(null)"
            >
                All
            </button>
            <button
                v-for="cat in categories"
                :key="cat.id"
                type="button"
                class="min-h-10 rounded-full border px-4 text-sm font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-400"
                :class="
                    activeCategory === cat.slug
                        ? 'border-copper-500 bg-copper-100 text-copper-950'
                        : 'border-stone-200 bg-white text-stone-700 hover:border-copper-300'
                "
                @click="setCategory(cat.slug)"
            >
                {{ cat.name }}
                <span class="ml-1 tabular-nums text-stone-500">({{ cat.products_count }})</span>
            </button>
        </div>

        <div v-if="loading" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <div v-for="n in 8" :key="n" class="aspect-[3/4] animate-pulse rounded-2xl bg-stone-200/90" />
        </div>
        <div v-else-if="errorMsg" class="mt-10 rounded-2xl border border-red-200 bg-red-50 px-6 py-10 text-center text-red-800">
            {{ errorMsg }}
        </div>
        <div v-else-if="!items.length" class="mt-16 rounded-3xl border border-dashed border-stone-300 bg-white px-8 py-16 text-center shadow-inner">
            <p class="text-lg font-medium text-stone-900">No matches yet</p>
            <p class="mt-2 text-sm text-stone-600">Try clearing filters or searching with a shorter phrase.</p>
            <button
                type="button"
                class="mt-6 inline-flex min-h-11 items-center justify-center rounded-xl bg-orange-600 px-6 text-sm font-semibold text-white shadow-lg shadow-orange-900/25 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"
                @click="clearFilters"
            >
                Reset filters
            </button>
        </div>
        <div v-else class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <ProductCard v-for="p in items" :key="p.id" :product="p" />
        </div>

        <nav v-if="meta && meta.last_page > 1" class="mt-12 flex flex-wrap items-center justify-center gap-2" aria-label="Pagination">
            <button
                type="button"
                class="min-h-11 min-w-11 rounded-xl border border-stone-200 bg-white px-3 text-sm font-medium text-stone-800 shadow-sm hover:bg-copper-50 disabled:cursor-not-allowed disabled:opacity-40"
                :disabled="meta.current_page <= 1"
                @click="goPage(meta.current_page - 1)"
            >
                Prev
            </button>
            <span class="px-4 text-sm text-stone-600">
                Page {{ meta.current_page }} / {{ meta.last_page }}
            </span>
            <button
                type="button"
                class="min-h-11 min-w-11 rounded-xl border border-stone-200 bg-white px-3 text-sm font-medium text-stone-800 shadow-sm hover:bg-copper-50 disabled:cursor-not-allowed disabled:opacity-40"
                :disabled="meta.current_page >= meta.last_page"
                @click="goPage(meta.current_page + 1)"
            >
                Next
            </button>
        </nav>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import ProductCard from '../components/shop/ProductCard.vue';
import { fetchCategories, fetchProducts } from '../api/shop';

const route = useRoute();
const router = useRouter();

const categories = ref([]);
const items = ref([]);
const meta = ref(null);
const loading = ref(true);
const errorMsg = ref('');
const sortLocal = ref('newest');

const activeCategory = computed(() => (typeof route.query.category === 'string' ? route.query.category : null));

function syncSortFromRoute() {
    const s = typeof route.query.sort === 'string' ? route.query.sort : 'newest';
    sortLocal.value = ['newest', 'price_asc', 'price_desc', 'name'].includes(s) ? s : 'newest';
}

async function loadCategories() {
    try {
        const { data } = await fetchCategories();
        categories.value = data.data ?? [];
    } catch {
        categories.value = [];
    }
}

async function loadProducts() {
    loading.value = true;
    errorMsg.value = '';
    try {
        const pageRaw = Number(route.query.page);
        const page = Number.isFinite(pageRaw) && pageRaw > 0 ? pageRaw : 1;

        const { data } = await fetchProducts({
            q: typeof route.query.q === 'string' ? route.query.q : undefined,
            category: activeCategory.value ?? undefined,
            sort: sortLocal.value,
            page,
            per_page: 12,
        });
        items.value = data.data ?? [];
        meta.value = data.meta ?? null;
    } catch {
        errorMsg.value = 'Unable to load products. Check your connection and try again.';
        items.value = [];
        meta.value = null;
    } finally {
        loading.value = false;
    }
}

function setCategory(slug) {
    const query = { ...route.query };
    if (slug) {
        query.category = slug;
    } else {
        delete query.category;
    }
    delete query.page;
    router.push({ name: 'shop', query });
}

function applySort() {
    const query = { ...route.query, sort: sortLocal.value };
    delete query.page;
    router.push({ name: 'shop', query });
}

function goPage(page) {
    router.push({ name: 'shop', query: { ...route.query, page } });
}

function clearFilters() {
    router.push({ name: 'shop' });
}

watch(
    () => route.fullPath,
    async () => {
        syncSortFromRoute();
        await loadProducts();
    },
    { immediate: true },
);

onMounted(async () => {
    await loadCategories();
});
</script>
