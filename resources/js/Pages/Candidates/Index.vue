<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({ candidates: Object, filters: Object });

const search = ref(props.filters.search ?? '');

watch(search, (value) => {
    router.get(route('candidates.index'), { search: value }, { preserveState: true, replace: true });
});
</script>

<template>
    <Head title="Candidats" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Candidats</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="mb-6">
                    <input v-model="search" type="text" placeholder="Rechercher un candidat..." class="w-full max-w-md rounded-md border-gray-300 shadow-sm md:w-96" />
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Nom</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Candidatures</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="c in candidates.data" :key="c.id">
                                <td class="px-6 py-4 font-medium">{{ c.first_name }} {{ c.last_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ c.email }}</td>
                                <td class="px-6 py-4 text-sm">{{ c.applications_count }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="route('candidates.show', c.id)" class="text-indigo-600 hover:text-indigo-900">Voir</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
