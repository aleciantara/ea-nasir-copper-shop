<template>
    <div>
        <HeroHome />

        <CategoryStrip v-if="categories.length" :categories="categories" />

        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-copper-800">Featured</h2>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-stone-900">Goods worth writing home about.</p>
                </div>
                <RouterLink
                    class="inline-flex items-center gap-2 text-sm font-semibold text-copper-800 hover:text-copper-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
                    :to="{ name: 'shop', query: { sort: 'newest' } }"
                >
                    Shop everything <span aria-hidden="true">→</span>
                </RouterLink>
            </div>

            <div v-if="loadingFeatured" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="n in 4" :key="n" class="aspect-[3/4] animate-pulse rounded-2xl bg-stone-200/90" />
            </div>
            <div v-else-if="featuredError" class="mt-10 rounded-2xl border border-red-200 bg-red-50 px-6 py-8 text-center text-sm text-red-800">
                {{ featuredError }}
            </div>
            <div v-else class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ProductCard v-for="p in featured" :key="p.id" :product="p" />
            </div>
        </section>

        <TabletTestimonials />

        <StorySection />
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import CategoryStrip from '../components/shop/CategoryStrip.vue';
import HeroHome from '../components/shop/HeroHome.vue';
import ProductCard from '../components/shop/ProductCard.vue';
import StorySection from '../components/shop/StorySection.vue';
import TabletTestimonials from '../components/shop/TabletTestimonials.vue';
import { fetchCategories, fetchProducts } from '../api/shop';

const categories = ref([]);
const featured = ref([]);
const loadingFeatured = ref(true);
const featuredError = ref('');

async function loadCategories() {
    try {
        const { data } = await fetchCategories();
        categories.value = data.data ?? [];
    } catch {
        categories.value = [];
    }
}

async function loadFeatured() {
    loadingFeatured.value = true;
    featuredError.value = '';
    try {
        const { data } = await fetchProducts({ featured: 1, per_page: 8, sort: 'newest' });
        featured.value = data.data ?? [];
    } catch (e) {
        featuredError.value = 'Could not load featured products. Please try again shortly.';
        featured.value = [];
    } finally {
        loadingFeatured.value = false;
    }
}

onMounted(async () => {
    await Promise.all([loadCategories(), loadFeatured()]);
});
</script>
