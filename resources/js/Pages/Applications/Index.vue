<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import MatchScoreBadge from '@/Components/MatchScoreBadge.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    applications: Object,
    filters: Object,
    statuses: Array,
    jobPostings: Array,
    recruiters: Array,
    canManage: Boolean,
});

const localFilters = ref({ ...props.filters });

watch(localFilters, (value) => {
    router.get(route('applications.index'), value, { preserveState: true, replace: true });
}, { deep: true });
</script>

<template>
    <Head title="Candidatures" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Candidatures</h2>
                <Link v-if="canManage" :href="route('applications.create')">
                    <PrimaryButton>Saisie manuelle (CV reçu)</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <FlashMessage />

                <div class="mb-6 grid grid-cols-1 gap-4 rounded-lg bg-white p-4 shadow md:grid-cols-3 lg:grid-cols-6">
                    <input v-model="localFilters.search" type="text" placeholder="Rechercher..." class="rounded-md border-gray-300 shadow-sm" />
                    <select v-model="localFilters.status_id" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">Tous les statuts</option>
                        <option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.name }}</option>
                    </select>
                    <select v-model="localFilters.job_posting_id" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">Toutes les offres</option>
                        <option v-for="j in jobPostings" :key="j.id" :value="j.id">{{ j.title }}</option>
                    </select>
                    <select v-model="localFilters.assigned_to" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">Tous les recruteurs</option>
                        <option v-for="r in recruiters" :key="r.id" :value="r.id">{{ r.name }}</option>
                    </select>
                    <select v-model="localFilters.sort" class="rounded-md border-gray-300 shadow-sm">
                        <option value="applied_at">Date candidature</option>
                        <option value="match_score">Score matching</option>
                        <option value="name">Nom</option>
                        <option value="status">Statut</option>
                    </select>
                    <select v-model="localFilters.archived" class="rounded-md border-gray-300 shadow-sm">
                        <option value="0">Actives</option>
                        <option value="1">Archivées</option>
                    </select>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Candidat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Offre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Score</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Recruteur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Date</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="app in applications.data" :key="app.id">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ app.candidate.first_name }} {{ app.candidate.last_name }}</div>
                                    <div class="text-sm text-gray-500">{{ app.candidate.email }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ app.job_posting.title }}</td>
                                <td class="px-6 py-4">
                                    <MatchScoreBadge :score="app.match_score" compact />
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold text-white" :style="{ backgroundColor: app.status.color }">
                                        {{ app.status.name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ app.assignee?.name ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ new Date(app.applied_at).toLocaleDateString('fr-FR') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="route('applications.show', app.id)" class="text-indigo-600 hover:text-indigo-900">Voir</Link>
                                </td>
                            </tr>
                            <tr v-if="!applications.data.length">
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Aucune candidature trouvée.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="applications.links.length > 3" class="mt-4 flex justify-center gap-1">
                    <Link v-for="link in applications.links" :key="link.label" :href="link.url ?? '#'" v-html="link.label"
                        class="rounded px-3 py-1 text-sm" :class="link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
