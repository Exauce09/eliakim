<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    application: Object,
    token: String,
});

const isHired = computed(() => props.application.status?.slug === 'embauche');
const isRefused = computed(() => props.application.status?.slug === 'refuse');

const formatLongDate = (value) => {
    if (!value) return null;
    return new Date(value).toLocaleDateString('fr-FR', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};

const statusMessage = computed(() => {
    const slug = props.application.status?.slug;
    const map = {
        recue: 'Votre dossier a bien été reçu. Notre équipe l’examine actuellement.',
        preselection: 'Vous êtes en présélection. Nous reviendrons vers vous prochainement.',
        entretien: 'Un entretien est prévu dans le processus. Surveillez vos emails.',
        offre: 'Une proposition est en cours. L’équipe RH vous contactera.',
        embauche: 'Félicitations — vous avez été retenu(e) pour ce poste.',
        refuse: 'Nous avons poursuivi avec un autre profil pour ce poste.',
    };
    return map[slug] ?? 'Votre candidature est en cours de traitement.';
});
</script>

<template>
    <Head title="Suivi de candidature" />

    <PublicLayout>
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-slate-900 via-brand-950 to-transparent opacity-95" />

            <div class="relative mx-auto max-w-3xl px-4 pb-20 pt-28 sm:px-6">
                <div class="flex items-center gap-2 text-brand-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400" />
                    <p class="text-xs font-semibold uppercase tracking-[0.2em]">Portail candidat · ELIAKIM</p>
                </div>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Suivi de candidature
                </h1>
                <p class="mt-2 text-base text-slate-300">
                    <span v-if="application.candidate">{{ application.candidate.first_name }} {{ application.candidate.last_name }} · </span>
                    {{ application.job?.title }}
                    <span v-if="application.job?.location"> · {{ application.job.location }}</span>
                </p>

                <!-- Status card -->
                <div class="mt-10 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xl shadow-slate-900/10">
                    <div class="border-b border-slate-100 bg-slate-50 px-6 py-4 sm:px-8">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Statut actuel</p>
                                <p class="mt-1 text-2xl font-bold text-slate-900">{{ application.status?.name }}</p>
                            </div>
                            <span
                                class="inline-flex rounded-full px-3.5 py-1.5 text-xs font-bold uppercase tracking-wide text-white"
                                :style="{ backgroundColor: application.status?.color || '#64748b' }"
                            >
                                {{ application.status?.name }}
                            </span>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ statusMessage }}</p>
                    </div>

                    <div class="grid gap-0 sm:grid-cols-2">
                        <div class="border-b border-slate-100 px-6 py-5 sm:border-b-0 sm:border-r sm:px-8">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Candidature déposée</p>
                            <p class="mt-1.5 text-sm font-medium text-slate-800">{{ formatLongDate(application.applied_at) }}</p>
                        </div>
                        <div class="px-6 py-5 sm:px-8">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Poste</p>
                            <p class="mt-1.5 text-sm font-medium text-slate-800">{{ application.job?.title }}</p>
                            <p v-if="application.job?.department" class="mt-0.5 text-xs text-slate-500">{{ application.job.department }}</p>
                        </div>
                    </div>
                </div>

                <!-- Hired: start date -->
                <div
                    v-if="isHired"
                    class="mt-6 overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-white p-6 shadow-sm sm:p-8"
                >
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Décision d’embauche</p>
                    <h2 class="mt-2 text-xl font-bold text-emerald-950">Bienvenue dans l’équipe</h2>
                    <p class="mt-2 text-sm text-emerald-900/80">
                        Votre candidature a été acceptée pour le poste de
                        <strong>{{ application.job?.title }}</strong>.
                    </p>
                    <div v-if="application.start_date" class="mt-5 inline-flex flex-col rounded-xl bg-white px-5 py-4 shadow-sm ring-1 ring-emerald-100">
                        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Date de début</span>
                        <span class="mt-1 text-lg font-bold capitalize text-slate-900">{{ formatLongDate(application.start_date) }}</span>
                    </div>
                    <p v-else class="mt-4 text-sm font-medium text-emerald-800">
                        La date de début de travail vous sera communiquée prochainement par l’équipe RH.
                    </p>
                </div>

                <div
                    v-else-if="isRefused"
                    class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-600 shadow-sm"
                >
                    Merci pour l’intérêt porté à ELIAKIM. Nous conservons votre profil conformément à notre politique de confidentialité.
                </div>

                <!-- Timeline -->
                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Historique du dossier</h2>
                    <ol class="relative mt-6 space-y-0 border-l border-slate-200">
                        <li
                            v-for="(h, i) in application.history"
                            :key="i"
                            class="relative pb-6 pl-6 last:pb-0"
                        >
                            <span class="absolute -left-1.5 top-1.5 h-3 w-3 rounded-full border-2 border-white bg-brand-500 shadow" />
                            <p class="text-sm font-semibold text-slate-900">{{ h.to }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ new Date(h.at).toLocaleString('fr-FR') }}</p>
                            <p v-if="h.comment" class="mt-1 text-xs text-slate-500">{{ h.comment }}</p>
                        </li>
                    </ol>
                </div>

                <div v-if="application.cover_letter" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Votre lettre de motivation</h2>
                    <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ application.cover_letter }}</p>
                </div>

                <p class="mt-10 text-center text-xs text-slate-400">
                    <span v-if="application.tracking_code">
                        Votre code :
                        <span class="font-mono font-semibold text-slate-600">{{ application.tracking_code }}</span>
                        — retrouvez-le via
                        <Link :href="route('public.track.form')" class="font-medium text-brand-600 hover:underline">Suivre ma candidature</Link>.
                    </span>
                    <span v-else>Conservez votre code de suivi pour revenir sur cette page.</span>
                    <br>
                    <Link :href="route('public.privacy')" class="font-medium text-brand-600 hover:underline">Politique de confidentialité</Link>
                </p>
            </div>
        </div>
    </PublicLayout>
</template>
