<script setup>
import {
    Chart as ChartJS,
    ArcElement,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    Title,
    Tooltip,
    Legend,
} from 'chart.js';
import { Doughnut, Line, Bar } from 'vue-chartjs';
import { computed } from 'vue';

ChartJS.register(ArcElement, CategoryScale, LinearScale, PointElement, LineElement, BarElement, Title, Tooltip, Legend);

const props = defineProps({
    type: { type: String, required: true },
    data: { type: Object, required: true },
    options: { type: Object, default: () => ({}) },
});

const component = computed(() => {
    return { doughnut: Doughnut, line: Line, bar: Bar }[props.type] ?? Doughnut;
});
</script>

<template>
    <component :is="component" :data="data" :options="options" />
</template>
