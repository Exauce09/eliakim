<script setup>
import ApplicationForm from '@/Components/Public/ApplicationForm.vue';
import ScrollReveal from '@/Components/Public/ScrollReveal.vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    job: Object,
    retentionMonths: { type: Number, default: 24 },
});
</script>

<template>
    <Head :title="`Postuler — ${job.title}`" />

    <PublicLayout>
        <section class="bg-gradient-to-br from-slate-900 via-brand-950 to-slate-900 pt-24 pb-12 text-white">
            <div class="mx-auto max-w-3xl px-4 sm:px-6">
                <Link
                    :href="route('public.jobs.show', job.id)"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-300 transition hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    Retour à l'offre
                </Link>
                <h1 class="mt-6 text-3xl font-bold tracking-tight sm:text-4xl">Postuler</h1>
                <p class="mt-3 text-lg text-slate-300">{{ job.title }}</p>
                <div v-if="job.department || job.location" class="mt-4 flex flex-wrap gap-2">
                    <span v-if="job.department" class="rounded-lg bg-white/10 px-3 py-1 text-sm ring-1 ring-white/20">{{ job.department }}</span>
                    <span v-if="job.location" class="rounded-lg bg-white/10 px-3 py-1 text-sm ring-1 ring-white/20">{{ job.location }}</span>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14">
            <ScrollReveal>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-lg font-semibold text-slate-900">Votre candidature</h2>
                    <p class="mt-1 text-sm text-slate-500">Remplissez le formulaire ci-dessous. Notre équipe RH vous répondra sous 15 jours.</p>
                    <div class="mt-8">
                        <ApplicationForm
                            :job="job"
                            :submit-route="route('public.jobs.apply.store', job.id)"
                            :retention-months="retentionMonths"
                        />
                    </div>
                </div>
            </ScrollReveal>
        </div>
    </PublicLayout>
</template>
