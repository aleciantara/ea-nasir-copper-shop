import axios from 'axios';

const resolvedBaseUrl = (import.meta.env.VITE_API_URL || '').trim() || window.location.origin;

export const http = axios.create({
    baseURL: resolvedBaseUrl,
    withCredentials: true,
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

const TOKEN_KEY = 'ea_nasir_copper_token';

export function getToken() {
    return localStorage.getItem(TOKEN_KEY);
}

export function setToken(token) {
    if (!token) {
        localStorage.removeItem(TOKEN_KEY);
        return;
    }

    localStorage.setItem(TOKEN_KEY, token);
}

http.interceptors.request.use((config) => {
    const token = getToken();
    if (token) {
        // eslint-disable-next-line no-param-reassign
        config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
});

export async function ensureSanctumCsrfCookie() {
    await http.get('/sanctum/csrf-cookie');
}
