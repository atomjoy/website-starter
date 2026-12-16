<script setup lang="ts">
import { CustomPage } from '@/utils/pages/helpers'

defineProps<{
	page: CustomPage
}>()
</script>

<template>
	<div v-html="page.content" class="min-h-screen w-full"></div>
</template>
