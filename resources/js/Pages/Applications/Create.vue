<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    jobPostings: Array,
    recruiters: Array,
});

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    skills: '',
    cover_letter: '',
    job_posting_id: '',
    assigned_to: '',
    cv: null,
});

const submit = () => {
    form.post(route('applications.store'), { forceFormData: true });
};
</script>

<template>
    <Head title="Nouvelle candidature" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nouvelle candidature</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <InputLabel for="first_name" value="Prénom" />
                            <TextInput id="first_name" v-model="form.first_name" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.first_name" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="last_name" value="Nom" />
                            <TextInput id="last_name" v-model="form.last_name" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.last_name" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <InputLabel for="email" value="Email" />
                            <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.email" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="phone" value="Téléphone" />
                            <TextInput id="phone" v-model="form.phone" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="skills" value="Compétences" />
                        <textarea id="skills" v-model="form.skills" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>

                    <div>
                        <InputLabel for="cover_letter" value="Lettre de motivation" />
                        <textarea id="cover_letter" v-model="form.cover_letter" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        <InputError :message="form.errors.cover_letter" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <InputLabel for="job_posting_id" value="Offre d'emploi" />
                            <select id="job_posting_id" v-model="form.job_posting_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">Sélectionner une offre</option>
                                <option v-for="j in jobPostings" :key="j.id" :value="j.id">{{ j.title }}</option>
                            </select>
                            <InputError :message="form.errors.job_posting_id" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="assigned_to" value="Recruteur assigné" />
                            <select id="assigned_to" v-model="form.assigned_to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Moi-même</option>
                                <option v-for="r in recruiters" :key="r.id" :value="r.id">{{ r.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <InputLabel for="cv" value="CV (PDF, DOC, DOCX — max 5 Mo)" />
                        <input id="cv" type="file" accept=".pdf,.doc,.docx" class="mt-1 block w-full" required @change="form.cv = $event.target.files[0]" />
                        <InputError :message="form.errors.cv" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <PrimaryButton :disabled="form.processing">Enregistrer la candidature</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
