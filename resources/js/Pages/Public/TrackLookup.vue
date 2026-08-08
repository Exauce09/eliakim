<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    code: '',
});

const submit = () => {
    form.post(route('public.track.lookup'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Suivre ma candidature" />

    <PublicLayout>
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-slate-900 via-brand-950 to-transparent opacity-95" />

            <div class="relative mx-auto max-w-lg px-4 pb-20 pt-28 sm:px-6">
                <div class="flex items-center gap-2 text-brand-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400" />
                    <p class="text-xs font-semibold uppercase tracking-[0.2em]">Portail candidat · ELIAKIM</p>
                </div>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Suivre ma candidature
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-brand-100/90">
                    Saisissez le code reçu après votre candidature (ex. <span class="font-mono">AB12CD34</span>).
                    Aucun compte n’est nécessaire.
                </p>

                <form
                    class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/10"
                    @submit.prevent="submit"
                >
                    <label for="code" class="block text-sm font-medium text-slate-700">Code de suivi</label>
                    <input
                        id="code"
                        v-model="form.code"
                        type="text"
                        required
                        autocomplete="off"
                        spellcheck="false"
                        placeholder="Ex. AB12CD34"
                        class="mt-1.5 block w-full rounded-xl border-slate-200 px-4 py-3 font-mono text-lg uppercase tracking-widest shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    />
                    <InputError :message="form.errors.code" class="mt-1.5" />

                    <button
                        type="submit"
                        class="mt-5 w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700 disabled:opacity-60"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Vérification…' : 'Voir mon suivi' }}
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Pas encore candidat ?
                    <Link :href="route('public.home')" class="font-semibold text-brand-600 hover:text-brand-700">Voir les offres</Link>
                </p>
            </div>
        </div>
    </PublicLayout>
</template>
