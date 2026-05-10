<template>
    <!-- Periodic-table tile for copper (Cu, Z=29) — matches classic element-card layout -->
    <div
        class="flex shrink-0 flex-col rounded-md border-2 border-slate-800 bg-[linear-gradient(165deg,#eef2fc_0%,#dfe8f8_45%,#cdd9ef_100%)] text-slate-900 shadow-[2px_3px_0_rgba(30,41,59,0.25)]"
        :class="compact ? 'h-10 w-10' : 'h-11 w-11'"
        aria-hidden="true"
    >
        <div
            class="flex justify-between px-[4px] pt-[2px] font-mono font-bold leading-none tracking-tight text-slate-800"
            :class="compact ? 'text-[7px] px-[3px]' : 'px-[5px] pt-[3px] text-[8px] sm:text-[9px]'"
        >
            <span>29</span>
            <span class="tabular-nums">63.55</span>
        </div>
        <div class="flex min-h-0 flex-1 flex-col items-center justify-center pb-[1px]">
            <span class="font-serif font-bold leading-none tracking-tight text-slate-950" :class="compact ? 'text-[15px]' : 'text-[1.15rem] sm:text-xl'">Cu</span>
            <span
                v-if="!compact"
                class="mt-[1px] text-[7px] font-medium lowercase leading-none text-slate-700 sm:text-[8px]"
            >copper</span>
        </div>
    </div>
</template>

<script setup>
defineProps({
    compact: {
        type: Boolean,
        default: false,
    },
});
</script>
