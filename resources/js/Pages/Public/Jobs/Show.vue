<script setup>
import ScrollReveal from '@/Components/Public/ScrollReveal.vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    job: Object,
    relatedJobs: Array,
});

const departmentImage = (dept) => {
    const map = {
        Technique: 'https://images.unsplash.com/photo-1517694712202-14dd9538a43f?w=1200&q=80',
        'Ressources Humaines': 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=1200&q=80',
    };
    return map[dept] ?? 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=1200&q=80';
};
</script>

<template>
    <Head :title="`${job.title} — ELIAKIM`" />

    <PublicLayout>
        <!-- Bannière hero -->
        <section class="relative min-h-[280px] overflow-hidden sm:min-h-[320px]">
            <img
                :src="departmentImage(job.department)"
                :alt="job.title"
                class="absolute inset-0 h-full w-full object-cover animate-kenburns"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-950/75 to-slate-950/50" />
            <div class="relative mx-auto max-w-5xl px-4 py-12 sm:px-6 sm:py-16">
                <Link :href="route('public.home')" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-300 transition hover:text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    Retour aux offres
                </Link>
                <div class="mt-6 animate-fade-up">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-bold uppercase tracking-wide text-emerald-300 ring-1 ring-emerald-400/30">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" />
                        Offre ouverte
                    </span>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ job.title }}</h1>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span v-if="job.department" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-3 py-1.5 text-sm text-white backdrop-blur-sm ring-1 ring-white/20">
                            <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16" /></svg>
                            {{ job.department }}
                        </span>
                        <span v-if="job.location" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-3 py-1.5 text-sm text-white backdrop-blur-sm ring-1 ring-white/20">
                            <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            {{ job.location }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <ScrollReveal>
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="px-6 py-8 sm:px-8">
                                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Description du poste</h2>
                                <p class="mt-4 whitespace-pre-line text-base leading-relaxed text-slate-600">{{ job.description }}</p>
                            </div>
                        </article>
                    </ScrollReveal>
                </div>

                <div class="space-y-5">
                    <ScrollReveal :delay="100">
                        <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                            <h3 class="font-semibold text-slate-900">Intéressé(e) ?</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                Postulez en ligne en quelques minutes. Joignez votre CV au format PDF, DOC ou DOCX.
                            </p>
                            <Link
                                :href="route('public.jobs.apply', job.id)"
                                class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 transition hover:scale-[1.02] hover:bg-brand-700"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Postuler en ligne
                            </Link>
                            <p class="mt-4 text-center text-xs text-slate-400">
                                Publiée le {{ new Date(job.created_at).toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                            </p>
                        </div>
                    </ScrollReveal>

                    <ScrollReveal :delay="200">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <h3 class="text-sm font-semibold text-slate-700">Processus</h3>
                            <ol class="mt-3 space-y-2.5 text-sm text-slate-500">
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-100 text-[10px] font-bold text-brand-700">1</span> Candidature reçue</li>
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-100 text-[10px] font-bold text-brand-700">2</span> Présélection</li>
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-100 text-[10px] font-bold text-brand-700">3</span> Entretien</li>
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-100 text-[10px] font-bold text-brand-700">4</span> Décision</li>
                            </ol>
                        </div>
                    </ScrollReveal>
                </div>
            </div>

            <div v-if="relatedJobs.length" class="mt-14">
                <ScrollReveal>
                    <h2 class="text-lg font-bold text-slate-900">Offres similaires</h2>
                </ScrollReveal>
                <div class="mt-5 grid gap-4 sm:grid-cols-3">
                    <ScrollReveal v-for="(related, i) in relatedJobs" :key="related.id" :delay="i * 80">
                        <Link
                            :href="route('public.jobs.show', related.id)"
                            class="group block rounded-xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md"
                        >
                            <h3 class="font-semibold text-slate-900 group-hover:text-brand-600">{{ related.title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ related.department }} · {{ related.location }}</p>
                        </Link>
                    </ScrollReveal>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
