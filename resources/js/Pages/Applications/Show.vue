<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import MatchScoreBadge from '@/Components/MatchScoreBadge.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    application: Object,
    statuses: Array,
    recruiters: Array,
    canManage: Boolean,
    canChangeStatus: Boolean,
    canAddNotes: Boolean,
    canRecalculateMatch: Boolean,
});

const statusForm = useForm({
    status_id: props.application.status_id,
    comment: '',
    start_date: props.application.start_date ? String(props.application.start_date).slice(0, 10) : '',
});
const startDateForm = useForm({
    start_date: props.application.start_date ? String(props.application.start_date).slice(0, 10) : '',
});
const noteForm = useForm({ content: '' });
const showStatusForm = ref(false);
const recalculating = ref(false);

const selectedStatusSlug = computed(() => {
    const s = props.statuses.find((x) => x.id === Number(statusForm.status_id) || x.id === statusForm.status_id);
    return s?.slug ?? '';
});

const formatDate = (value) => {
    if (!value) return '—';
    return new Date(value).toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
};

const updateStatus = () => {
    statusForm.patch(route('applications.status', props.application.id), {
        onSuccess: () => {
            showStatusForm.value = false;
            statusForm.comment = '';
        },
    });
};

const saveStartDate = () => {
    startDateForm.patch(route('applications.start-date', props.application.id));
};

const addNote = () => {
    noteForm.post(route('applications.notes', props.application.id), {
        onSuccess: () => { noteForm.reset(); },
    });
};

const archive = () => {
    if (confirm('Archiver cette candidature ?')) {
        router.post(route('applications.archive', props.application.id));
    }
};

const recalculateMatch = () => {
    recalculating.value = true;
    router.post(route('applications.recalculate-match', props.application.id), {}, {
        preserveScroll: true,
        onFinish: () => { recalculating.value = false; },
    });
};

const cvNotParsed = computed(() => {
    const d = props.application.match_details;
    if (!d || props.application.match_score == null) return false;
    return d.cv_parsed === false;
});
</script>

