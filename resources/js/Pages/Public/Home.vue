<script setup>
import AnimatedCounter from '@/Components/Public/AnimatedCounter.vue';
import JobTicker from '@/Components/Public/JobTicker.vue';
import ScrollReveal from '@/Components/Public/ScrollReveal.vue';
import TestimonialCarousel from '@/Components/Public/TestimonialCarousel.vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const props = defineProps({
    jobPostings: Array,
    stats: Object,
    filters: Object,
    departments: Array,
    locations: Array,
});

const localFilters = ref({
    search: props.filters?.search ?? '',
    department: props.filters?.department ?? '',
    location: props.filters?.location ?? '',
});

let debounceTimer = null;
watch(localFilters, (value) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        router.get(route('public.home'), value, { preserveState: true, replace: true, preserveScroll: true });
    }, 300);
}, { deep: true });

const heroSlides = [
    {
        image: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1400&q=80',
        alt: 'Équipe collaborative',
        tag: 'Collaboration',
    },
    {
        image: 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1400&q=80',
        alt: 'Bureau moderne',
        tag: 'Innovation',
    },
    {
        image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1400&q=80',
        alt: 'Réunion d\'équipe',
        tag: 'Croissance',
    },
];

const currentSlide = ref(0);
let slideInterval = null;

onMounted(() => {
    slideInterval = setInterval(() => {
        currentSlide.value = (currentSlide.value + 1) % heroSlides.length;
    }, 5000);
});

onUnmounted(() => clearInterval(slideInterval));

