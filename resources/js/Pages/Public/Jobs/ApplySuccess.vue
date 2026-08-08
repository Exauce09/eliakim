<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    job: Object,
    trackingToken: { type: String, default: null },
    trackingCode: { type: String, default: null },
});

const trackUrl = computed(() =>
    props.trackingToken ? route('public.track', props.trackingToken) : null,
);

const formattedCode = computed(() => {
    if (!props.trackingCode) return null;
    const c = props.trackingCode.toUpperCase();
    return c.length === 8 ? `${c.slice(0, 4)}-${c.slice(4)}` : c;
});
</script>

<template>
    <Head title="Candidature envoyée" />

    <PublicLayout>
        <div class="flex min-h-[70vh] items-center pt-24 pb-16">
            <div class="mx-auto max-w-lg px-4 text-center sm:px-6">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">Candidature envoyée !</h1>
                <p class="mt-4 text-slate-600">
                    Merci pour votre candidature au poste de
                    <span class="font-semibold text-slate-900">{{ job.title }}</span>.
                    Votre dossier a bien été reçu et sera examiné par notre équipe.
                </p>

                <div v-if="trackingCode" class="mt-6 rounded-2xl border-2 border-brand-300 bg-brand-50 p-5 text-left shadow-sm">
                    <p class="text-sm font-bold text-brand-900">Votre code de suivi</p>
                    <p class="mt-1 text-sm text-brand-800">
                        Conservez ce code. Sur le site, allez dans
                        <strong>Suivre ma candidature</strong> et saisissez-le.
                    </p>
                    <p class="mt-4 rounded-xl bg-white px-4 py-3 text-center font-mono text-2xl font-bold tracking-[0.2em] text-brand-900 shadow-sm">
                        {{ formattedCode }}
                    </p>
                    <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                        <Link
                            v-if="trackUrl"
                            :href="trackUrl"
                            class="inline-flex flex-1 items-center justify-center rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700"
                        >
                            Ouvrir mon suivi maintenant →
                        </Link>
                        <Link
                            :href="route('public.track.form')"
                            class="inline-flex flex-1 items-center justify-center rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm font-semibold text-brand-800 transition hover:bg-brand-50"
                        >
                            Page saisie du code
                        </Link>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                    <Link
                        :href="route('public.home')"
                        class="inline-flex items-center justify-center rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700"
                    >
                        Voir les autres offres
                    </Link>
                    <Link
                        :href="route('public.jobs.show', job.id)"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Retour à l'offre
                    </Link>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
