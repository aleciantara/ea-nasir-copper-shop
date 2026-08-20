<template>
    <span class="inline-flex items-center" :class="wrapClass">
        <svg
            :class="iconClass"
            viewBox="0 0 32 32"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
            focusable="false"
        >
            <defs>
                <linearGradient :id="faceId" x1="6" y1="4" x2="26" y2="28" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#f8fafc" />
                    <stop offset="38%" stop-color="#e2e8f0" />
                    <stop offset="72%" stop-color="#94a3b8" />
                    <stop offset="100%" stop-color="#64748b" />
                </linearGradient>
                <linearGradient :id="rimId" x1="4" y1="3" x2="28" y2="29" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#cbd5e1" />
                    <stop offset="50%" stop-color="#64748b" />
                    <stop offset="100%" stop-color="#334155" />
                </linearGradient>
            </defs>
            <circle cx="16" cy="16" r="15" :fill="`url(#${rimId})`" />
            <circle cx="16" cy="16" r="12.75" :fill="`url(#${faceId})`" />
            <circle cx="16" cy="16" r="11.1" fill="none" stroke="#475569" stroke-opacity="0.35" stroke-width="0.7" />
            <!-- Crescent of Nanna/Sin — silver of the moon, not the copper of the sun. -->
            <path
                fill="#334155"
                fill-opacity="0.78"
                d="M18.4 8.6c3.4 1.1 5.6 4.5 5.1 8.1-.5 3.8-3.7 6.6-7.5 6.8 2.4-1.1 4-3.6 4-6.5 0-3.2-2-5.9-4.8-7.1 1.1-.6 2.1-1 3.2-1.3Z"
            />
        </svg>
        <span class="tabular-nums tracking-tight text-stone-900">{{ amountLabel }}</span>
        <span class="font-medium text-stone-600">{{ unitLabel }}</span>
    </span>
</template>

<script setup>
import { computed, useId } from 'vue';

const props = defineProps({
    amount: {
        type: [Number, String],
        required: true,
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['md', 'lg'].includes(value),
    },
});

const uid = useId().replace(/[^a-zA-Z0-9_-]/g, '');
const faceId = `shekel-face-${uid}`;
const rimId = `shekel-rim-${uid}`;

const numericAmount = computed(() => Number(props.amount) || 0);

const amountLabel = computed(() =>
    numericAmount.value.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }),
);

const unitLabel = computed(() => (Math.abs(numericAmount.value - 1) < 0.005 ? 'shekel' : 'shekels'));

const wrapClass = computed(() =>
    props.size === 'lg' ? 'gap-2.5 text-4xl font-semibold' : 'gap-1.5 text-lg font-semibold',
);

const iconClass = computed(() =>
    props.size === 'lg'
        ? 'h-9 w-9 shrink-0 drop-shadow-sm'
        : 'h-5 w-5 shrink-0 drop-shadow-sm',
);
</script>
