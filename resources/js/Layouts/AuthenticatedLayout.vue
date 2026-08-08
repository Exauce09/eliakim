<script setup>
import { computed, ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();
const user = computed(() => page.props.auth.user);
const nav = computed(() => user.value?.nav ?? {});

const homeHref = computed(() => {
    const name = user.value?.home_route ?? 'dashboard';
    return route(name);
});

const roleBadgeClass = computed(() => {
    const map = {
        admin: 'bg-violet-100 text-violet-800',
        recruteur: 'bg-brand-100 text-brand-800',
        manager: 'bg-amber-100 text-amber-800',
        lecteur: 'bg-slate-200 text-slate-700',
    };
    return map[user.value?.primary_role] ?? 'bg-slate-100 text-slate-700';
});
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <nav class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <div class="flex">
                        <div class="flex shrink-0 items-center">
                            <Link :href="homeHref" class="flex items-center gap-2.5">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-600 text-xs font-bold text-white">E</div>
                                <span class="hidden font-bold text-slate-900 sm:block">ELIAKIM <span class="font-normal text-slate-400">RH</span></span>
                            </Link>
                        </div>
                        <div class="hidden space-x-1 sm:-my-px sm:ms-8 sm:flex">
                            <NavLink v-if="nav.dashboard" :href="route('dashboard')" :active="route().current('dashboard')">Tableau de bord</NavLink>
                            <NavLink v-if="nav.pipeline" :href="route('pipeline.index')" :active="route().current('pipeline.*')">Pipeline</NavLink>
                            <NavLink v-if="nav.applications" :href="route('applications.index')" :active="route().current('applications.*')">Candidatures</NavLink>
                            <NavLink v-if="nav.job_postings" :href="route('job-postings.index')" :active="route().current('job-postings.*')">Offres</NavLink>
                            <NavLink v-if="nav.manager" :href="route('manager.index')" :active="route().current('manager.*')">Mes recrutements</NavLink>
                            <NavLink v-if="nav.candidates" :href="route('candidates.index')" :active="route().current('candidates.*')">Candidats</NavLink>
                            <NavLink v-if="nav.archives" :href="route('archives.index')" :active="route().current('archives.*')">Archives</NavLink>
                            <NavLink v-if="nav.admin" :href="route('admin.users.index')" :active="route().current('admin.users.*')">Users</NavLink>
                            <NavLink v-if="nav.admin" :href="route('admin.settings.index')" :active="route().current('admin.settings.*')">Paramètres</NavLink>
                        </div>
                    </div>

                    <div class="hidden sm:ms-6 sm:flex sm:items-center sm:gap-3">
                        <span
                            v-if="user?.role_label"
                            class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide"
                            :class="roleBadgeClass"
                        >
                            {{ user.role_label }}
                        </span>
                        <Link :href="route('public.home')" class="text-xs font-medium text-slate-400 hover:text-brand-600">Site public</Link>
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">
                                        {{ user.name.charAt(0) }}
                                    </span>
                                    {{ user.name }}
                                    <svg class="h-4 w-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                            </template>
                            <template #content>
                                <DropdownLink :href="route('profile.edit')">Profil</DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button">Déconnexion</DropdownLink>
                            </template>
                        </Dropdown>
                    </div>

                    <div class="-me-2 flex items-center sm:hidden">
                        <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center rounded-md p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="border-t border-slate-100 sm:hidden">
                <div class="space-y-1 pb-3 pt-2">
                    <ResponsiveNavLink v-if="nav.dashboard" :href="route('dashboard')" :active="route().current('dashboard')">Tableau de bord</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.pipeline" :href="route('pipeline.index')">Pipeline</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.applications" :href="route('applications.index')" :active="route().current('applications.*')">Candidatures</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.job_postings" :href="route('job-postings.index')" :active="route().current('job-postings.*')">Offres</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.manager" :href="route('manager.index')">Mes recrutements</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.candidates" :href="route('candidates.index')" :active="route().current('candidates.*')">Candidats</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.archives" :href="route('archives.index')" :active="route().current('archives.*')">Archives</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.admin" :href="route('admin.users.index')">Users</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="nav.admin" :href="route('admin.settings.index')">Paramètres</ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('public.home')">Site public</ResponsiveNavLink>
                </div>
                <div class="border-t border-slate-200 pb-3 pt-4">
                    <div class="px-4">
                        <div class="text-base font-medium text-slate-800">{{ user.name }}</div>
                        <div class="text-sm text-slate-500">{{ user.email }}</div>
                        <div v-if="user?.role_label" class="mt-1 text-xs font-semibold uppercase tracking-wide text-brand-600">{{ user.role_label }}</div>
                    </div>
                    <div class="mt-3 space-y-1">
                        <ResponsiveNavLink :href="route('profile.edit')">Profil</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button">Déconnexion</ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>

        <div v-if="user?.is_readonly" class="border-b border-slate-200 bg-slate-100 px-4 py-2 text-center text-xs font-medium text-slate-600">
            Mode lecture seule — vous pouvez consulter les données, sans créer ni modifier.
        </div>
        <div v-else-if="user?.is_manager && !user?.can_manage" class="border-b border-amber-200 bg-amber-50 px-4 py-2 text-center text-xs font-medium text-amber-900">
            Manager — fiches de poste, feedback d’entretien et décision finale d’embauche. La saisie des candidatures reste au RH.
        </div>

        <header v-if="$slots.header" class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main>
            <slot />
        </main>
    </div>
</template>
