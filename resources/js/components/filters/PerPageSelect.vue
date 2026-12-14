<script setup lang="ts">
import { Rows3 } from '@lucide/vue'

const perPage = defineModel<number>({ default: 6 })

const perPageOptions: number[] = [6, 12, 24, 48, 96]
</script>

<template>
	<div class="relative inline-flex items-center">
		<Rows3 class="pointer-events-none absolute left-2.5 h-4 w-4 text-gray-500" />
		<select aria-label="Liczba wyników na stronę" v-model.number="perPage" class="text-sm pl-8">
			<option v-for="option in perPageOptions" :key="option" :value="option">
				{{ option }}
			</option>
		</select>
	</div>
</template>
