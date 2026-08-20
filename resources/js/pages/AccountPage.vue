<template>
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-16 sm:px-6 lg:px-8">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Account</h1>
            <p class="mt-2 text-sm text-stone-600">Signed-in profile summary (API: <code class="rounded bg-stone-100 px-1 text-stone-800">GET /api/auth/me</code>).</p>
        </div>

        <div v-if="!auth.initialized" class="text-sm text-stone-600">Loading…</div>

        <div v-else-if="auth.user" class="space-y-4">
            <div
                v-if="auth.isStaff"
                class="flex flex-col gap-3 rounded-lg border border-copper-200 bg-copper-50 p-5 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="font-medium text-stone-900">Staff dashboard</p>
                    <p class="mt-1 text-sm text-stone-600">
                        Manage categories, products, and stock in the Filament admin panel.
                    </p>
                </div>
                <button
                    type="button"
                    class="shrink-0 rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-900/25 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"
                    @click="goToAdminDashboard"
                >
                    Open admin dashboard
                </button>
            </div>

            <div class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-stone-500">Name</dt>
                    <dd class="font-medium text-stone-900">{{ auth.user.name }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Email</dt>
                    <dd class="font-medium text-stone-900">{{ auth.user.email }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Phone</dt>
                    <dd class="font-medium text-stone-900">{{ auth.user.phone || '—' }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Roles</dt>
                    <dd class="font-medium text-stone-900">{{ auth.roles.join(', ') || '—' }}</dd>
                </div>
            </dl>
            </div>
        </div>

        <div v-else class="text-sm text-red-700">Not authenticated.</div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { goToAdminDashboard } from '../lib/admin';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();

onMounted(async () => {
    await auth.bootstrap();
});
</script>
