<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ candidate: Object, canManage: Boolean });

const form = useForm({
    first_name: props.candidate.first_name,
    last_name: props.candidate.last_name,
    email: props.candidate.email,
    phone: props.candidate.phone ?? '',
    skills: props.candidate.skills ?? '',
});

const submit = () => form.put(route('candidates.update', props.candidate.id));
</script>

<template>
    <Head :title="`${candidate.first_name} ${candidate.last_name}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ candidate.first_name }} {{ candidate.last_name }}</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <form v-if="canManage" @submit.prevent="submit" class="rounded-lg bg-white p-6 shadow space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel value="Prénom" />
                            <TextInput v-model="form.first_name" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel value="Nom" />
                            <TextInput v-model="form.last_name" class="mt-1 block w-full" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel value="Email" />
                            <TextInput v-model="form.email" type="email" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel value="Téléphone" />
                            <TextInput v-model="form.phone" class="mt-1 block w-full" />
                        </div>
                    </div>
                    <div>
                        <InputLabel value="Compétences" />
                        <textarea v-model="form.skills" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>
                    <PrimaryButton :disabled="form.processing">Enregistrer</PrimaryButton>
                </form>

                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="mb-4 text-lg font-medium">CV</h3>
                    <ul class="space-y-2">
                        <li v-for="cv in candidate.cvs" :key="cv.id" class="flex justify-between border-b pb-2">
                            <span>{{ cv.original_filename }}</span>
                            <a :href="route('cvs.download', cv.id)" class="text-indigo-600">Télécharger</a>
                        </li>
                    </ul>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="mb-4 text-lg font-medium">Candidatures</h3>
                    <ul class="space-y-2">
                        <li v-for="app in candidate.applications" :key="app.id">
                            <Link :href="route('applications.show', app.id)" class="text-indigo-600 hover:underline">
                                {{ app.job_posting.title }} — {{ app.status.name }}
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
