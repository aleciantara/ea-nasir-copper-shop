<template>
    <footer id="contact" class="border-t border-stone-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <LogoMark compact />
                        <span class="text-lg font-semibold text-stone-900">Ea-nasir Copper</span>
                    </div>
                    <p class="max-w-xs text-sm leading-relaxed text-stone-600">
                        Copper from Ur’s quarter — ingots, vessels, and household metal in the spirit of Old Babylonian trade (with modern delivery).
                    </p>
                </div>
                <div>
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
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-700">House</h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'home', hash: '#craft' }">Our craft</RouterLink>
                        </li>
                        <li>
                            <RouterLink class="text-stone-600 transition hover:text-copper-800" :to="{ name: 'shop', query: { category: 'household-temple' } }">Household & temple</RouterLink>
                        </li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-700">Stay in touch</h3>
                    <p class="text-sm text-stone-600">New drops & care notes (no spam).</p>
                    <form class="flex flex-col gap-2 sm:flex-row" @submit.prevent>
                        <label class="sr-only" for="footer-email">Email</label>
                        <input
                            id="footer-email"
                            type="email"
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="min-h-11 flex-1 rounded-xl border border-stone-200 bg-copper-50/50 px-4 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-copper-400 focus:outline-none focus:ring-2 focus:ring-copper-300/60"
                        />
                        <button
                            type="button"
                            class="min-h-11 rounded-xl bg-copper-600 px-5 text-sm font-semibold text-white shadow-md shadow-copper-900/15 transition hover:bg-copper-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-600"
                        >
                            Notify me
                        </button>
                    </form>
                    <p class="text-xs text-stone-500">Newsletter wiring comes in a later phase.</p>
                </div>
            </div>
            <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-stone-200 pt-8 text-xs text-stone-500 sm:flex-row sm:items-center">
                <p>© {{ year }} Ea-nasir Copper Shop. All rights reserved.</p>
                <p class="text-stone-400">Built with Laravel · Vue · Tailwind</p>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import LogoMark from './LogoMark.vue';

const year = new Date().getFullYear();
</script>
