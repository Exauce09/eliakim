<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const flash = computed(() => page.props.flash);
</script>

<template>
    <div v-if="flash?.success" class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
        {{ flash.success }}
    </div>
    <div v-if="flash?.error" class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
        {{ flash.error }}
    </div>
</template>
