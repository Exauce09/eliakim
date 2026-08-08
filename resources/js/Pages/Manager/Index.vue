<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import MatchScoreBadge from '@/Components/MatchScoreBadge.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    jobs: Array,
    awaitingDecisions: Array,
    statuses: Array,
});
</script>

<template>
    <Head title="Mes recrutements" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-slate-800">Mes recrutements</h2>
                <p class="mt-1 text-sm text-slate-500">Vue Hiring Manager — postes, candidats à évaluer, décisions</p>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
            <section>
                <h3 class="text-sm font-bold uppercase tracking-wide text-amber-700">Décisions en attente</h3>
                <div class="mt-3 grid gap-3 md:grid-cols-2">
                    <Link
                        v-for="app in awaitingDecisions"
                        :key="app.id"
                        :href="route('applications.show', app.id)"
                        class="rounded-xl border border-amber-200 bg-amber-50 p-4 transition hover:border-amber-300"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900">{{ app.candidate?.first_name }} {{ app.candidate?.last_name }}</p>
                                <p class="text-sm text-slate-600">{{ app.job?.title }}</p>
                                <div class="mt-2">
                                    <MatchScoreBadge :score="app.match_score" compact />
                                </div>
                            </div>
                            <span class="rounded-full px-2 py-0.5 text-xs font-bold text-white" :style="{ backgroundColor: app.status?.color }">{{ app.status?.name }}</span>
                        </div>
                        <p class="mt-3 text-xs font-medium text-amber-800">Évaluer → notes + décision de statut</p>
                    </Link>
                    <p v-if="!awaitingDecisions.length" class="text-sm text-slate-500">Aucune décision en attente.</p>
                </div>
            </section>

            <section>
                <h3 class="text-sm font-bold uppercase tracking-wide text-slate-500">Mes postes ouverts</h3>
                <div class="mt-3 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-slate-500">Poste</th>
                                <th class="px-4 py-3 text-left font-medium text-slate-500">Candidatures</th>
                                <th class="px-4 py-3 text-left font-medium text-slate-500">À décider</th>
                                <th class="px-4 py-3 text-right font-medium text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="job in jobs" :key="job.id">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ job.title }}</p>
                                    <p class="text-xs text-slate-500">{{ job.department }} · {{ job.location }}</p>
                                </td>
                                <td class="px-4 py-3">{{ job.total_applications_count }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800">{{ job.pending_decisions_count }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <Link :href="route('job-postings.edit', job.id)" class="font-medium text-brand-600 hover:underline">Fiche de poste</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
