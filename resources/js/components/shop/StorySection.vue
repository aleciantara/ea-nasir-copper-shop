<template>
    <section id="craft" class="scroll-mt-24 bg-copper-50 py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-16">
                <div class="relative overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xl shadow-stone-900/10">
                    <img
                        src="https://images.unsplash.com/photo-1541617392762-9bd12653bd12?q=80&w=688&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                        alt="Copper vessels and metalwork"
                        loading="lazy"
                        class="aspect-[4/3] w-full object-cover"
                    />
                    <div class="absolute inset-0 bg-gradient-to-tr from-stone-900/25 to-transparent" />
                </div>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-copper-800">House of Trades</h2>
                    <p class="mt-4 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">
                        Fine goods from the quay at Ur.
                    </p>
                    <p class="mt-6 text-base leading-relaxed text-stone-600">
                        Welcome, trader. Here you will find copper ingots, hammered vessels, domestic fittings, and wares suitable
                        for temple, household, or caravan exchange. Prices are fair, weights are declared, and any suggestion of inferior stock
                        should be addressed with appropriate restraint.
                    </p>

                    <ul class="mt-8 space-y-4 text-sm text-stone-700">
                        <li class="flex gap-3">
                            <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-copper-600 text-xs font-bold text-white">1</span>
                            <span><strong class="text-stone-900">Declared weights.</strong> Know precisely what is being loaded before your caravan departs.</span>
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-copper-600 text-xs font-bold text-white">2</span>
                            <span><strong class="text-stone-900">Trade-ready wares.</strong> From raw stock to finished vessels, suitable for serious exchange.</span>
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-copper-600 text-xs font-bold text-white">3</span>
                            <span><strong class="text-stone-900">Complaint handling.</strong> Response times significantly improved over traditional clay-based systems.</span>
                        </li>
                    </ul>
                    <div class="mt-10 flex justify-end">
                        <RouterLink
                            class="mt-10 ml-auto inline-flex min-h-12 items-center justify-center rounded-2xl border border-stone-300  bg-orange-600 px-8 text-base font-semibold text-white shadow-lg shadow-orange-900/5 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"
                            :to="{ name: 'shop' }"
                        >
                            Explore products
                        </RouterLink>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
