<template>
    <section
        class="scroll-mt-24 border-y border-orange-100/90 bg-gradient-to-b from-orange-50/80 via-amber-50/50 to-copper-50 py-10 sm:py-12"
        aria-labelledby="tablet-testimonials-heading"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 text-center sm:flex-row sm:items-end sm:justify-between sm:text-left">
                <div>
                    <h2 id="tablet-testimonials-heading" class="text-xs font-semibold uppercase tracking-[0.22em] text-orange-900">Customer reviews</h2>
                    <p class="mt-1.5 text-2xl font-semibold tracking-tight text-stone-900 sm:text-3xl">Voices from the quay</p>
                    <p class="mt-1 max-w-xl text-sm leading-snug text-stone-600">
                        Short shop-style ratings — the Nanni complaint shows up first for historical flavor.
                    </p>
                </div>
                <div class="flex shrink-0 items-center justify-center gap-2 sm:justify-end">
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-orange-200/90 bg-white text-stone-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-500 disabled:cursor-not-allowed disabled:opacity-40"
                        aria-label="Previous review"
                        :disabled="active === 0"
                        @click="go(-1)"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-orange-200/90 bg-white text-stone-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-500 disabled:cursor-not-allowed disabled:opacity-40"
                        aria-label="Next review"
                        :disabled="active >= reviews.length - 1"
                        @click="go(1)"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="relative mt-8">
                <div
                    ref="trackRef"
                    class="tablet-track flex snap-x snap-mandatory gap-4 overflow-x-auto pb-3 pt-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                    tabindex="0"
                    role="region"
                    aria-roledescription="carousel"
                    aria-label="Customer reviews carousel"
                    @keydown="onKeydown"
                    @scroll="onScroll"
                >
                    <article
                        v-for="r in reviews"
                        :key="r.id"
                        class="review-slide shrink-0 snap-center overflow-hidden rounded-2xl border bg-white shadow-lg shadow-orange-950/[0.06] ring-1 ring-orange-200/45"
                        :class="[
                            cardWidthClass,
                            r.reply
                                ? 'border-orange-200/90 bg-gradient-to-br from-orange-50/90 to-white'
                                : 'border-stone-200/90',
                        ]"
                        :aria-labelledby="`review-${r.id}-author`"
                    >
                        <div
                            class="h-1 w-full bg-gradient-to-r"
                            :class="r.reply ? 'from-amber-300 via-orange-400 to-amber-600' : 'from-amber-400 via-orange-500 to-orange-800'"
                            aria-hidden="true"
                        />
                        <div class="flex h-full min-h-[12.5rem] flex-col p-5 sm:min-h-[13rem]">
                            <header class="flex flex-wrap items-start justify-between gap-2 border-b border-stone-100 pb-3">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-wide text-orange-800/90">{{ r.tag }}</p>
                                    <p :id="`review-${r.id}-author`" class="mt-1 text-base font-semibold leading-tight text-stone-900">
                                        {{ r.name }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-stone-500">{{ r.subtitle }}</p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1">
                                    <template v-if="r.rating != null">
                                        <span class="flex gap-px text-orange-600" role="img" :aria-label="`${r.rating} out of five stars`">
                                            <span
                                                v-for="n in 5"
                                                :key="n"
                                                class="text-base leading-none"
                                                :class="n <= r.rating ? '' : 'opacity-25'"
                                                aria-hidden="true"
                                            >★</span>
                                        </span>
                                        <span class="rounded bg-orange-100/90 px-1.5 py-0.5 font-mono text-[10px] font-semibold tabular-nums text-orange-950">{{ r.rating }} / 5</span>
                                    </template>
                                    <template v-else>
                                        <span class="rounded-full border border-orange-400/50 bg-white px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-orange-900 shadow-sm">Official reply</span>
                                        <span class="sr-only">Seller response — no star rating</span>
                                    </template>
                                </div>
                            </header>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-700">
                                {{ r.text }}
                            </p>
                            <p class="mt-3 text-[11px] text-stone-400">{{ r.footnote }}</p>
                        </div>
                    </article>
                </div>
            </div>

            <div class="mt-4 flex justify-center gap-2" role="tablist" aria-label="Review slides">
                <button
                    v-for="(r, i) in reviews"
                    :key="'dot-' + r.id"
                    type="button"
                    role="tab"
                    :aria-selected="active === i"
                    :aria-label="`Go to review ${i + 1}: ${r.name}`"
                    class="h-2 rounded-full transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-500"
                    :class="active === i ? 'w-7 bg-orange-600' : 'w-2 bg-orange-200 hover:bg-orange-300'"
                    @click="scrollTo(i)"
                />
            </div>
        </div>
    </section>
</template>

<script setup>
import { nextTick, onMounted, onUnmounted, ref } from 'vue';

const reviews = [
    {
        id: 1,
        name: 'Nanni',
        subtitle: 'Verified buyer · Ur',
        tag: 'The famous complaint',
        rating: 1,
        reply: false,
        text: 'Tell Ea-nasir: worst copper on the canal. Took my silver, sent scrap that bends like reed. Messenger got attitude at the warehouse. One star — see you at the complaint office.',
        footnote: 'Inspired by the Old Babylonian “complaint tablet” story',
    },
    {
        id: 2,
        name: 'Ea-nasir Copper',
        subtitle: 'Seller response',
        tag: 'Merchant reply',
        rating: null,
        reply: true,
        text: 'Thank you for your tablet. Metal leaves our yard sound; travel dings happen. Fresh ingots restock weekly. House policy: exchanges when the boat arrives — refunds invent time travel.',
        footnote: 'Totally normal seller energy · Ur quarter',
    },
    {
        id: 3,
        name: 'Gimil-Sîn',
        subtitle: 'Repeat caravan · Dilmun route',
        tag: '5★ wholesale',
        rating: 5,
        reply: false,
        text: 'Weights matched the tally on the tag. Driver dropped at the quay on time. If Nanni scared you off — ignore the drama. This house ships.',
        footnote: 'Would order ingots again',
    },
    {
        id: 4,
        name: 'Ardi-Nanna',
        subtitle: 'Home cook · temple district',
        tag: 'Mixed bag',
        rating: 3,
        reply: false,
        text: 'Kettle heats even. Packing smelled like old fish and optimism. Three stars until someone audits the straw.',
        footnote: 'Delivery: reed boat + attitude',
    },
    {
        id: 5,
        name: 'Ea-nasir Copper',
        subtitle: 'Seller response',
        tag: 'Merchant reply',
        rating: null,
        reply: true,
        text: 'Ardi-Nanna — that straw is authentic Mesopotamian cushioning. Complimentary. Copper still premium; nose adjustments available at no charge.',
        footnote: 'Written with love · seals optional',
    },
    {
        id: 6,
        name: 'Lugal-banda stan',
        subtitle: 'First-time buyer',
        tag: 'Skeptic converted',
        rating: 5,
        reply: false,
        text: 'Almost skipped because of the one-star clay influencer. Glad I didn’t — cauldron is thick, handle rivets hold, wife stopped yelling.',
        footnote: 'Ignore ancient negativity · buy the pot',
    },
];

const trackRef = ref(null);
const active = ref(0);

const cardWidthClass = 'w-[min(88vw,17.5rem)] sm:w-[19.5rem] md:w-[20.5rem]';

function scrollTo(i) {
    const track = trackRef.value;
    if (!track?.children[i]) {
        return;
    }
    track.children[i].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
}

function go(delta) {
    scrollTo(Math.min(Math.max(active.value + delta, 0), reviews.length - 1));
}

function onScroll() {
    const track = trackRef.value;
    if (!track) {
        return;
    }
    const mid = track.scrollLeft + track.clientWidth / 2;
    let best = 0;
    let bestDist = Infinity;
    [...track.children].forEach((child, i) => {
        const cx = child.offsetLeft + child.offsetWidth / 2;
        const d = Math.abs(mid - cx);
        if (d < bestDist) {
            bestDist = d;
            best = i;
        }
    });
    active.value = best;
}

function onKeydown(e) {
    if (e.key === 'ArrowLeft') {
        e.preventDefault();
        go(-1);
    }
    if (e.key === 'ArrowRight') {
        e.preventDefault();
        go(1);
    }
}

let ro;
onMounted(() => {
    nextTick(() => {
        ro = new ResizeObserver(() => onScroll());
        if (trackRef.value) {
            ro.observe(trackRef.value);
        }
    });
});

onUnmounted(() => {
    ro?.disconnect();
});
</script>

<style scoped>
.tablet-track {
    scroll-padding-inline: 1rem;
}

@media (min-width: 640px) {
    .tablet-track {
        scroll-padding-inline: 0;
    }
}
</style>
