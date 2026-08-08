<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    managers: { type: Array, default: () => [] },
    isHiringManager: { type: Boolean, default: false },
});

const form = useForm({
    title: '',
    description: '',
    department: '',
    location: '',
    required_skills: '',
    is_open: true,
    hiring_manager_id: '',
});

const submit = () => form.post(route('job-postings.store'));
</script>

<template>
    <Head title="Nouvelle offre" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nouvelle offre d'emploi</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                    <div>
                        <InputLabel for="title" value="Titre" />
                        <TextInput id="title" v-model="form.title" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.title" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="description" value="Description" />
                        <textarea id="description" v-model="form.description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required />
                        <InputError :message="form.errors.description" class="mt-2" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="department" value="Département" />
                            <TextInput id="department" v-model="form.department" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="location" value="Lieu" />
                            <TextInput id="location" v-model="form.location" class="mt-1 block w-full" />
                        </div>
                    </div>
                    <div>
                        <InputLabel for="required_skills" value="Compétences recherchées *" />
                        <textarea
                            id="required_skills"
                            v-model="form.required_skills"
                            rows="2"
                            required
                            placeholder="Ex. Laravel, Vue, MySQL, Git"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        />
                        <p class="mt-1 text-xs text-slate-500">Obligatoire — utilisées pour le matching local candidat ↔ offre (séparées par des virgules).</p>
                        <InputError :message="form.errors.required_skills" class="mt-2" />
                    </div>
                    <div v-if="!isHiringManager">
                        <InputLabel for="hiring_manager_id" value="Hiring Manager" />
                        <select id="hiring_manager_id" v-model="form.hiring_manager_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Non assigné</option>
                            <option v-for="m in managers" :key="m.id" :value="m.id">{{ m.name }}</option>
                        </select>
                        <InputError :message="form.errors.hiring_manager_id" class="mt-2" />
                    </div>
                    <p v-else class="text-sm text-slate-500">Vous serez automatiquement assigné comme Hiring Manager de cette offre.</p>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" v-model="form.is_open" class="rounded border-gray-300" />
                        <span class="text-sm text-gray-700">Offre ouverte</span>
                    </label>
                    <PrimaryButton :disabled="form.processing">Créer l'offre</PrimaryButton>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
