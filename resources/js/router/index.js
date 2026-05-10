import { createRouter, createWebHistory } from 'vue-router';

import { useAuthStore } from '../stores/auth';
import AccountPage from '../pages/AccountPage.vue';
import CatalogPage from '../pages/CatalogPage.vue';
import HomePage from '../pages/HomePage.vue';
import LoginPage from '../pages/LoginPage.vue';
import ProductDetailPage from '../pages/ProductDetailPage.vue';
import RegisterPage from '../pages/RegisterPage.vue';

export const router = createRouter({
    history: createWebHistory(),
    scrollBehavior(to, from, savedPosition) {
        if (to.hash) {
            return { el: to.hash, behavior: 'smooth', top: 72 };
        }
        if (savedPosition) {
            return savedPosition;
        }
        return { top: 0 };
    },
    routes: [
        { path: '/', name: 'home', component: HomePage },
        { path: '/shop', name: 'shop', component: CatalogPage },
        { path: '/products/:slug', name: 'product', component: ProductDetailPage },
        { path: '/login', name: 'login', component: LoginPage },
        { path: '/register', name: 'register', component: RegisterPage },
        { path: '/account', name: 'account', component: AccountPage, meta: { requiresAuth: true } },
    ],
});

router.beforeEach(async (to) => {
    if (!to.meta.requiresAuth) {
        return true;
    }

    const auth = useAuthStore();
    await auth.bootstrap();

    if (!auth.isAuthenticated) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    return true;
});
