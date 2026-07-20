<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({ jobPosting: Object });

const form = useForm({
    title: props.jobPosting.title,
    description: props.jobPosting.description,
    department: props.jobPosting.department ?? '',
    location: props.jobPosting.location ?? '',
    is_open: props.jobPosting.is_open,
});

const submit = () => form.put(route('job-postings.update', props.jobPosting.id));
</script>

<template>
    <Head title="Modifier l'offre" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Modifier l'offre</h2>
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
                    <label class="flex items-center gap-2">
                        <input type="checkbox" v-model="form.is_open" class="rounded border-gray-300" />
                        <span class="text-sm text-gray-700">Offre ouverte</span>
                    </label>
                    <PrimaryButton :disabled="form.processing">Enregistrer</PrimaryButton>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
