<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({ roles: Array });

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: '',
});

const submit = () => form.post(route('admin.users.store'));
</script>

<template>
    <Head title="Nouvel utilisateur" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nouvel utilisateur</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-xl sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-4 rounded-lg bg-white p-6 shadow">
                    <div>
                        <InputLabel value="Nom" />
                        <TextInput v-model="form.name" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel value="Email" />
                        <TextInput v-model="form.email" type="email" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.email" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel value="Mot de passe" />
                        <TextInput v-model="form.password" type="password" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.password" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel value="Confirmer le mot de passe" />
                        <TextInput v-model="form.password_confirmation" type="password" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <InputLabel value="Rôle" />
                        <select v-model="form.role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="">Sélectionner</option>
                            <option v-for="r in roles" :key="r" :value="r">{{ r }}</option>
                        </select>
                        <InputError :message="form.errors.role" class="mt-2" />
                    </div>
                    <PrimaryButton :disabled="form.processing">Créer</PrimaryButton>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
