<template>
    <section class="relative isolate overflow-hidden bg-gradient-to-b from-orange-50/95 via-amber-50/90 to-copper-50">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_90%_80%_at_50%_-5%,rgba(251,146,60,0.2),transparent_55%)]" />
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_85%_30%,rgba(255,237,213,0.9),transparent_50%)]" />
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-orange-400/45 to-transparent" />

        <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-24 sm:px-6 lg:px-8 lg:pb-24 lg:pt-28">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-7">
                    <p class="mb-4 inline-flex w-fit items-center gap-2 rounded-full border border-orange-200/90 bg-white/90 px-3 py-1 text-xs font-medium uppercase tracking-[0.2em] text-orange-900 shadow-sm shadow-orange-900/5">
                        Ur · Copper quarter · Since antiquity (and today)
                    </p>
                    <h1 class="max-w-3xl text-4xl font-semibold tracking-tight text-stone-900 sm:text-5xl lg:text-6xl lg:leading-[1.05]">
                        Copper worth the
                        <span class="bg-gradient-to-r from-orange-600 via-amber-700 to-orange-700 bg-clip-text text-transparent"> caravan ride.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-700 sm:text-xl">
                        Ea-nasir’s house of copper — ingots for smiths, cauldrons for the hearth, lamps for the courtyard. Warm metal, daylight-friendly
                        browsing, no gloom.
                    </p>
                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <RouterLink
                            class="inline-flex min-h-12 items-center justify-center rounded-2xl bg-orange-600 px-8 text-base font-semibold text-white shadow-lg shadow-orange-900/25 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"
                            :to="{ name: 'shop' }"
                        >
                            Enter the shop
                        </RouterLink>
                        <RouterLink
                            class="inline-flex min-h-12 items-center justify-center rounded-2xl border border-orange-200/90 bg-white px-8 text-base font-semibold text-stone-900 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-500"
                            :to="{ name: 'home', hash: '#craft' }"
                        >
                            Why this copper
                        </RouterLink>
                    </div>
                    <dl class="mt-12 grid max-w-3xl grid-cols-2 gap-4 sm:grid-cols-4 sm:gap-6">
                        <div class="rounded-2xl border border-orange-100/90 bg-white/95 p-4 shadow-sm shadow-orange-900/5">
                            <dt class="text-xs font-medium uppercase tracking-wider text-stone-500">Metal</dt>
                            <dd class="mt-1 text-base font-semibold text-stone-900 sm:text-lg">Fine · trade · vessel</dd>
                        </div>
                        <div class="rounded-2xl border border-orange-100/90 bg-white/95 p-4 shadow-sm shadow-orange-900/5">
                            <dt class="text-xs font-medium uppercase tracking-wider text-stone-500">Finish</dt>
                            <dd class="mt-1 text-base font-semibold text-stone-900 sm:text-lg">Hammered &amp; brushed</dd>
                        </div>
                        <div class="rounded-2xl border border-orange-100/90 bg-white/95 p-4 shadow-sm shadow-orange-900/5">
                            <dt class="text-xs font-medium uppercase tracking-wider text-stone-500">Shipping</dt>
                            <dd class="mt-1 text-base font-semibold text-stone-900 sm:text-lg">Archaeologically packed*</dd>
                        </div>
                        <div class="rounded-2xl border border-orange-100/90 bg-white/95 p-4 shadow-sm shadow-orange-900/5">
                            <dt class="text-xs font-medium uppercase tracking-wider text-stone-500">Care</dt>
                            <dd class="mt-1 text-base font-semibold text-stone-900 sm:text-lg">Guides included</dd>
                        </div>
                    </dl>
                    <p class="mt-5 text-xs text-stone-500">*Actually courier-safe cardboard — but the sentiment is Mesopotamian.</p>
                </div>

                <div class="relative lg:col-span-5">
                    <div class="relative mx-auto max-w-sm lg:max-w-none">
                        <div class="overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-xl shadow-orange-900/10 ring-1 ring-orange-200/60">
                            <img
                                src="/images/hero-ea-nasir-monument.svg"
                                alt="Stylized monument illustration: robed figure with ingots and tablet, captioned as an imagined Ea-nasir of Ur"
                                width="520"
                                height="640"
                                class="h-auto w-full object-cover"
                                loading="eager"
                            />
                        </div>
                        <p class="mt-3 text-center text-xs leading-snug text-stone-600 lg:text-left">
                            <strong class="font-medium text-stone-800">“Statue” of Ea-nasir</strong>
                            — no portrait survives from antiquity; this is a playful monument-style illustration of Ur’s best-known copper merchant.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
