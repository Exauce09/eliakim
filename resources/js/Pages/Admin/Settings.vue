<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    statuses: Array,
    retentionMonths: Number,
    expiredCandidates: Number,
    roles: Array,
    aiEnabled: Boolean,
    aiNote: String,
    matchingStats: Object,
});

const purge = () => {
    if (confirm('Lancer la purge RGPD des candidats expirés ?')) {
        router.post(route('admin.settings.purge'));
    }
};
</script>

<template>
    <Head title="Paramétrage" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-slate-800">Console d'administration</h2>
                <p class="mt-1 text-sm text-slate-500">Workflows, rôles, conformité RGPD</p>
            </div>
        </template>

        <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <FlashMessage />

            <section class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-bold text-emerald-900">Matching local</h3>
                    <span
                        class="rounded-full px-2.5 py-0.5 text-xs font-bold"
                        :class="aiEnabled ? 'bg-emerald-200 text-emerald-900' : 'bg-slate-200 text-slate-600'"
                    >
                        {{ aiEnabled ? 'Actif' : 'Inactif' }}
                    </span>
                </div>
                <p class="mt-2 text-sm text-emerald-900">{{ aiNote }}</p>
                <p class="mt-2 text-xs text-emerald-800">Pas d’API externe. Le texte du CV (PDF/DOCX) est lu uniquement pour le score de matching. Les modèles génératifs restent hors scope.</p>
                <dl v-if="matchingStats" class="mt-4 grid gap-2 sm:grid-cols-3 text-sm">
                    <div class="rounded-lg bg-white/70 px-3 py-2">
                        <dt class="text-xs text-emerald-700">Candidatures scorées</dt>
                        <dd class="font-bold text-emerald-950">{{ matchingStats.scored }}</dd>
                    </div>
                    <div class="rounded-lg bg-white/70 px-3 py-2">
                        <dt class="text-xs text-emerald-700">CV lus</dt>
                        <dd class="font-bold text-emerald-950">
                            {{ matchingStats.cv_parsed }}
                            <span v-if="matchingStats.cv_parsed_pct != null" class="text-xs font-medium">({{ matchingStats.cv_parsed_pct }}%)</span>
                        </dd>
                    </div>
                    <div class="rounded-lg bg-white/70 px-3 py-2">
                        <dt class="text-xs text-amber-700">CV non lus</dt>
                        <dd class="font-bold text-amber-950">{{ matchingStats.cv_not_parsed }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">Workflow (étapes pipeline)</h3>
                    <Link :href="route('admin.users.index')" class="text-sm font-medium text-brand-600">Gérer les utilisateurs →</Link>
                </div>
                <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                    <li v-for="s in statuses" :key="s.id" class="flex items-center gap-3 rounded-lg border border-slate-100 px-3 py-2 text-sm">
                        <span class="h-3 w-3 rounded-full" :style="{ backgroundColor: s.color }" />
                        <span class="font-medium">{{ s.order }}. {{ s.name }}</span>
                        <span class="text-xs text-slate-400">{{ s.slug }}</span>
                    </li>
                </ul>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-slate-900">Rôles métier</h3>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div v-for="r in roles" :key="r.slug" class="rounded-lg border border-slate-100 p-3">
                        <p class="font-semibold text-slate-900">{{ r.label }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ r.desc }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-slate-900">Conformité RGPD</h3>
                <p class="mt-2 text-sm text-slate-600">Conservation des CV : <strong>{{ retentionMonths }} mois</strong></p>
                <p class="mt-1 text-sm text-slate-600">Candidats expirés à purger : <strong>{{ expiredCandidates }}</strong></p>
                <button
                    type="button"
                    class="mt-4 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                    @click="purge"
                >
                    Lancer la purge maintenant
                </button>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
