<template>
    <div class="mx-auto max-w-md space-y-6 px-4 py-16 sm:px-0">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Create account</h1>
            <p class="mt-2 text-sm text-stone-600">Customers start here — staff roles are assigned in admin.</p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
            <label class="block space-y-1 text-sm">
                <span class="text-stone-700">Name</span>
                <input
                    v-model="form.name"
                    class="w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm text-stone-900 outline-none ring-copper-500 focus:ring-2"
                    type="text"
                    autocomplete="name"
                    required
                />
            </label>

            <label class="block space-y-1 text-sm">
                <span class="text-stone-700">Email</span>
                <input
                    v-model="form.email"
                    class="w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm text-stone-900 outline-none ring-copper-500 focus:ring-2"
                    type="email"
                    autocomplete="email"
                    required
                />
            </label>

            <label class="block space-y-1 text-sm">
                <span class="text-stone-700">Phone (optional)</span>
                <input
                    v-model="form.phone"
                    class="w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm text-stone-900 outline-none ring-copper-500 focus:ring-2"
                    type="tel"
                    autocomplete="tel"
                />
            </label>

            <label class="block space-y-1 text-sm">
                <span class="text-stone-700">Password</span>
                <input
                    v-model="form.password"
                    class="w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm text-stone-900 outline-none ring-copper-500 focus:ring-2"
                    type="password"
                    autocomplete="new-password"
                    required
                />
            </label>

            <label class="block space-y-1 text-sm">
                <span class="text-stone-700">Confirm password</span>
                <input
                    v-model="form.password_confirmation"
                    class="w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm text-stone-900 outline-none ring-copper-500 focus:ring-2"
                    type="password"
                    autocomplete="new-password"
                    required
                />
            </label>

            <p v-if="error" class="text-sm text-red-700">{{ error }}</p>

            <button
                class="w-full rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-900/25 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700 disabled:opacity-60"
                type="submit"
                :disabled="loading"
            >
                {{ loading ? 'Creating…' : 'Create account' }}
            </button>
        </form>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const router = useRouter();

const loading = ref(false);
const error = ref('');

const form = reactive({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

async function submit() {
    loading.value = true;
    error.value = '';

    try {
        await auth.register({ ...form });
        await router.push('/account');
    } catch (e) {
        const message = e?.response?.data?.message;
        const errors = e?.response?.data?.errors;

        if (errors && typeof errors === 'object') {
            error.value = Object.values(errors).flat().join(' ');
        } else {
            error.value = message || 'Registration failed.';
        }
    } finally {
        loading.value = false;
    }
}
</script>
