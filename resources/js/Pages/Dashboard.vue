<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ChartCard from '@/Components/ChartCard.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    kpis: Object,
    statusCounts: Array,
    monthlyTrend: Array,
    topJobs: Array,
    conversionRate: Number,
});

const statusChartData = computed(() => ({
    labels: props.statusCounts.map((s) => s.name),
    datasets: [{
        data: props.statusCounts.map((s) => s.count),
        backgroundColor: props.statusCounts.map((s) => s.color),
    }],
}));

const trendChartData = computed(() => ({
    labels: props.monthlyTrend.map((m) => m.label || m.month),
    datasets: [{
        label: 'Candidatures',
        data: props.monthlyTrend.map((m) => m.count),
        borderColor: '#3B82F6',
        backgroundColor: 'rgba(59, 130, 246, 0.1)',
        fill: true,
        tension: 0.3,
    }],
}));

const topJobsChartData = computed(() => ({
    labels: props.topJobs.map((j) => j.title),
    datasets: [{
        label: 'Candidatures',
        data: props.topJobs.map((j) => j.count),
        backgroundColor: '#8B5CF6',
    }],
}));
</script>

<template>
    <Head title="Tableau de bord" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Tableau de bord</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="overflow-hidden rounded-lg bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">Candidatures actives</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">{{ kpis.active }}</p>
                    </div>
                    <div class="overflow-hidden rounded-lg bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">En attente</p>
                        <p class="mt-2 text-3xl font-bold text-amber-600">{{ kpis.pending }}</p>
                    </div>
                    <div class="overflow-hidden rounded-lg bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">Embauchés ce mois</p>
                        <p class="mt-2 text-3xl font-bold text-green-600">{{ kpis.hired_this_month }}</p>
                    </div>
                    <div class="overflow-hidden rounded-lg bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">CV archivés</p>
                        <p class="mt-2 text-3xl font-bold text-gray-600">{{ kpis.archived_cvs }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-4 text-lg font-medium text-gray-900">Candidatures par statut</h3>
                        <div class="mx-auto max-w-xs">
                            <ChartCard type="doughnut" :data="statusChartData" :options="{ responsive: true, plugins: { legend: { position: 'bottom' } } }" />
                        </div>
                    </div>
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-4 text-lg font-medium text-gray-900">Évolution mensuelle</h3>
                        <ChartCard type="line" :data="trendChartData" :options="{ responsive: true, plugins: { legend: { display: false } } }" />
                    </div>
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-4 text-lg font-medium text-gray-900">Top 5 offres</h3>
                        <ChartCard type="bar" :data="topJobsChartData" :options="{ responsive: true, indexAxis: 'y', plugins: { legend: { display: false } } }" />
                    </div>
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-4 text-lg font-medium text-gray-900">Taux de conversion</h3>
                        <p class="text-4xl font-bold text-indigo-600">{{ conversionRate }}%</p>
                        <p class="mt-2 text-sm text-gray-500">Entretien → Embauché (ce mois)</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
