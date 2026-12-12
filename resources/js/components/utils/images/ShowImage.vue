<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
	image?: string | null
}>()

const img = computed(() => props.image ?? '/default/article/no-image.webp')
</script>

<template>
	<a v-if="img" :href="img" target="_blank" class="hover:text-custom">
		<img :src="img" class="aspect-video h-12 object-cover" alt="Image" />
	</a>
</template>

