<template>
    <header class="sticky top-0 z-50 border-b border-stone-200 bg-white/90 shadow-sm shadow-stone-900/5 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <RouterLink
                to="/"
                class="group flex shrink-0 items-center gap-2 rounded-lg py-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-400"
            >
                <LogoMark />
                <span class="flex flex-col leading-tight">
                    <span class="text-sm font-semibold tracking-wide text-stone-900">Ea-nasir</span>
                    <span class="text-[11px] font-medium uppercase tracking-[0.2em] text-copper-700">Copper · Ur</span>
                </span>
            </RouterLink>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Primary">
                <RouterLink
                    class="rounded-lg px-3 py-2 text-sm font-medium text-stone-600 transition hover:bg-copper-100/80 hover:text-stone-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
                    :to="{ name: 'shop' }"
                >
                    Shop
                </RouterLink>
                <RouterLink
                    class="rounded-lg px-3 py-2 text-sm font-medium text-stone-600 transition hover:bg-copper-100/80 hover:text-stone-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
                    :to="{ name: 'home', hash: '#craft' }"
                >
                    Craft
                </RouterLink>
                <RouterLink
                    class="rounded-lg px-3 py-2 text-sm font-medium text-stone-600 transition hover:bg-copper-100/80 hover:text-stone-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500"
                    :to="{ name: 'home', hash: '#contact' }"
                >
                    Contact
                </RouterLink>
            </nav>

            <form
                class="mx-auto hidden min-w-0 flex-1 justify-center sm:flex md:max-w-md lg:max-w-lg"
                role="search"
                @submit.prevent="goSearch"
            >
                <label class="sr-only" for="site-search">Search products</label>
                <div class="relative w-full">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-stone-400" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                        </svg>
                    </span>
                    <input
                        id="site-search"
                        v-model="q"
                        type="search"
                        autocomplete="off"
                        placeholder="Search ingots, vessels, lamps…"
                        class="w-full rounded-xl border border-stone-200 bg-white py-2.5 pl-10 pr-4 text-sm text-stone-900 placeholder:text-stone-400 shadow-inner shadow-stone-900/5 transition focus:border-copper-400 focus:outline-none focus:ring-2 focus:ring-copper-300/60"
                    />
                </div>
            </form>

            <div class="ml-auto flex items-center gap-2">
                <RouterLink
                    class="hidden rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm font-medium text-stone-700 transition hover:border-copper-300 hover:bg-copper-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500 sm:inline-flex"
                    :to="{ name: 'shop', query: { sort: 'price_asc' } }"
                >
                    Deals
                </RouterLink>

                <template v-if="auth.isAuthenticated">
                    <a
                        v-if="auth.isStaff"
                        href="/admin"
                        class="hidden rounded-xl border border-copper-300 bg-copper-50 px-3 py-2 text-sm font-medium text-copper-900 transition hover:bg-copper-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500 sm:inline-flex"
                    >
                        Admin
                    </a>
                    <RouterLink
                        class="hidden rounded-xl px-3 py-2 text-sm font-medium text-stone-700 hover:bg-copper-100/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500 sm:inline-flex"
                        to="/account"
                    >
                        Account
                    </RouterLink>
                    <button
                        type="button"
                        class="hidden rounded-xl bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-900/25 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700 sm:inline-flex"
                        @click="logout"
                    >
                        Log out
                    </button>
                </template>
                <template v-else>
                    <RouterLink
                        class="hidden rounded-xl px-3 py-2 text-sm font-medium text-stone-700 hover:bg-copper-100/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500 sm:inline-flex"
                        to="/login"
                    >
                        Log in
                    </RouterLink>
                    <RouterLink
                        class="hidden rounded-xl bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-900/25 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700 sm:inline-flex"
                        to="/register"
                    >
                        Join
                    </RouterLink>
                </template>

                <button
                    type="button"
                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-700 hover:bg-copper-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-copper-500 md:hidden"
                    :aria-expanded="menuOpen"
                    aria-controls="mobile-nav"
                    @click="menuOpen = !menuOpen"
                >
                    <span class="sr-only">{{ menuOpen ? 'Close menu' : 'Open menu' }}</span>
                    <svg v-if="!menuOpen" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg v-else class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile search -->
        <div class="border-t border-stone-100 px-4 pb-3 sm:hidden">
            <form role="search" class="relative" @submit.prevent="goSearch">
                <label class="sr-only" for="site-search-mobile">Search products</label>
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-stone-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                    </svg>
                </span>
                <input
                    id="site-search-mobile"
                    v-model="q"
                    type="search"
                    placeholder="Search…"
                    class="w-full rounded-xl border border-stone-200 bg-white py-2.5 pl-10 pr-4 text-sm text-stone-900 placeholder:text-stone-400 focus:border-copper-400 focus:outline-none focus:ring-2 focus:ring-copper-300/60"
                />
            </form>
        </div>

        <!--
            The mobile menu is teleported to <body> so its `position: fixed`
            is not affected by ancestor stacking/clipping contexts (the
            storefront layout wrapper uses `overflow-x: clip` to defend against
            horizontal-scroll bugs, and `clip` can otherwise turn fixed
            descendants into in-flow boxes in some browsers).
        -->
        <Teleport to="body">
            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="menuOpen"
                    id="mobile-nav"
                    class="fixed inset-0 z-[60] bg-stone-900/40 backdrop-blur-sm md:hidden"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Site menu"
                    @click.self="menuOpen = false"
                >
                    <nav
                        class="absolute right-0 top-0 flex h-full w-[min(100%,20rem)] flex-col gap-1 overflow-y-auto border-l border-stone-200 bg-white p-6 pt-20 shadow-2xl"
                        aria-label="Mobile"
                        @click.stop
                    >
                        <button
                            type="button"
                            class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-700 hover:bg-stone-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-500"
                            aria-label="Close menu"
                            @click="menuOpen = false"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>

                        <RouterLink class="rounded-lg px-4 py-3 text-base font-medium text-stone-900 hover:bg-copper-50" to="/" @click="menuOpen = false">
                            Home
                        </RouterLink>
                        <RouterLink class="rounded-lg px-4 py-3 text-base font-medium text-stone-900 hover:bg-copper-50" :to="{ name: 'shop' }" @click="menuOpen = false">
                            Shop
                        </RouterLink>
                        <RouterLink
                            class="rounded-lg px-4 py-3 text-base font-medium text-stone-900 hover:bg-copper-50"
                            :to="{ name: 'home', hash: '#craft' }"
                            @click="menuOpen = false"
                        >
                            Craft
                        </RouterLink>
                        <RouterLink
                            class="rounded-lg px-4 py-3 text-base font-medium text-stone-900 hover:bg-copper-50"
                            :to="{ name: 'home', hash: '#contact' }"
                            @click="menuOpen = false"
                        >
                            Contact
                        </RouterLink>
                        <hr class="my-2 border-stone-200" />
                        <template v-if="auth.isAuthenticated">
                            <a
                                v-if="auth.isStaff"
                                href="/admin"
                                class="rounded-lg px-4 py-3 text-base font-medium text-copper-800 hover:bg-copper-50"
                                @click="menuOpen = false"
                            >
                                Admin dashboard
                            </a>
                            <RouterLink class="rounded-lg px-4 py-3 text-base font-medium text-stone-900 hover:bg-copper-50" to="/account" @click="menuOpen = false">
                                Account
                            </RouterLink>
                            <button type="button" class="rounded-lg px-4 py-3 text-left text-base font-medium text-copper-800 hover:bg-copper-50" @click="logout">
                                Log out
                            </button>
                        </template>
                        <template v-else>
                            <RouterLink class="rounded-lg px-4 py-3 text-base font-medium text-stone-900 hover:bg-copper-50" to="/login" @click="menuOpen = false">
                                Log in
                            </RouterLink>
                            <RouterLink class="rounded-lg px-4 py-3 text-base font-medium text-copper-800 hover:bg-copper-50" to="/register" @click="menuOpen = false">
                                Create account
                            </RouterLink>
                        </template>
                    </nav>
                </div>
            </Transition>
        </Teleport>
    </header>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import LogoMark from './LogoMark.vue';
import { useAuthStore } from '../../stores/auth';

const auth = useAuthStore();
const router = useRouter();
const route = useRoute();

const q = ref('');
const menuOpen = ref(false);

onMounted(async () => {
    await auth.bootstrap();
});

watch(
    () => route.query.q,
    (v) => {
        q.value = typeof v === 'string' ? v : '';
    },
    { immediate: true },
);

watch(menuOpen, (open) => {
    // Lock vertical scroll only, so we don't override the CSS `overflow-x: clip`
    // that the layout uses to defend against horizontal-overflow.
    document.body.style.overflowY = open ? 'hidden' : '';
});

function goSearch() {
    const query = { ...route.query };
    if (q.value.trim()) {
        query.q = q.value.trim();
    } else {
        delete query.q;
    }
    router.push({ name: 'shop', query });
    menuOpen.value = false;
}

async function logout() {
    menuOpen.value = false;
    await auth.logout();
    await router.push('/');
}
</script>
