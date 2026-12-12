<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import CompanyCard from './partials/CompanyCard.vue';
import SeoCard from './partials/SeoCard.vue';
import StreamCard from './partials/StreamCard.vue';

withDefaults(
    defineProps<{
        settings?: Record<string, any>;
    }>(),
    {
        settings: () => ({}),
    }
);
</script>

<template>
    <div class="p-4">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-xl font-bold">Website Settings</h1>
                <p class="text-sm text-gray-500">Update website settings here.</p>
            </div>            
            <!-- <Link
                href="/dashboard"
                class="flex gap-2 items-center px-4 py-2 text-sm font-medium rounded hover:bg-gray-600 bg-black text-white"
            >
                ← Back
            </Link> -->
        </div>

        <div class="grid grid-cols-1 gap-6 items-start">
            <CompanyCard :settings="settings" />
            <SeoCard :settings="settings" />
            <StreamCard :settings="settings" />
        </div>
    </div>
</template>

<!-- <script setup>
import CompanyCard from './partials/CompanyCard.vue';
import StreamCard from './partials/StreamCard.vue';
import SeoCard from './partials/SeoCard.vue';
defineProps({
    settings: {
        type: Object,
        default: () => ({}),
    },
});
</script>
<template>
    <div class="max-w-5xl mx-auto py-8 px-4 space-y-6">
        <h1 class="text-2xl font-bold">Ustawienia witryny</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            <CompanyCard :settings="settings" />
            <StreamCard :settings="settings" />
            <SeoCard :settings="settings" />
        </div>
    </div>
</template> -->

