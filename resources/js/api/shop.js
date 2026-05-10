import { http } from './http';

/**
 * @returns {Promise<import('axios').AxiosResponse<{ data: unknown[] }>>}
 */
export function fetchCategories() {
    return http.get('/api/categories');
}

/**
 * @param {Record<string, string | number | boolean | undefined>} params
 */
export function fetchProducts(params = {}) {
    return http.get('/api/products', { params });
}

/**
 * @param {string} slug
 */
export function fetchProduct(slug) {
    return http.get(`/api/products/${slug}`);
}
