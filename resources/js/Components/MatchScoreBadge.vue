<script setup>
defineProps({
    score: { type: Number, default: null },
    details: { type: Object, default: null },
    compact: { type: Boolean, default: false },
});

const scoreClass = (score) => {
    if (score == null) return 'bg-slate-100 text-slate-500';
    if (score >= 70) return 'bg-emerald-100 text-emerald-800';
    if (score >= 40) return 'bg-amber-100 text-amber-800';
    return 'bg-rose-100 text-rose-800';
};
</script>

<template>
    <div v-if="score != null" :class="compact ? 'inline-flex flex-col gap-1' : 'space-y-2'">
        <div class="inline-flex flex-wrap items-center gap-1.5">
            <span
                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold"
                :class="scoreClass(score)"
                :title="details?.cv_parsed ? 'Matching local : compétences + lettre + CV' : 'Matching local offre ↔ compétences'"
            >
                {{ score }}%
            </span>
            <span
                v-if="details && details.cv_parsed === false"
                class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800"
                title="Le fichier CV n’a pas pu être lu"
            >
                CV non lu
            </span>
        </div>
        <div v-if="!compact && details" class="text-xs text-slate-500">
            <p v-if="details.cv_parsed" class="mb-1 text-slate-600">
                CV lu ({{ details.cv_source || 'fichier' }}{{ details.cv_chars ? `, ${details.cv_chars} car.` : '' }})
            </p>
            <p v-if="details.matched?.length">
                <span class="font-medium text-emerald-700">Match :</span>
                {{ details.matched.slice(0, 8).join(', ') }}
            </p>
            <p v-if="details.missing?.length" class="mt-1">
                <span class="font-medium text-rose-700">Manque :</span>
                {{ details.missing.slice(0, 8).join(', ') }}
            </p>
        </div>
    </div>
    <span v-else class="text-xs text-slate-400">—</span>
</template>
