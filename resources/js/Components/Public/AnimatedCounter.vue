<script setup>
import { onMounted, ref, watch } from 'vue';
import { useScrollReveal } from '@/Composables/useScrollReveal';

const props = defineProps({
    value: { type: Number, required: true },
    suffix: { type: String, default: '' },
    duration: { type: Number, default: 1500 },
});

const { el, isVisible } = useScrollReveal();
const display = ref(0);

watch(isVisible, (visible) => {
    if (!visible) return;

    const start = performance.now();
    const target = props.value;

    const tick = (now) => {
        const progress = Math.min((now - start) / props.duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        display.value = Math.round(target * eased);
        if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
});

onMounted(() => {
    if (isVisible.value) {
        display.value = props.value;
    }
});
</script>

<template>
    <span ref="el">{{ display }}{{ suffix }}</span>
</template>
