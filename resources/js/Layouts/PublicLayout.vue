<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isHome = computed(() => page.component === 'Public/Home');
/** Pages réservées au parcours candidat — pas de bouton Espace RH. */
const isCandidatePortal = computed(() =>
    ['Public/Track', 'Public/TrackLookup', 'Public/Jobs/Apply', 'Public/Jobs/ApplySuccess'].includes(page.component),
);
const year = new Date().getFullYear();
const mobileOpen = ref(false);
const scrolled = ref(false);

const navLinks = [
    { href: '#offres', label: 'Offres' },
    { href: '#entreprise', label: 'Entreprise' },
    { href: '#processus', label: 'Processus' },
    { href: '#contact', label: 'Contact' },
];

const onScroll = () => {
    scrolled.value = window.scrollY > 40;
};

onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }));
onUnmounted(() => window.removeEventListener('scroll', onScroll));

const headerClass = computed(() => {
    if (isHome.value && !scrolled.value) {
        return 'border-transparent bg-transparent text-white';
    }
    return 'border-slate-200/80 bg-white/90 shadow-md shadow-slate-900/5 backdrop-blur-xl text-slate-800';
});

const linkClass = computed(() =>
    isHome.value && !scrolled.value
        ? 'text-white/80 hover:bg-white/10 hover:text-white'
        : 'text-slate-600 hover:bg-slate-100 hover:text-brand-600',
);

const logoTextClass = computed(() =>
    isHome.value && !scrolled.value ? 'text-white' : 'text-slate-900',
);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800">
        <header class="fixed top-0 z-50 w-full border-b transition-all duration-500" :class="headerClass">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <Link :href="route('public.home')" class="flex items-center gap-2.5" @click="mobileOpen = false">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white shadow-lg shadow-brand-500/30">E</div>
                    <div class="leading-tight">
                        <span class="block text-sm font-bold tracking-tight" :class="logoTextClass">ELIAKIM</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.15em] text-brand-400">Recrutement</span>
                    </div>
                </Link>

                <nav v-if="!isCandidatePortal" class="hidden items-center gap-1 md:flex">
                    <a v-for="link in navLinks" :key="link.href" :href="link.href" class="rounded-lg px-3.5 py-2 text-sm font-medium transition" :class="linkClass">{{ link.label }}</a>
                </nav>
                <p v-else class="hidden text-xs font-semibold uppercase tracking-wider text-brand-600 sm:block">
                    Portail candidat
                </p>

                <div class="flex items-center gap-2">
                    <Link
                        v-if="!isCandidatePortal"
                        :href="route('public.track.form')"
                        class="hidden rounded-lg px-3 py-2 text-sm font-semibold transition sm:inline-flex"
                        :class="linkClass"
                    >
                        Suivre ma candidature
                    </Link>
                    <Link
                        v-if="isCandidatePortal"
                        :href="route('public.home')"
                        class="hidden rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 sm:inline-flex"
                    >
                        Voir les offres
                    </Link>
                    <Link
                        v-else
                        :href="user ? route('dashboard') : route('login')"
                        class="hidden rounded-lg px-4 py-2 text-sm font-semibold shadow-sm transition sm:inline-flex"
                        :class="isHome && !scrolled ? 'bg-white text-slate-900 hover:bg-brand-50' : 'bg-brand-600 text-white hover:bg-brand-700'"
                    >
                        {{ user ? 'Espace RH' : 'Connexion RH' }}
                    </Link>
                    <button class="inline-flex rounded-lg p-2 md:hidden" :class="linkClass" @click="mobileOpen = !mobileOpen">
                        <svg v-if="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        <svg v-else class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>

            <div v-if="mobileOpen" class="border-t border-slate-100 bg-white px-4 py-3 md:hidden">
                <template v-if="isCandidatePortal">
                    <p class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-brand-600">Portail candidat</p>
                    <Link :href="route('public.track.form')" class="mt-1 block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50" @click="mobileOpen = false">Suivre ma candidature</Link>
                    <Link :href="route('public.home')" class="mt-1 block rounded-lg bg-brand-600 px-3 py-2.5 text-center text-sm font-semibold text-white" @click="mobileOpen = false">Voir les offres</Link>
                </template>
                <template v-else>
                    <a v-for="link in navLinks" :key="link.href" :href="link.href" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50" @click="mobileOpen = false">{{ link.label }}</a>
                    <Link :href="route('public.track.form')" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50" @click="mobileOpen = false">Suivre ma candidature</Link>
                    <Link :href="user ? route('dashboard') : route('login')" class="mt-2 block rounded-lg bg-brand-600 px-3 py-2.5 text-center text-sm font-semibold text-white" @click="mobileOpen = false">{{ user ? 'Espace RH' : 'Connexion RH' }}</Link>
                </template>
            </div>
        </header>

        <main class="flex-1"><slot /></main>

        <footer id="contact" class="bg-slate-950 text-slate-400">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
                <div class="grid gap-10 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-sm font-bold text-white">E</div>
                            <span class="text-lg font-bold text-white">ELIAKIM Recrutement</span>
                        </div>
                        <p class="mt-4 max-w-sm text-sm leading-relaxed">Plateforme de recrutement transparente. Consultez nos offres, découvrez notre processus et contactez notre équipe RH.</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Navigation</p>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li v-for="link in navLinks" :key="link.href"><a :href="link.href" class="transition hover:text-white">{{ link.label }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</p>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="mailto:rh@eliakim-recrutement.fr" class="transition hover:text-white">rh@eliakim-recrutement.fr</a></li>
                            <li>+33 1 23 45 67 89</li>
                            <li>Paris & Lyon</li>
                            <li><Link :href="route('public.track.form')" class="transition hover:text-white">Suivre ma candidature</Link></li>
                            <li><Link :href="route('public.privacy')" class="transition hover:text-white">Confidentialité</Link></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 border-t border-slate-800 pt-8 text-center text-xs text-slate-500">&copy; {{ year }} ELIAKIM — Tous droits réservés</div>
            </div>
        </footer>
    </div>
</template>
