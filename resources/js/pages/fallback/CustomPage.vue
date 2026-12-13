<script setup lang="ts">
import { CustomHtmlPage } from '@/types/pages'

defineProps<{
	page: CustomHtmlPage
	links: any
}>()
</script>

<template>
	<div v-html="page.content" class="min-h-screen w-full"></div>
</template>
