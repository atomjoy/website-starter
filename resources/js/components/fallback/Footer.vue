<script setup lang="ts">
import Footer from '@/pages/website/Footer.vue'
const props = defineProps<{
	links?: any
}>()
</script>

<template>
	<footer>
		<Footer :links="links ?? []" />
	</footer>
</template>
