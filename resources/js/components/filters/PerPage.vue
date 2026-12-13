<script setup lang="ts">
import { router } from "@inertiajs/vue3";

interface Filters {
    search?: string;
    per_page?: number;
}

const props = defineProps<{
    filters: Filters;
}>();

const perPageOptions: number[] = [12, 24, 48, 96];

const updatePerPage = (value: number): void => {
    router.get(
        window.location.pathname,
        {
            ...props.filters,
            per_page: value,
            page: 1,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};
</script>

<template>
    <div class="inline-flex rounded-md shadow-sm" role="group">
        <button
            v-for="option in perPageOptions"
            :key="option"
            type="button"
            @click="updatePerPage(option)"
            :class="[
                'px-3 py-1.5 text-sm font-medium border first:rounded-l-lg last:rounded-r-lg',
                filters.per_page === option
                    ? 'bg-gray-600 text-white border-gray-600'
                    : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50',
            ]"
        >
            {{ option }}
        </button>
    </div>
</template>
