<script setup>
import InputError from '@/Components/InputError.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    job: { type: Object, required: true },
    submitRoute: { type: String, required: true },
    retentionMonths: { type: Number, default: 24 },
});

const cvInput = ref(null);
const cvName = ref('');
const dragOver = ref(false);

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    skills: '',
    cover_letter: '',
    cv: null,
    consent: false,
    website: '',
});

const onFileChange = (event) => {
    const file = event.target.files?.[0] ?? null;
    form.cv = file;
    cvName.value = file?.name ?? '';
};

const onDrop = (event) => {
    dragOver.value = false;
    const file = event.dataTransfer.files?.[0] ?? null;
    if (!file) return;
    form.cv = file;
    cvName.value = file.name;
    if (cvInput.value) {
        const dt = new DataTransfer();
        dt.items.add(file);
        cvInput.value.files = dt.files;
    }
};

const submit = () => {
    form.post(props.submitRoute, {
        forceFormData: true,
        preserveScroll: true,
        onError: () => {
            // keep processing cleared (Inertia does this; ensure UX feedback)
        },
        onFinish: () => {
            // always release button state
        },
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="space-y-6">
        <!-- Honeypot anti-spam : laisser vide -->
        <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
            <label for="website">Site web</label>
            <input id="website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="first_name" class="block text-sm font-medium text-slate-700">Prénom *</label>
                <input
                    id="first_name"
                    v-model="form.first_name"
                    type="text"
                    required
                    autocomplete="given-name"
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:ring-brand-500"
                />
                <InputError :message="form.errors.first_name" class="mt-1.5" />
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-slate-700">Nom *</label>
                <input
                    id="last_name"
                    v-model="form.last_name"
                    type="text"
                    required
                    autocomplete="family-name"
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:ring-brand-500"
                />
                <InputError :message="form.errors.last_name" class="mt-1.5" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email *</label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    autocomplete="email"
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:ring-brand-500"
                />
                <InputError :message="form.errors.email" class="mt-1.5" />
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">Téléphone</label>
                <input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    autocomplete="tel"
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:ring-brand-500"
                />
                <InputError :message="form.errors.phone" class="mt-1.5" />
            </div>
        </div>

        <div>
            <label for="skills" class="block text-sm font-medium text-slate-700">Compétences <span class="font-normal text-slate-400">(optionnel)</span></label>
            <textarea
                id="skills"
                v-model="form.skills"
                rows="3"
                placeholder="Ex. Laravel, Vue.js, MySQL, Git…"
                class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:ring-brand-500"
            />
            <p class="mt-1.5 text-xs text-slate-500">Optionnel : le score lit aussi votre CV. Vous pouvez compléter ici si vous le souhaitez.</p>
            <InputError :message="form.errors.skills" class="mt-1.5" />
        </div>

        <div>
            <label for="cover_letter" class="block text-sm font-medium text-slate-700">Lettre de motivation</label>
            <textarea
                id="cover_letter"
                v-model="form.cover_letter"
                rows="5"
                placeholder="Expliquez votre motivation pour ce poste..."
                class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:ring-brand-500"
            />
            <InputError :message="form.errors.cover_letter" class="mt-1.5" />
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">CV * <span class="font-normal text-slate-400">(PDF, DOC, DOCX — max 5 Mo)</span></label>
            <div
                class="mt-1.5 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-8 transition"
                :class="dragOver ? 'border-brand-500 bg-brand-50' : form.errors.cv ? 'border-red-300 bg-red-50/50' : 'border-slate-200 bg-slate-50 hover:border-brand-300 hover:bg-brand-50/50'"
                @dragover.prevent="dragOver = true"
                @dragleave.prevent="dragOver = false"
                @drop.prevent="onDrop"
                @click="cvInput?.click()"
            >
                <svg class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                <p v-if="cvName" class="mt-3 text-sm font-medium text-brand-700">{{ cvName }}</p>
                <p v-else class="mt-3 text-sm text-slate-600">
                    Glissez votre CV ici ou <span class="font-semibold text-brand-600">parcourir</span>
                </p>
                <input
                    ref="cvInput"
                    type="file"
                    accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                    class="hidden"
                    required
                    @change="onFileChange"
                />
            </div>
            <InputError :message="form.errors.cv" class="mt-1.5" />
        </div>

        <div class="rounded-xl bg-slate-50 px-4 py-3 text-xs text-slate-500">
            <label class="flex items-start gap-3 cursor-pointer">
                <input
                    v-model="form.consent"
                    type="checkbox"
                    class="mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                    required
                />
                <span>
                    J'accepte que mes données personnelles et mon CV soient traités par ELIAKIM dans le cadre de ce recrutement,
                    conformément à la
                    <a :href="route('public.privacy')" class="font-semibold text-brand-600 hover:underline" target="_blank">politique de confidentialité</a>
                    (conservation {{ retentionMonths }} mois). *
                </span>
            </label>
            <InputError :message="form.errors.consent" class="mt-1.5" />
        </div>

        <div
            v-if="Object.keys(form.errors).length"
            class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
        >
            Impossible d’envoyer la candidature. Vérifiez les champs en rouge
            <span v-if="form.errors.cv"> (CV : {{ form.errors.cv }})</span>
            <span v-else-if="form.errors.email"> ({{ form.errors.email }})</span>.
        </div>

        <button
            type="submit"
            :disabled="form.processing"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm shadow-brand-600/25 transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-60"
        >
            <svg v-if="form.processing" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
            {{ form.processing ? 'Envoi en cours...' : `Postuler — ${job.title}` }}
        </button>
    </form>
</template>
