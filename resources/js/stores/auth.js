import { defineStore } from 'pinia';
import { http, ensureSanctumCsrfCookie, getToken, setToken } from '../api/http';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        initialized: false,
    }),
    getters: {
        isAuthenticated: (state) => Boolean(state.user),
        roles: (state) => state.user?.roles?.map((r) => r.name) ?? [],
        isStaff: (state) => {
            const staffRoles = ['manager', 'super-admin'];

            return (state.user?.roles?.map((r) => r.name) ?? []).some((role) => staffRoles.includes(role));
        },
    },
    actions: {
        async bootstrap() {
            if (!getToken()) {
                this.user = null;
                this.initialized = true;
                return;
            }

            try {
                const { data } = await http.get('/api/auth/me');
                this.user = data.user ?? null;
            } catch {
                setToken(null);
                this.user = null;
            } finally {
                this.initialized = true;
            }
        },

        async register(payload) {
            await ensureSanctumCsrfCookie();

            const { data } = await http.post('/api/auth/register', payload);
            setToken(data.token);
            this.user = data.user ?? null;
            this.initialized = true;
        },

        async login(payload) {
            await ensureSanctumCsrfCookie();

            const { data } = await http.post('/api/auth/login', payload);
            setToken(data.token);
            this.user = data.user ?? null;
            this.initialized = true;
        },

        async logout() {
            try {
                await http.post('/api/auth/logout');
            } catch {
                // ignore
            } finally {
                setToken(null);
                this.user = null;
            }
        },
    },
});
