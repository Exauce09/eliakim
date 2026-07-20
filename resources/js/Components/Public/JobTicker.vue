<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    items: { type: Array, default: () => [] },
    speed: { type: Number, default: 35 },
});

const track = ref(null);
let animationId = null;
let offset = 0;

onMounted(() => {
    if (!track.value || !props.items.length) return;

    const step = () => {
        offset -= props.speed / 60;
        const width = track.value.scrollWidth / 2;
        if (Math.abs(offset) >= width) offset = 0;
        track.value.style.transform = `translateX(${offset}px)`;
        animationId = requestAnimationFrame(step);
    };

    animationId = requestAnimationFrame(step);
});

onUnmounted(() => cancelAnimationFrame(animationId));
</script>

<template>
    <div v-if="items.length" class="overflow-hidden border-y border-white/10 bg-slate-900/80 py-3 backdrop-blur-sm">
        <div ref="track" class="flex w-max gap-8 whitespace-nowrap will-change-transform">
            <template v-for="n in 2" :key="n">
                <span
                    v-for="(item, i) in items"
                    :key="`${n}-${i}`"
                    class="inline-flex items-center gap-2 text-sm text-slate-300"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400" />
                    {{ item }}
                </span>
            </template>
        </div>
    </div>
</template>
