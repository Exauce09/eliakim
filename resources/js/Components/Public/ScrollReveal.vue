<script setup>
import { useScrollReveal } from '@/Composables/useScrollReveal';

const props = defineProps({
    delay: { type: Number, default: 0 },
    direction: { type: String, default: 'up' }, // up, left, right, scale
});

const { el, isVisible } = useScrollReveal();

const directionClass = {
    up: 'translate-y-10',
    left: '-translate-x-10',
    right: 'translate-x-10',
    scale: 'scale-95',
};
</script>

<template>
    <div
        ref="el"
        :class="[
            'transition-all duration-700 ease-out',
            isVisible ? 'translate-x-0 translate-y-0 scale-100 opacity-100' : `opacity-0 ${directionClass[direction]}`,
        ]"
        :style="{ transitionDelay: `${delay}ms` }"
    >
        <slot />
    </div>
</template>
