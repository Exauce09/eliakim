<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({ user: Object, roles: Array });

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    role: props.user.roles[0]?.name ?? '',
});

const submit = () => form.put(route('admin.users.update', props.user.id));
</script>

<template>
    <Head title="Modifier l'utilisateur" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Modifier l'utilisateur</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-xl sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-4 rounded-lg bg-white p-6 shadow">
                    <div>
                        <InputLabel value="Nom" />
                        <TextInput v-model="form.name" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <InputLabel value="Email" />
                        <TextInput v-model="form.email" type="email" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <InputLabel value="Nouveau mot de passe (optionnel)" />
                        <TextInput v-model="form.password" type="password" class="mt-1 block w-full" />
                        <InputError :message="form.errors.password" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel value="Confirmer le mot de passe" />
                        <TextInput v-model="form.password_confirmation" type="password" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Rôle" />
                        <select v-model="form.role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option v-for="r in roles" :key="r" :value="r">{{ r }}</option>
                        </select>
                    </div>
                    <PrimaryButton :disabled="form.processing">Enregistrer</PrimaryButton>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
