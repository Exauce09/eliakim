<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const testimonials = [
    {
        name: 'Sophie Martin',
        role: 'Développeuse Full Stack',
        text: 'Processus clair et réactif. J\'ai eu un retour sous 10 jours après mon entretien.',
        avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80',
    },
    {
        name: 'Karim Benali',
        role: 'Chargé de recrutement',
        text: 'Une équipe RH à l\'écoute qui valorise chaque profil avec professionnalisme.',
        avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80',
    },
    {
        name: 'Claire Dubois',
        role: 'Designer UX',
        text: 'Expérience candidat fluide : transparence, respect des délais, communication excellente.',
        avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80',
    },
];

const current = ref(0);
let interval = null;

onMounted(() => {
    interval = setInterval(() => {
        current.value = (current.value + 1) % testimonials.length;
    }, 5000);
});

onUnmounted(() => clearInterval(interval));
</script>

<template>
    <div class="relative mx-auto max-w-2xl">
        <TransitionGroup name="testimonial">
            <div
                v-for="(t, i) in testimonials"
                v-show="current === i"
                :key="i"
                class="absolute inset-0 flex flex-col items-center text-center"
            >
                <img :src="t.avatar" :alt="t.name" class="h-16 w-16 rounded-full object-cover ring-4 ring-brand-100" />
                <p class="mt-5 text-lg italic leading-relaxed text-slate-600">« {{ t.text }} »</p>
                <p class="mt-4 font-semibold text-slate-900">{{ t.name }}</p>
                <p class="text-sm text-brand-600">{{ t.role }}</p>
            </div>
        </TransitionGroup>
        <div class="invisible flex flex-col items-center text-center">
            <div class="h-16 w-16" />
            <p class="mt-5 text-lg italic leading-relaxed">&nbsp;</p>
            <p class="mt-4">&nbsp;</p>
        </div>
        <div class="mt-8 flex justify-center gap-2">
            <button
                v-for="(_, i) in testimonials"
                :key="i"
                class="h-2 rounded-full transition-all duration-300"
                :class="current === i ? 'w-6 bg-brand-600' : 'w-2 bg-slate-300 hover:bg-slate-400'"
                @click="current = i"
            />
        </div>
    </div>
</template>

<style scoped>
.testimonial-enter-active,
.testimonial-leave-active {
    transition: all 0.5s ease;
}
.testimonial-enter-from {
    opacity: 0;
    transform: translateY(16px);
}
.testimonial-leave-to {
    opacity: 0;
    transform: translateY(-16px);
}
</style>
