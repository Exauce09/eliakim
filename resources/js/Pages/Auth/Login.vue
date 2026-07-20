<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Connexion" />

        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900">Connexion</h1>
            <p class="mt-1 text-sm text-slate-500">Accédez à votre espace recruteur</p>

            <div v-if="status" class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm font-medium text-emerald-700">
                {{ status }}
            </div>

            <form @submit.prevent="submit" class="mt-6 space-y-5">
                <div>
                    <InputLabel for="email" value="Adresse email" />
                    <TextInput id="email" type="email" class="mt-1.5 block w-full rounded-lg" v-model="form.email" required autofocus autocomplete="username" />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <div>
                    <InputLabel for="password" value="Mot de passe" />
                    <TextInput id="password" type="password" class="mt-1.5 block w-full rounded-lg" v-model="form.password" required autocomplete="current-password" />
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <Checkbox name="remember" v-model:checked="form.remember" />
                        <span class="ms-2 text-sm text-slate-600">Se souvenir de moi</span>
                    </label>
                    <Link v-if="canResetPassword" :href="route('password.request')" class="text-sm font-medium text-brand-600 hover:text-brand-700">
                        Mot de passe oublié ?
                    </Link>
                </div>

                <PrimaryButton class="w-full justify-center" :disabled="form.processing">
                    Se connecter
                </PrimaryButton>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                <Link :href="route('public.home')" class="font-medium text-brand-600 hover:text-brand-700">
                    &larr; Retour au site public
                </Link>
            </p>
        </div>
    </GuestLayout>
</template>
