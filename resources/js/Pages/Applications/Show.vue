<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    application: Object,
    statuses: Array,
    recruiters: Array,
    canManage: Boolean,
    canChangeStatus: Boolean,
});

const statusForm = useForm({ status_id: props.application.status_id, comment: '' });
const noteForm = useForm({ content: '' });
const showStatusForm = ref(false);

const updateStatus = () => {
    statusForm.patch(route('applications.status', props.application.id), {
        onSuccess: () => { showStatusForm.value = false; statusForm.comment = ''; },
    });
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
                            </dl>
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
                            <h3 class="mb-4 text-lg font-medium">Notes recruteur</h3>
                            <div v-if="canManage" class="mb-4">
                                <textarea v-model="noteForm.content" rows="3" class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Ajouter une note..." />
                                <PrimaryButton class="mt-2" :disabled="noteForm.processing" @click="addNote">Ajouter</PrimaryButton>
                            </div>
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
                                    <textarea v-model="statusForm.comment" rows="2" class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Commentaire (optionnel)" />
                                    <div class="flex gap-2">
                                        <PrimaryButton :disabled="statusForm.processing" @click="updateStatus">Confirmer</PrimaryButton>
                                        <SecondaryButton @click="showStatusForm = false">Annuler</SecondaryButton>
                                    </div>
                                </div>
                            </div>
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