const steps = [
    { num: '01', title: 'Candidature reçue', desc: 'Votre dossier est enregistré et étudié par notre équipe RH.', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' },
    { num: '02', title: 'Présélection', desc: 'Analyse du profil et des compétences par rapport au poste.', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4' },
    { num: '03', title: 'Entretien', desc: 'Échange avec le recruteur et le manager concerné.', icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z' },
    { num: '04', title: 'Décision', desc: 'Proposition d\'embauche ou retour constructif sous 15 jours.', icon: 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z' },
];

const gallery = [
    { src: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&q=80', alt: 'Entretien professionnel' },
    { src: 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=600&q=80', alt: 'Équipe au travail' },
    { src: 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&q=80', alt: 'Espace de coworking' },
];

const values = [
    { title: 'Transparence', desc: 'Un processus clair à chaque étape.', color: 'from-blue-500 to-blue-600', icon: 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' },
    { title: 'Réactivité', desc: 'Réponse sous 15 jours garantie.', color: 'from-emerald-500 to-emerald-600', icon: 'M13 10V3L4 14h7v7l9-11h-7z' },
    { title: 'Équité', desc: 'Chaque candidature traitée équitablement.', color: 'from-violet-500 to-violet-600', icon: 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3' },
];

const resetFilters = () => {
    localFilters.value = { search: '', department: '', location: '' };
};

const tickerItems = computed(() => {
    if (props.jobPostings.length) {
        return props.jobPostings.map((j) => `${j.title}${j.location ? ' · ' + j.location : ''}`);
    }
    return ['Recrutement transparent', 'Réponse sous 15 jours', 'ELIAKIM Recrutement', 'Paris & Lyon'];
});

const faqs = [
    { q: 'Comment postuler à une offre ?', a: 'Consultez le détail de l\'offre et cliquez sur « Postuler en ligne » pour remplir le formulaire et joindre votre CV.' },
    { q: 'Quel est le délai de réponse ?', a: 'Nous nous engageons à vous répondre sous 15 jours après chaque étape clé du processus de recrutement.' },
    { q: 'Puis-je postuler à plusieurs offres ?', a: 'Oui, vous pouvez candidater à plusieurs postes. Chaque candidature est étudiée individuellement par notre équipe RH.' },
];

const openFaq = ref(null);

const departmentImage = (dept) => {
    const map = {
        Technique: 'https://images.unsplash.com/photo-1517694712202-14dd9538a43f?w=800&q=80',
        'Ressources Humaines': 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=800&q=80',
    };
    return map[dept] ?? 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=800&q=80';
};
</script>

<template>
    <Head title="Offres d'emploi — ELIAKIM Recrutement" />

    <PublicLayout>
        <!-- Hero avec carrousel d'images -->
        <section class="relative min-h-[90vh] overflow-hidden bg-slate-950 text-white">
            <!-- Images carrousel -->
            <div v-for="(slide, i) in heroSlides" :key="i" class="absolute inset-0 transition-opacity duration-1000" :class="currentSlide === i ? 'opacity-100' : 'opacity-0'">
                <img :src="slide.image" :alt="slide.alt" class="h-full w-full object-cover animate-kenburns" />
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-950/40" />
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-slate-950/30" />
            </div>

            <!-- Formes flottantes -->
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -right-20 top-20 h-72 w-72 animate-float rounded-full bg-brand-500/20 blur-3xl" />
                <div class="absolute -left-10 bottom-32 h-56 w-56 animate-float-slow rounded-full bg-indigo-500/15 blur-3xl" style="animation-delay: 1s" />
                <div class="absolute right-1/4 top-1/3 h-32 w-32 animate-float rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm" style="animation-delay: 0.5s" />
            </div>

            <div class="relative mx-auto flex min-h-[90vh] max-w-6xl flex-col justify-center px-4 py-24 sm:px-6">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="animate-fade-up">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-medium text-white backdrop-blur-md">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75" />
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                            </span>
                            {{ stats.open_jobs }} poste{{ stats.open_jobs > 1 ? 's' : '' }} disponible{{ stats.open_jobs > 1 ? 's' : '' }}
                        </div>
                        <h1 class="mt-6 text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl xl:text-6xl">
                            Construisez votre
                            <span class="mt-1 block bg-gradient-to-r from-brand-300 via-indigo-300 to-purple-300 bg-clip-text text-transparent">avenir professionnel</span>
                        </h1>
                        <p class="mt-5 max-w-lg text-lg leading-relaxed text-slate-300">
                            Découvrez nos opportunités, notre culture et un processus de recrutement pensé pour vous.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="#offres" class="group inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-semibold text-slate-900 shadow-xl shadow-black/20 transition hover:scale-105 hover:bg-brand-50">
                                Voir les offres
                                <svg class="h-4 w-4 transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                            </a>
                            <a href="#entreprise" class="inline-flex items-center rounded-xl border border-white/25 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/15">
                                Notre entreprise
                            </a>
                        </div>
                        <!-- Indicateurs carrousel -->
                        <div class="mt-10 flex items-center gap-2">
                            <button
                                v-for="(_, i) in heroSlides"
                                :key="i"
                                class="h-1.5 rounded-full transition-all duration-500"
                                :class="currentSlide === i ? 'w-8 bg-white' : 'w-3 bg-white/40 hover:bg-white/60'"
                                @click="currentSlide = i"
                            />
                            <span class="ml-3 text-xs text-slate-400">{{ heroSlides[currentSlide].tag }}</span>
                        </div>
                    </div>

                    <!-- Stats animées -->
                    <div class="grid grid-cols-2 gap-4 animate-slide-left" style="animation-delay: 0.2s">
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-6 backdrop-blur-md transition hover:scale-105 hover:bg-white/15">
                            <p class="text-4xl font-bold"><AnimatedCounter :value="stats.open_jobs" /></p>
                            <p class="mt-1 text-sm text-slate-300">Offres actives</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-6 backdrop-blur-md transition hover:scale-105 hover:bg-white/15">
                            <p class="text-4xl font-bold"><AnimatedCounter :value="stats.departments" /></p>
                            <p class="mt-1 text-sm text-slate-300">Départements</p>
                        </div>
                        <div class="col-span-2 overflow-hidden rounded-2xl border border-brand-400/30 bg-gradient-to-r from-brand-600/30 to-indigo-600/30 p-6 backdrop-blur-md">
                            <div class="flex items-center gap-4">
                                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=100&q=80" alt="RH" class="h-14 w-14 rounded-xl object-cover ring-2 ring-white/20" />
                                <div>
                                    <p class="font-semibold">Réponse sous 15 jours</p>
                                    <p class="text-sm text-brand-200">Engagement transparence à chaque étape</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll indicator -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
                <a href="#offres" class="flex flex-col items-center gap-1 text-xs text-slate-400 hover:text-white">
                    <span>Défiler</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                </a>
            </div>
        </section>

        <!-- Bandeau défilant dynamique -->
        <JobTicker :items="tickerItems" />

        <!-- Offres -->
        <section id="offres" class="scroll-mt-20 bg-slate-50 py-20 sm:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <ScrollReveal>
                    <div class="text-center">
                        <span class="inline-block rounded-full bg-brand-100 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-brand-700">Opportunités</span>
                        <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Offres d'emploi</h2>
                        <p class="mt-3 text-slate-500">Trouvez le poste qui vous correspond</p>
                    </div>
                </ScrollReveal>

                <ScrollReveal :delay="100">
                    <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                        <div class="grid gap-3 sm:grid-cols-4">
                            <div class="sm:col-span-2">
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                    <input v-model="localFilters.search" type="text" placeholder="Rechercher un poste..." class="w-full rounded-xl border-slate-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-brand-500 focus:ring-brand-500" />
                                </div>
                            </div>
                            <select v-model="localFilters.department" class="rounded-xl border-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500">
                                <option value="">Tous les départements</option>
                                <option v-for="d in departments" :key="d" :value="d">{{ d }}</option>
                            </select>
                            <select v-model="localFilters.location" class="rounded-xl border-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500">
                                <option value="">Tous les lieux</option>
                                <option v-for="l in locations" :key="l" :value="l">{{ l }}</option>
                            </select>
                        </div>
                        <div v-if="localFilters.search || localFilters.department || localFilters.location" class="mt-3 flex justify-between">
                            <p class="text-sm text-slate-500">{{ jobPostings.length }} résultat(s)</p>
                            <button class="text-sm font-medium text-brand-600" @click="resetFilters">Réinitialiser</button>
                        </div>
                    </div>
                </ScrollReveal>

                <TransitionGroup
                    v-if="jobPostings.length"
                    name="job-list"
                    tag="div"
                    class="mt-10 grid gap-6 sm:grid-cols-2"
                >
                    <ScrollReveal v-for="(job, index) in jobPostings" :key="job.id" :delay="index * 80">
                        <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl hover:shadow-brand-500/10">
                            <div class="relative h-40 overflow-hidden">
                                <img :src="departmentImage(job.department)" :alt="job.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-110" />
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent" />
                                <span class="absolute right-3 top-3 rounded-full bg-emerald-500 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white shadow">Ouverte</span>
                                <h3 class="absolute bottom-3 left-4 right-4 text-lg font-bold text-white">{{ job.title }}</h3>
                            </div>
                            <div class="p-5">
                                <div class="flex flex-wrap gap-2">
                                    <span v-if="job.department" class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ job.department }}</span>
                                    <span v-if="job.location" class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ job.location }}</span>
                                </div>
                                <p class="mt-3 text-sm leading-relaxed text-slate-500 line-clamp-2">{{ job.description }}</p>
                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                                    <span class="text-xs text-slate-400">{{ new Date(job.created_at).toLocaleDateString('fr-FR') }}</span>
                                    <Link :href="route('public.jobs.show', job.id)" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 transition group-hover:gap-2">
                                        Détails <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                    </Link>
                                </div>
                            </div>
                        </article>
                    </ScrollReveal>
                </TransitionGroup>

                <ScrollReveal v-else>
                    <div class="mt-10 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                        <p class="text-lg font-medium text-slate-700">Aucune offre trouvée</p>
                        <button class="mt-4 text-sm font-semibold text-brand-600" @click="resetFilters">Voir toutes les offres</button>
                    </div>
                </ScrollReveal>
            </div>
        </section>

        <!-- Entreprise avec galerie -->
        <section id="entreprise" class="scroll-mt-20 overflow-hidden bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <ScrollReveal direction="left">
                        <span class="text-xs font-semibold uppercase tracking-widest text-brand-600">Qui sommes-nous</span>
                        <h2 class="mt-3 text-3xl font-bold text-slate-900 sm:text-4xl">Une équipe engagée pour vos talents</h2>
                        <p class="mt-4 leading-relaxed text-slate-600">
                            ELIAKIM accompagne les entreprises dans le recrutement de profils qualifiés avec transparence et professionnalisme.
                        </p>
                        <div class="mt-8 grid gap-4">
                            <div v-for="v in values" :key="v.title" class="flex items-center gap-4 rounded-xl border border-slate-100 p-4 transition hover:border-brand-200 hover:shadow-md">
                                <div :class="`flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br ${v.color} text-white shadow-lg`">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="v.icon" /></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">{{ v.title }}</p>
                                    <p class="text-sm text-slate-500">{{ v.desc }}</p>
                                </div>
                            </div>
                        </div>
                    </ScrollReveal>

                    <ScrollReveal direction="right" :delay="150">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-3">
                                <div class="overflow-hidden rounded-2xl shadow-lg">
                                    <img :src="gallery[0].src" :alt="gallery[0].alt" class="h-48 w-full object-cover transition duration-500 hover:scale-110" />
                                </div>
                                <div class="overflow-hidden rounded-2xl shadow-lg">
                                    <img :src="gallery[1].src" :alt="gallery[1].alt" class="h-32 w-full object-cover transition duration-500 hover:scale-110" />
                                </div>
                            </div>
                            <div class="space-y-3 pt-8">
                                <div class="overflow-hidden rounded-2xl shadow-lg">
                                    <img :src="gallery[2].src" :alt="gallery[2].alt" class="h-32 w-full object-cover transition duration-500 hover:scale-110" />
                                </div>
                                <div class="overflow-hidden rounded-2xl bg-gradient-to-br from-brand-600 to-indigo-700 p-6 text-white shadow-lg">
                                    <p class="text-3xl font-bold"><AnimatedCounter :value="stats.open_jobs" suffix="+" /></p>
                                    <p class="mt-1 text-sm text-brand-200">Postes ouverts actuellement</p>
                                </div>
                            </div>
                        </div>
                    </ScrollReveal>
                </div>
            </div>
        </section>

        <!-- Processus animé -->
        <section id="processus" class="relative scroll-mt-20 overflow-hidden bg-slate-950 py-20 text-white sm:py-24">
            <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 20% 50%, #4f46e5 0%, transparent 50%), radial-gradient(circle at 80% 50%, #7c3aed 0%, transparent 50%)" />
            <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
                <ScrollReveal>
                    <div class="text-center">
                        <span class="text-xs font-semibold uppercase tracking-widest text-brand-400">Comment ça marche</span>
                        <h2 class="mt-3 text-3xl font-bold sm:text-4xl">Notre processus</h2>
                    </div>
                </ScrollReveal>
                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <ScrollReveal v-for="(step, i) in steps" :key="step.num" :delay="i * 100">
                        <div class="group relative rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm transition hover:border-brand-400/50 hover:bg-white/10">
                            <div v-if="i < steps.length - 1" class="absolute -right-3 top-1/2 z-10 hidden h-0.5 w-6 bg-brand-500/50 lg:block" />
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-500/20 text-brand-300 transition group-hover:scale-110 group-hover:bg-brand-500/30">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" :d="step.icon" /></svg>
                            </div>
                            <span class="mt-4 block text-xs font-bold text-brand-400">{{ step.num }}</span>
                            <h3 class="mt-1 font-semibold">{{ step.title }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ step.desc }}</p>
                        </div>
                    </ScrollReveal>
                </div>
            </div>
        </section>

        <!-- Témoignages -->
        <section class="bg-gradient-to-b from-white to-slate-50 py-20 sm:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <ScrollReveal>
                    <div class="text-center">
                        <span class="text-xs font-semibold uppercase tracking-widest text-brand-600">Témoignages</span>
                        <h2 class="mt-3 text-3xl font-bold text-slate-900">Ils nous font confiance</h2>
                    </div>
                </ScrollReveal>
                <ScrollReveal :delay="150">
                    <div class="mt-12">
                        <TestimonialCarousel />
                    </div>
                </ScrollReveal>
            </div>
        </section>

        <!-- FAQ -->
        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-3xl px-4 sm:px-6">
                <ScrollReveal>
                    <div class="text-center">
                        <span class="text-xs font-semibold uppercase tracking-widest text-brand-600">FAQ</span>
                        <h2 class="mt-3 text-3xl font-bold text-slate-900">Questions fréquentes</h2>
                    </div>
                </ScrollReveal>
                <div class="mt-10 space-y-3">
                    <ScrollReveal v-for="(faq, i) in faqs" :key="i" :delay="i * 80">
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 transition hover:border-brand-200">
                            <button
                                class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-semibold text-slate-900"
                                @click="openFaq = openFaq === i ? null : i"
                            >
                                {{ faq.q }}
                                <svg class="h-5 w-5 shrink-0 text-brand-600 transition-transform duration-300" :class="openFaq === i ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <Transition
                                enter-active-class="transition duration-300 ease-out"
                                enter-from-class="opacity-0 max-h-0"
                                enter-to-class="opacity-100 max-h-40"
                                leave-active-class="transition duration-200 ease-in"
                                leave-from-class="opacity-100 max-h-40"
                                leave-to-class="opacity-0 max-h-0"
                            >
                                <div v-if="openFaq === i" class="overflow-hidden px-5 pb-4">
                                    <p class="text-sm leading-relaxed text-slate-600">{{ faq.a }}</p>
                                </div>
                            </Transition>
                        </div>
                    </ScrollReveal>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <ScrollReveal>
                <div class="relative overflow-hidden rounded-3xl">
                    <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1200&q=80" alt="Équipe" class="absolute inset-0 h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-slate-900/80" />
                    <div class="relative flex flex-col items-start justify-between gap-6 p-8 sm:flex-row sm:items-center sm:p-12">
                        <div class="text-white">
                            <p class="text-sm font-semibold text-brand-300">Espace recruteur</p>
                            <h2 class="mt-1 text-2xl font-bold">Gérez vos candidatures</h2>
                            <p class="mt-2 text-slate-300">Tableau de bord, suivi CV et pipeline complet.</p>
                        </div>
                        <Link :href="route('login')" class="shrink-0 rounded-xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:scale-105 hover:bg-brand-50">
                            Connexion RH
                        </Link>
                    </div>
                </div>
            </ScrollReveal>
        </section>
    </PublicLayout>
</template>

<style scoped>
.job-list-enter-active,
.job-list-leave-active {
    transition: all 0.4s ease;
}
.job-list-enter-from {
    opacity: 0;
    transform: translateY(20px);
}
.job-list-leave-to {
    opacity: 0;
    transform: scale(0.95);
}
</style>
