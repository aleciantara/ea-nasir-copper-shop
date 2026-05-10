<template>
    <RouterLink
        :to="{ name: 'product', params: { slug: product.slug } }"
        class="group relative flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-md shadow-stone-900/5 transition hover:border-copper-300 hover:shadow-lg hover:shadow-copper-900/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
        :aria-labelledby="titleId"
    >
        <div class="relative aspect-square overflow-hidden bg-stone-100">
            <img
                :src="product.image_url || fallbackImg"
                :alt="product.name"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
            />
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-stone-900/55 via-transparent to-transparent opacity-90 transition group-hover:opacity-100"
            />
            <span
                v-if="product.featured"
                class="absolute left-3 top-3 rounded-full bg-copper-600 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-white shadow-md"
            >
                Featured
            </span>
        </div>
        <div class="flex flex-1 flex-col p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-copper-800">{{ product.category?.name }}</p>
            <h2 :id="titleId" class="mt-1 font-semibold leading-snug text-stone-900 group-hover:text-copper-950">
                {{ product.name }}
            </h2>
            <p v-if="product.copper_grade" class="mt-2 text-xs text-stone-500">{{ product.copper_grade }} · {{ weightLabel }}</p>
            <div class="mt-auto flex items-end justify-between pt-4">
                <p class="text-lg font-semibold tabular-nums text-stone-900">{{ product.price_formatted }}</p>
                <span
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-stone-200 bg-copper-50 text-stone-600 transition group-hover:border-copper-400 group-hover:bg-copper-600 group-hover:text-white"
                    aria-hidden="true"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            </div>
        </div>
    </RouterLink>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const titleId = `p-${props.product.id}-title`;
const fallbackImg =
    'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=800&q=80';

const weightLabel = computed(() => {
    const g = props.product.weight_gram;
    if (!g) {
        return '';
    }
    if (g >= 1000) {
        return `${(g / 1000).toFixed(1)} kg`;
    }
    return `${g} g`;
});
</script>
