<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    applications: Object,
    filters: Object,
    canManage: Boolean,
});

const search = ref(props.filters.search ?? '');

watch(search, (value) => {
    router.get(route('archives.index'), { search: value }, { preserveState: true, replace: true });
});

const restore = (id) => {
    if (confirm('Restaurer cette candidature ?')) {
        router.post(route('archives.restore', id));
    }
};
</script>

<template>
    <Head title="Archives" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Archives</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <FlashMessage />

                <div class="mb-6">
                    <input v-model="search" type="text" placeholder="Rechercher dans les archives..." class="w-full max-w-md rounded-md border-gray-300 shadow-sm" />
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Candidat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Offre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Archivé le</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="app in applications.data" :key="app.id">
                                <td class="px-6 py-4">{{ app.candidate.first_name }} {{ app.candidate.last_name }}</td>
                                <td class="px-6 py-4 text-sm">{{ app.job_posting.title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ new Date(app.archived_at).toLocaleDateString('fr-FR') }}</td>
                                <td class="px-6 py-4 text-right space-x-3">
                                    <Link :href="route('applications.show', app.id)" class="text-indigo-600">Voir</Link>
                                    <button v-if="canManage" class="text-green-600" @click="restore(app.id)">Restaurer</button>
                                </td>
                            </tr>
                            <tr v-if="!applications.data.length">
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">Aucune archive.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
