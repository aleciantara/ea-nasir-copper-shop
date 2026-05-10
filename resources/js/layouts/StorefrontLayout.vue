<template>
    <div class="min-h-screen bg-copper-50 text-stone-900 antialiased selection:bg-orange-200/90 selection:text-stone-900">
        <SiteHeader />

        <main id="main-content">
            <RouterView />
        </main>

        <SiteFooter />
    </div>
</template>

<script setup>
import { RouterView } from 'vue-router';
import SiteFooter from '../components/shop/SiteFooter.vue';
import SiteHeader from '../components/shop/SiteHeader.vue';
</script>
