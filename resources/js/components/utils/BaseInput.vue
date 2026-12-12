<script setup lang="ts">
const model = defineModel<string | number | null>({
    get(value) {
        if (typeof value === "string" || typeof value === "number") {
            return value;
        }
        return "";
    },
    set(value) {
        return value === "" ? null : value;
    },
});
</script>

<template>
    <input v-model="model" v-bind="$attrs" />
</template>