<template>
    <Head :title="`${application.candidate.first_name} ${application.candidate.last_name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ application.candidate.first_name }} {{ application.candidate.last_name }}
                </h2>
                <div class="flex gap-2">
                    <Link :href="route('applications.index')"><SecondaryButton>Retour</SecondaryButton></Link>
                    <DangerButton v-if="canManage" @click="archive">Archiver</DangerButton>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <FlashMessage />

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <div class="space-y-6 lg:col-span-2">
                        <div class="rounded-lg bg-white p-6 shadow">
                            <h3 class="mb-4 text-lg font-medium">Informations candidat</h3>
                            <dl class="grid grid-cols-2 gap-4 text-sm">
                                <div><dt class="text-gray-500">Email</dt><dd>{{ application.candidate.email }}</dd></div>
                                <div><dt class="text-gray-500">Téléphone</dt><dd>{{ application.candidate.phone || '—' }}</dd></div>
                                <div class="col-span-2"><dt class="text-gray-500">Compétences</dt><dd>{{ application.candidate.skills || '—' }}</dd></div>
                                <div><dt class="text-gray-500">Offre</dt><dd>{{ application.job_posting.title }}</dd></div>
                                <div><dt class="text-gray-500">Recruteur</dt><dd>{{ application.assignee?.name ?? '—' }}</dd></div>
                                <div v-if="application.start_date" class="col-span-2">
                                    <dt class="text-gray-500">Date de début</dt>
                                    <dd class="font-semibold text-emerald-700">{{ formatDate(application.start_date) }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="rounded-lg border border-brand-100 bg-white p-6 shadow">
                            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-lg font-medium">Matching local</h3>
                                <SecondaryButton
                                    v-if="canRecalculateMatch"
                                    :disabled="recalculating"
                                    @click="recalculateMatch"
                                >
                                    {{ recalculating ? 'Recalcul…' : 'Recalculer le score' }}
                                </SecondaryButton>
                            </div>
                            <p class="mb-3 text-xs text-slate-500">Score indicatif (compétences + lettre + CV) — aide à la priorisation, pas une décision automatique.</p>
                            <div
                                v-if="cvNotParsed"
                                class="mb-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-900"
                            >
                                CV non lu (PDF scanné, image ou format .doc). Le score s’appuie seulement sur les compétences / lettre — à vérifier manuellement.
                            </div>
                            <MatchScoreBadge :score="application.match_score" :details="application.match_details" />
                        </div>

                        <div v-if="application.cover_letter" class="rounded-lg bg-white p-6 shadow">
                            <h3 class="mb-4 text-lg font-medium">Lettre de motivation</h3>
                            <p class="whitespace-pre-line text-sm text-gray-700">{{ application.cover_letter }}</p>
                        </div>

                        <div class="rounded-lg bg-white p-6 shadow">
                            <h3 class="mb-4 text-lg font-medium">CV</h3>
                            <ul class="space-y-2">
                                <li v-for="cv in application.candidate.cvs" :key="cv.id" class="flex items-center justify-between rounded border p-3">
                                    <div>
                                        <p class="font-medium">{{ cv.original_filename }}</p>
                                        <p class="text-sm text-gray-500">{{ cv.formatted_size }} — {{ new Date(cv.created_at).toLocaleDateString('fr-FR') }}</p>
                                    </div>
                                    <a :href="route('cvs.download', cv.id)" class="text-indigo-600 hover:text-indigo-900">Télécharger</a>
                                </li>
                            </ul>
                        </div>

                        <div class="rounded-lg bg-white p-6 shadow">
                            <h3 class="mb-4 text-lg font-medium">Notes d'entretien</h3>
                            <div v-if="canAddNotes" class="mb-4">
                                <textarea v-model="noteForm.content" rows="3" class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Feedback entretien, fit culturel, points techniques..." />
                                <PrimaryButton class="mt-2" :disabled="noteForm.processing" @click="addNote">Ajouter</PrimaryButton>
                            </div>
                            <p v-else class="mb-4 text-xs text-slate-500">Consultation seule — vous ne pouvez pas ajouter de notes.</p>
                            <div class="space-y-3">
                                <div v-for="note in application.notes" :key="note.id" class="rounded border-l-4 border-indigo-400 bg-gray-50 p-3">
                                    <p class="text-sm">{{ note.content }}</p>
                                    <p class="mt-1 text-xs text-gray-500">{{ note.user.name }} — {{ new Date(note.created_at).toLocaleString('fr-FR') }}</p>
                                </div>
                                <p v-if="!application.notes.length" class="text-sm text-gray-500">Aucune note.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="rounded-lg bg-white p-6 shadow">
                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="text-lg font-medium">Statut</h3>
                                <span class="rounded-full px-3 py-1 text-sm font-semibold text-white" :style="{ backgroundColor: application.status.color }">
                                    {{ application.status.name }}
                                </span>
                            </div>
                            <div v-if="canChangeStatus">
                                <button v-if="!showStatusForm" class="text-sm text-indigo-600" @click="showStatusForm = true">Changer le statut</button>
                                <div v-else class="space-y-3">
                                    <select v-model="statusForm.status_id" class="w-full rounded-md border-gray-300 shadow-sm">
                                        <option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.name }}</option>
                                    </select>
                                    <div v-if="selectedStatusSlug === 'embauche'">
                                        <label class="mb-1 block text-xs font-medium text-slate-600">Date de début de travail *</label>
                                        <input v-model="statusForm.start_date" type="date" class="w-full rounded-md border-gray-300 shadow-sm" required />
                                        <InputError :message="statusForm.errors.start_date" class="mt-1" />
                                    </div>
                                    <textarea v-model="statusForm.comment" rows="2" class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Commentaire (optionnel)" />
                                    <div class="flex gap-2">
                                        <PrimaryButton :disabled="statusForm.processing" @click="updateStatus">Confirmer</PrimaryButton>
                                        <SecondaryButton @click="showStatusForm = false">Annuler</SecondaryButton>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="canChangeStatus && (application.status.slug === 'embauche' || application.start_date)" class="rounded-lg border border-emerald-200 bg-emerald-50 p-6 shadow-sm">
                            <h3 class="text-lg font-medium text-emerald-900">Date de début</h3>
                            <p class="mt-1 text-xs text-emerald-800">Visible sur le portail candidat.</p>
                            <input v-model="startDateForm.start_date" type="date" class="mt-3 w-full rounded-md border-emerald-200 shadow-sm" />
                            <InputError :message="startDateForm.errors.start_date" class="mt-1" />
                            <PrimaryButton class="mt-3" :disabled="startDateForm.processing" @click="saveStartDate">Enregistrer la date</PrimaryButton>
                        </div>

                        <div class="rounded-lg bg-white p-6 shadow">
                            <h3 class="mb-4 text-lg font-medium">Historique</h3>
                            <div class="space-y-3">
                                <div v-for="h in application.status_histories" :key="h.id" class="border-l-2 border-gray-200 pl-3">
                                    <p class="text-sm font-medium">
                                        {{ h.from_status?.name ?? '—' }} → {{ h.to_status.name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ h.changed_by?.name ?? 'Système' }} — {{ new Date(h.created_at).toLocaleString('fr-FR') }}
                                    </p>
                                    <p v-if="h.comment" class="mt-1 text-sm text-gray-600">{{ h.comment }}</p>
                                </div>
                                <p v-if="!application.status_histories.length" class="text-sm text-gray-500">Aucun historique.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
