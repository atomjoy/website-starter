<script setup lang="ts">
import { computed, onMounted } from "vue";
import { GOOGLE_FONTS } from "@/utils/cssVariables";
import type { WidgetCssSettings, FontFamilyFallback } from "@/utils/cssVariables";

const model = defineModel<WidgetCssSettings>({ required: true });

const FALLBACKS: FontFamilyFallback[] = ["sans-serif", "serif", "monospace", "cursive"];

onMounted(() => {
    model.value.font_name ??= "Inter";
    model.value.font_family ??= "sans-serif";
});

const isCustomFont = computed(() => {
    return !GOOGLE_FONTS.some((f) => f.name === model.value.font_name);
});

const onFontSelect = (event: Event) => {
    const value = (event.target as HTMLSelectElement).value;

    if (value === "__custom__") {
        model.value.font_name = "";
        model.value.font_family = "sans-serif";
        return;
    }

    const found = GOOGLE_FONTS.find((f) => f.name === value);

    if (found) {
        model.value.font_name = found.name;
        model.value.font_family = found.family;
    }
};
</script>

<template>
    <div class="font-picker space-y-2">
        <select
            :value="isCustomFont ? '__custom__' : model.font_name"
            @change="onFontSelect"
            class="border rounded p-2 w-full"
        >
            <option v-for="font in GOOGLE_FONTS" :key="font.name" :value="font.name">
                {{ font.name }} ({{ font.family }})
            </option>
            <option value="__custom__">+ Custom Google Font</option>
        </select>

        <div v-if="isCustomFont" class="custom-font-inputs grid grid-cols-2 gap-2">
            <input
                v-model.lazy="model.font_name"
                type="text"
                placeholder="eg. Audiowide, Nunito Sans, ..."
                class="border rounded p-2 w-full"
            />
            <select v-model="model.font_family" class="border rounded p-2 w-full">
                <option v-for="fb in FALLBACKS" :key="fb" :value="fb">
                    {{ fb }}
                </option>
            </select>
        </div>
    </div>
</template>
