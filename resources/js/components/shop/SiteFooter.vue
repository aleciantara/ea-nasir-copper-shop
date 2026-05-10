<template>
    <footer id="contact" class="border-t border-stone-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-12">
                <!-- Brand block -->
                <div class="space-y-4 lg:col-span-3">
                    <div class="flex items-center gap-2">
                        <LogoMark compact />
                        <span class="text-lg font-semibold text-stone-900">Ea-nasir Copper</span>
                    </div>
                    <p class="text-sm leading-relaxed text-stone-600">
                        Copper from Ur's quarter — ingots, vessels, and household metal in the spirit of Old Babylonian trade (with modern delivery).
                    </p>
                    <p class="text-xs text-stone-500">
                        © {{ year }} Ea-nasir Copper Shop.<br />All rights reserved @aleciantara.
                    </p>
                </div>

                <!-- Shop links -->
                <div class="lg:col-span-2">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-700">Shop</h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'shop' }">All products</RouterLink>
                        </li>
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'shop', query: { category: 'ingots-raw' } }">Ingots & raw copper</RouterLink>
                        </li>
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'shop', query: { category: 'vessels' } }">Vessels & cauldrons</RouterLink>
                        </li>
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'shop', query: { sort: 'price_asc' } }">Deals</RouterLink>
                        </li>
                    </ul>
                </div>

                <!-- House links -->
                <div class="lg:col-span-2">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-700">House</h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'home', hash: '#craft' }">Our craft</RouterLink>
                        </li>
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'shop', query: { category: 'household-temple' } }">Household & temple</RouterLink>
                        </li>
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'home', hash: '#contact' }">Contact</RouterLink>
                        </li>
                    </ul>
                </div>

                <!-- Visit / map -->
                <div class="space-y-4 md:col-span-2 lg:col-span-5">
                    <div class="flex items-baseline justify-between gap-3">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-700">Visit the shop</h3>
                        <p class="text-xs text-stone-500">Ur · Dhi Qar, Iraq</p>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-stone-200 shadow-sm shadow-copper-900/5">
                        <iframe
                            :src="mapEmbedUrl"
                            title="Map of the Ea-nasir Copper shop, Ur archaeological site, Dhi Qar, Iraq"
                            class="block h-64 w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        />
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-2 border-t border-stone-200 pt-6 text-xs text-stone-500 sm:flex-row sm:items-center">
                <p>Built with Laravel · Vue · Tailwind</p>
                <p>Old Babylonian trade voice — modern checkout.</p>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import LogoMark from './LogoMark.vue';

const year = new Date().getFullYear();

// Ancient Ur archaeological site (the actual ziggurat coordinates).
// Using Google Maps' keyless embed format so we don't need an API key.
// `t=k` = satellite/keyhole layer, `z=18` = close zoom, `output=embed` = iframe-friendly.
const mapEmbedUrl =
    'https://maps.google.com/maps?q=30.9600258,46.1073522&hl=en&z=18&t=k&output=embed';
</script>
