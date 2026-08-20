<template>
    <div class="mx-auto max-w-7xl px-4 pb-24 pt-8 sm:px-6 lg:px-8 lg:pt-12">
        <nav class="text-sm text-stone-500" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-2">
                <li>
                    <RouterLink class="hover:text-copper-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500" to="/">Home</RouterLink>
                </li>
                <li aria-hidden="true">/</li>
                <li>
                    <RouterLink class="hover:text-copper-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500" :to="{ name: 'shop' }">Shop</RouterLink>
                </li>
                <li aria-hidden="true">/</li>
                <li class="max-w-[12rem] truncate font-medium text-stone-800 sm:max-w-none">{{ product?.name ?? 'Product' }}</li>
            </ol>
        </nav>

        <div v-if="loading" class="mt-10 grid gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="aspect-square animate-pulse rounded-3xl bg-stone-200" />
            <div class="space-y-4">
                <div class="h-8 w-2/3 animate-pulse rounded-lg bg-stone-200" />
                <div class="h-6 w-1/3 animate-pulse rounded-lg bg-stone-200" />
                <div class="h-24 animate-pulse rounded-xl bg-stone-200" />
            </div>
        </div>
        <div v-else-if="errorMsg" class="mt-10 rounded-2xl border border-red-200 bg-red-50 px-6 py-10 text-center text-red-800">
            {{ errorMsg }}
            <div class="mt-6">
                <RouterLink class="font-semibold text-copper-800 underline hover:text-copper-950" :to="{ name: 'shop' }">Back to shop</RouterLink>
            </div>
        </div>
        <article v-else-if="product" class="mt-10 grid gap-10 lg:grid-cols-2 lg:items-start lg:gap-14">
            <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xl shadow-stone-900/10">
                <img :src="product.image_url" :alt="product.name" class="aspect-square w-full object-cover" loading="eager" />
            </div>
            <div>
                <p class="text-sm font-medium uppercase tracking-wider text-copper-800">{{ product.category?.name }}</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">{{ product.name }}</h1>
                <div class="mt-6">
                    <ShekelPrice :amount="product.price" size="lg" />
                    <p v-if="product.price_grains" class="mt-2 text-sm text-stone-500">
                        {{ product.price_grains }} barley grains by the temple weight
                    </p>
                </div>
                <dl class="mt-8 grid gap-4 border-y border-stone-200 py-8 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-stone-500">SKU</dt>
                        <dd class="mt-1 font-medium text-stone-900">{{ product.sku }}</dd>
                    </div>
                    <div>
                        <dt class="text-stone-500">Copper grade</dt>
                        <dd class="mt-1 font-medium text-stone-900">{{ product.copper_grade ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-stone-500">Weight</dt>
                        <dd class="mt-1 font-medium text-stone-900">{{ weightLabel }}</dd>
                    </div>
                    <div>
                        <dt class="text-stone-500">Stock</dt>
                        <dd class="mt-1 font-medium text-stone-900">{{ product.stock_qty > 0 ? `${product.stock_qty} available` : 'Made to order · ask us' }}</dd>
                    </div>
                </dl>
                <p class="leading-relaxed text-stone-600">{{ product.description }}</p>
                <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <button
                        type="button"
                        class="inline-flex min-h-12 flex-1 items-center justify-center rounded-2xl bg-orange-600 px-8 text-base font-semibold text-white shadow-lg shadow-orange-900/25 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700 disabled:cursor-not-allowed disabled:opacity-60"
                        disabled
                        aria-describedby="cart-note"
                    >
                        Add to cart
                    </button>
                    <RouterLink
                        class="inline-flex min-h-12 items-center justify-center rounded-2xl border border-stone-300 bg-white px-8 text-base font-semibold text-stone-900 shadow-sm transition hover:border-copper-400 hover:bg-copper-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
                        :to="{ name: 'shop', query: { category: product.category?.slug } }"
                    >
                        More in {{ product.category?.name }}
                    </RouterLink>
                </div>
                <p id="cart-note" class="mt-4 text-xs text-stone-500">
                    Shopping cart &amp; checkout arrive in the next development phase — browse and shortlist pieces for now.
                </p>
            </div>
        </article>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import ShekelPrice from '../components/shop/ShekelPrice.vue';
import { fetchProduct } from '../api/shop';

const route = useRoute();
const product = ref(null);
const loading = ref(true);
const errorMsg = ref('');

const weightLabel = computed(() => {
    const g = product.value?.weight_gram;
    if (!g) {
        return '—';
    }
    return g >= 1000 ? `${(g / 1000).toFixed(2)} kg` : `${g} g`;
});

async function load() {
    loading.value = true;
    errorMsg.value = '';
    product.value = null;
    try {
        const slug = route.params.slug;
        if (!slug || typeof slug !== 'string') {
            errorMsg.value = 'Invalid product.';
            return;
        }
        const { data } = await fetchProduct(slug);
        product.value = data.data;
    } catch {
        errorMsg.value = 'This product could not be found.';
    } finally {
        loading.value = false;
    }
}

watch(() => route.params.slug, load);

onMounted(load);
</script>
