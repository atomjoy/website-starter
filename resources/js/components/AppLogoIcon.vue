<script setup lang="ts">
import type { HTMLAttributes } from "vue";

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes["class"];
};

defineProps<Props>();
</script>

<template>
    <img src="/default/logo.webp" alt="Logo" width="42" height="42" />
</template>
