<script setup>
import ScrollReveal from '@/Components/Public/ScrollReveal.vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    job: Object,
});
</script>

<template>
    <Head title="Candidature envoyée" />

    <PublicLayout>
        <div class="flex min-h-[70vh] items-center pt-24 pb-16">
            <div class="mx-auto max-w-lg px-4 text-center sm:px-6">
                <ScrollReveal>
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">Candidature envoyée !</h1>
                    <p class="mt-4 text-slate-600">
                        Merci pour votre candidature au poste de
                        <span class="font-semibold text-slate-900">{{ job.title }}</span>.
                        Notre équipe RH l'examinera et vous contactera sous 15 jours.
                    </p>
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
                </ScrollReveal>
            </div>
        </div>
    </PublicLayout>
</template>
