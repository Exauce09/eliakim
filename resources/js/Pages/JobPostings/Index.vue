<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    jobPostings: Object,
    filters: Object,
    departments: Array,
    canManage: Boolean,
});

const localFilters = ref({ ...props.filters });

watch(localFilters, (value) => {
    router.get(route('job-postings.index'), value, { preserveState: true, replace: true });
}, { deep: true });
</script>

<template>
    <Head title="Offres d'emploi" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Offres d'emploi</h2>
                <Link v-if="canManage" :href="route('job-postings.create')">
                    <PrimaryButton>Nouvelle fiche de poste</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <FlashMessage />

                <div class="mb-6 flex gap-4 rounded-lg bg-white p-4 shadow">
                    <select v-model="localFilters.department" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">Tous les départements</option>
                        <option v-for="d in departments" :key="d" :value="d">{{ d }}</option>
                    </select>
                    <select v-model="localFilters.is_open" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">Tous les statuts</option>
                        <option value="1">Ouvertes</option>
                        <option value="0">Fermées</option>
                    </select>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Titre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Département</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Candidatures</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Statut</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="job in jobPostings.data" :key="job.id">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ job.title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ job.department || '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ job.applications_count }}</td>
                                <td class="px-6 py-4">
                                    <span :class="job.is_open ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" class="rounded-full px-2 py-1 text-xs font-semibold">
                                        {{ job.is_open ? 'Ouverte' : 'Fermée' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link v-if="canManage" :href="route('job-postings.edit', job.id)" class="text-indigo-600 hover:text-indigo-900">Modifier</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
