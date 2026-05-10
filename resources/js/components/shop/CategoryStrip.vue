<template>
    <section class="border-y border-stone-200 bg-white/80">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-copper-800">Shop by trade</h2>
                    <p class="mt-2 max-w-xl text-lg font-medium text-stone-900">Categories an Ur copper buyer might actually ask for.</p>
                </div>
                <RouterLink
                    class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-copper-800 transition hover:text-copper-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
                    :to="{ name: 'shop' }"
                >
                    View all
                    <span aria-hidden="true">→</span>
                </RouterLink>
            </div>
            <div class="mt-8 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-6 sm:overflow-visible">
                <RouterLink
                    v-for="cat in categories"
                    :key="cat.id"
                    :to="{ name: 'shop', query: { category: cat.slug } }"
                    class="group relative min-h-[11rem] w-[78vw] shrink-0 snap-start overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-md shadow-stone-900/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500 sm:min-h-0 sm:w-auto"
                >
                    <img
                        v-if="cat.image_url"
                        :src="cat.image_url"
                        :alt="cat.name"
                        loading="lazy"
                        class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/75 via-stone-900/35 to-transparent" />
                    <div class="relative flex h-full min-h-[11rem] flex-col justify-end p-5">
                        <p class="text-xs font-medium uppercase tracking-wider text-amber-100/95">{{ cat.products_count }} pieces</p>
                        <p class="mt-1 text-lg font-semibold text-white drop-shadow-sm">{{ cat.name }}</p>
                    </div>
                </RouterLink>
            </div>
        </div>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';

defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});
</script>
