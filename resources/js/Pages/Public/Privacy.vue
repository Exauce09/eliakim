<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    retentionMonths: { type: Number, default: 24 },
});
</script>

<template>
    <Head title="Politique de confidentialité" />

    <PublicLayout>
        <div class="mx-auto max-w-3xl px-4 pb-16 pt-24 sm:px-6">
            <Link :href="route('public.home')" class="text-sm font-medium text-brand-600 hover:underline">← Retour à l'accueil</Link>
            <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">Politique de confidentialité</h1>
            <p class="mt-3 text-slate-500">Dernière mise à jour : juillet 2026</p>

            <div class="prose prose-slate mt-10 max-w-none space-y-6 text-sm leading-relaxed text-slate-600">
                <section>
                    <h2 class="text-lg font-semibold text-slate-900">Responsable du traitement</h2>
                    <p>ELIAKIM Recrutement traite vos données dans le cadre de la gestion des candidatures (rh@eliakim-recrutement.fr).</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-slate-900">Données collectées</h2>
                    <p>Identité, coordonnées, compétences, CV et informations liées au poste auquel vous candidatez.</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-slate-900">Finalité</h2>
                    <p>Étudier votre candidature, vous contacter et assurer le suivi du processus de recrutement.</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-slate-900">Base légale</h2>
                    <p>Votre consentement explicite lors de la soumission du formulaire de candidature, ainsi que l'intérêt légitime lié au recrutement.</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-slate-900">Durée de conservation</h2>
                    <p>
                        Les données et CV sont conservés pendant <strong>{{ retentionMonths }} mois</strong> après la candidature,
                        puis purgés ou archivés anonymisés via la commande technique de rétention.
                    </p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-slate-900">Vos droits</h2>
                    <p>
                        Vous disposez d'un droit d'accès, de rectification, d'effacement et d'opposition.
                        Contact : rh@eliakim-recrutement.fr
                    </p>
                </section>
            </div>
        </div>
    </PublicLayout>
</template>
