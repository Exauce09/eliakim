<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen">
        <!-- Panneau branding -->
        <div class="hidden w-1/2 flex-col justify-between bg-gradient-to-br from-slate-900 via-brand-900 to-brand-800 p-12 text-white lg:flex">
            <Link :href="route('public.home')" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-lg font-bold ring-1 ring-white/20">E</div>
                <div>
                    <p class="font-bold tracking-tight">ELIAKIM</p>
                    <p class="text-xs uppercase tracking-widest text-brand-300">Recrutement</p>
                </div>
            </Link>
            <div>
                <h2 class="text-3xl font-bold leading-tight">Gérez vos candidatures<br /><span class="text-brand-300">en toute simplicité</span></h2>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-300">
                    Tri, suivi et archivage des CV. Tableau de bord analytique et pipeline de recrutement complet.
                </p>
            </div>
            <p class="text-xs text-slate-500">&copy; {{ new Date().getFullYear() }} ELIAKIM Recrutement</p>
        </div>

        <!-- Formulaire -->
        <div class="flex w-full flex-col items-center justify-center bg-slate-50 px-6 py-12 lg:w-1/2">
            <Link :href="route('public.home')" class="mb-8 flex items-center gap-2 lg:hidden">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">E</div>
                <span class="font-bold text-slate-900">ELIAKIM</span>
            </Link>
            <div class="w-full max-w-md">
                <slot />
            </div>
        </div>
    </div>
</template>
