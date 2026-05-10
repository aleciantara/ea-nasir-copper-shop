<template>
    <section id="craft" class="scroll-mt-24 bg-copper-50 py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-16">
                <div class="relative overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xl shadow-stone-900/10">
                    <img
                        src="/images/catalog/vessel-cauldron.svg"
                        alt="Copper vessels and metalwork"
                        loading="lazy"
                        class="aspect-[4/3] w-full object-cover"
                    />
                    <div class="absolute inset-0 bg-gradient-to-tr from-stone-900/25 to-transparent" />
                    <p class="absolute bottom-6 left-6 max-w-xs text-sm font-medium text-white drop-shadow-md">
                        Every lot weighed and sight-checked — we prefer praise tablets to complaint tablets.
                    </p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-copper-800">The house</h2>
                    <p class="mt-4 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">Old Babylonian copper, modern storefront.</p>
                    <p class="mt-6 text-base leading-relaxed text-stone-600">
                        The historical Ea-nasir traded copper in Ur when Dilmun-bound merchants still haggled at the quay. This shop borrows that mercantile
                        drama — honest weights, visible grades, and goods grouped the way a caravan buyer would expect: ingots first, then vessels, then what
                        serves hearth and temple.
                    </p>
                    <ul class="mt-8 space-y-4 text-sm text-stone-700">
                        <li class="flex gap-3">
                            <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-copper-600 text-xs font-bold text-white">1</span>
                            <span><strong class="text-stone-900">Grade-forward.</strong> Labels describe metal character — fine copper, vessel sheet, ritual polish.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-copper-600 text-xs font-bold text-white">2</span>
                            <span><strong class="text-stone-900">Human finish.</strong> Hammer and brush hide honest wear from daily use.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-copper-600 text-xs font-bold text-white">3</span>
                            <span><strong class="text-stone-900">Bright UI.</strong> Shopping in daylight tones — easier on the eyes than a tomb-dark theme.</span>
                        </li>
                    </ul>
                    <RouterLink
                        class="mt-10 inline-flex min-h-12 items-center justify-center rounded-2xl border border-stone-300 bg-white px-8 text-base font-semibold text-stone-900 shadow-sm transition hover:border-copper-400 hover:bg-copper-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
                        :to="{ name: 'shop' }"
                    >
                        Explore products
                    </RouterLink>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
