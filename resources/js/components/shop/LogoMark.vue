<template>
    <!-- Periodic-table tile for copper (Cu, Z=29). Colors are inline so the
         gradient/copper tones render even if Tailwind's JIT hasn't (re)built
         the arbitrary-value utilities. -->
    <div
        class="flex shrink-0 flex-col overflow-hidden rounded-md border-2"
        :class="compact ? 'h-10 w-10' : 'h-11 w-11'"
        :style="tileStyle"
        aria-hidden="true"
    >
        <div
            class="flex justify-between font-mono font-bold leading-none tracking-tight"
            :class="compact ? 'text-[7px] px-[3px] pt-[2px]' : 'px-[5px] pt-[3px] text-[8px] sm:text-[9px]'"
            :style="{ color: textDeep }"
        >
            <span>29</span>
            <span class="tabular-nums">63.55</span>
        </div>

        <div class="flex min-h-0 flex-1 flex-col items-center justify-center pb-[1px]">
            <span
                class="font-serif font-bold leading-none tracking-tight"
                :class="compact ? 'text-[15px]' : 'text-[1.15rem] sm:text-xl'"
                :style="symbolStyle"
            >
                Cu
            </span>

            <span
                v-if="!compact"
                class="mt-[1px] text-[7px] font-medium lowercase leading-none sm:text-[8px]"
                :style="{ color: textDeep }"
            >
                copper
            </span>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    compact: {
        type: Boolean,
        default: false,
    },
});

// Authentic metallic-copper palette (reddish-orange, not peach/silver).
const textDeep = '#3d1c0a';

const tileStyle = computed(() => ({
    borderColor: '#5a2d12',
    background:
        'linear-gradient(160deg, #f4a574 0%, #d97a3c 22%, #b8541f 48%, #e08a4f 70%, #7a3618 100%)',
    boxShadow: '2px 3px 0 rgba(90, 45, 18, 0.45)',
    color: '#2b140a',
}));

const symbolStyle = computed(() => ({
    color: '#1f0d05',
    textShadow: '0 1px 0 rgba(255, 200, 150, 0.55)',
}));

// Suppress unused-prop lint while keeping `compact` reactive in template.
void props;
</script>