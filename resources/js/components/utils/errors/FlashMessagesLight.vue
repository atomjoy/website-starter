<script setup lang="ts">
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";

type FlashType = "success" | "error" | "warning";

interface CustomSharedProps {
    flash?: Partial<Record<FlashType, string | null>>;
    [key: string]: unknown;
}

const page = usePage<CustomSharedProps>();

const styles: Record<FlashType, string> = {
    success: "border-emerald-500 bg-emerald-50 text-emerald-800",
    error: "border-rose-500 bg-rose-50 text-rose-800",
    warning: "border-amber-500 bg-amber-50 text-amber-800",
};

const messages = computed(() => {
    const flash = page.props.flash ?? {};
    return (Object.keys(styles) as FlashType[])
        .filter((type) => Boolean(flash[type]))
        .map((type) => ({ type, text: flash[type]! }));
});
</script>

<template>
    <div v-if="messages.length" class="mt-2 mb-6 space-y-2">
        <div
            v-for="msg in messages"
            :key="msg.type"
            :class="styles[msg.type]"
            class="rounded-lg border-l-4 px-4 py-3 text-sm font-medium"
            role="alert"
        >
            {{ msg.text }}
        </div>
    </div>
</template>
