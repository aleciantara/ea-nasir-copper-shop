<template>
    <span class="inline-flex items-center" :class="wrapClass">
        <!-- Sized in `em` so the coin tracks whatever text size it sits beside. -->
        <svg
            class="h-[1.15em] w-[1.15em] shrink-0"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
            focusable="false"
        >
            <defs>
                <linearGradient :id="faceId" x1="5" y1="3.5" x2="19" y2="20.5" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#ffffff" />
                    <stop offset="32%" stop-color="#e2e8f0" />
                    <stop offset="68%" stop-color="#b7c2d1" />
                    <stop offset="100%" stop-color="#8b98ab" />
                </linearGradient>
            </defs>
            <circle cx="12" cy="12" r="9.75" :fill="`url(#${faceId})`" stroke="#64748b" stroke-width="1.5" />
            <circle cx="12" cy="12" r="5.1" fill="none" stroke="#64748b" stroke-width="1.4" stroke-opacity="0.8" />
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

// A grid of prices renders many coins, so the gradient needs a unique id per instance.
const faceId = `shekel-face-${useId().replace(/[^a-zA-Z0-9_-]/g, '')}`;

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
</script>
