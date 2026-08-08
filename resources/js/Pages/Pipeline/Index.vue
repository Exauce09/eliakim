<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import MatchScoreBadge from '@/Components/MatchScoreBadge.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    columns: Array,
    canManage: Boolean,
});
</script>

<template>
    <Head title="Pipeline" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-800">Pipeline de recrutement</h2>
                    <p class="mt-1 text-sm text-slate-500">Vue kanban des candidatures actives</p>
                </div>
                <Link v-if="canManage" :href="route('applications.create')" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Saisie manuelle</Link>
            </div>
        </template>

        <div class="overflow-x-auto py-8">
            <div class="mx-auto flex min-w-max gap-4 px-4 sm:px-6 lg:px-8">
                <div
                    v-for="col in columns"
                    :key="col.id"
                    class="w-72 shrink-0 rounded-xl border border-slate-200 bg-slate-100/80"
                >
                    <div class="flex items-center justify-between border-b border-slate-200 px-3 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full" :style="{ backgroundColor: col.color }" />
                            <h3 class="text-sm font-bold text-slate-800">{{ col.name }}</h3>
                        </div>
                        <span class="rounded-full bg-white px-2 py-0.5 text-xs font-semibold text-slate-600">{{ col.applications.length }}</span>
                    </div>
                    <div class="space-y-2 p-2">
                        <Link
                            v-for="app in col.applications"
                            :key="app.id"
                            :href="route('applications.show', app.id)"
                            class="block rounded-lg border border-slate-200 bg-white p-3 shadow-sm transition hover:border-brand-300 hover:shadow"
                        >
                            <p class="text-sm font-semibold text-slate-900">{{ app.candidate?.first_name }} {{ app.candidate?.last_name }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ app.job?.title }}</p>
                            <div class="mt-2 flex items-center justify-between gap-2">
                                <p class="text-[11px] text-slate-400">{{ new Date(app.applied_at).toLocaleDateString('fr-FR') }}</p>
                                <MatchScoreBadge :score="app.match_score" compact />
                            </div>
                        </Link>
                        <p v-if="!col.applications.length" class="px-2 py-6 text-center text-xs text-slate-400">Aucune candidature</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
