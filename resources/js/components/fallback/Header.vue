<script setup lang="ts">
import PageMenu from '@/pages/website/Header.vue'

const props = defineProps<{
	links?: any
}>()
</script>

<template>
	<header>
		<PageMenu :links="links" />
	</header>
</template>
