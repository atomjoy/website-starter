<script setup lang="ts">
import { router } from "@inertiajs/vue3";
import { Rows3 } from "@lucide/vue";

interface Filters {
    search?: string;
    per_page?: number;
}

const props = defineProps<{
    filters: Filters;
}>();

const perPageOptions: number[] = [12, 24, 48, 96];

const handlePerPageChange = (event: Event): void => {
    const target = event.target as HTMLSelectElement;
    router.get(
        window.location.pathname,
        {
            ...props.filters,
            per_page: Number(target.value),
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
    <div class="relative inline-flex items-center">
        <Rows3
            class="pointer-events-none absolute left-2.5 h-4 w-4 text-gray-500"
        />
        <select
            aria-label="Liczba wyników na stronę"
            :value="Number(filters.per_page)"
            @change="handlePerPageChange"
            class="rounded text-sm pl-8"
        >
            <option
                v-for="option in perPageOptions"
                :key="option"
                :value="option"
            >
                {{ option }}
            </option>
        </select>
    </div>
</template>
