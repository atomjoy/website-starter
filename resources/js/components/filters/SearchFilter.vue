<script setup lang="ts">
import { Search, X } from '@lucide/vue'

withDefaults(
	defineProps<{
		placeholder?: string
		clearTitle?: string
		disabled?: boolean
	}>(),
	{
		placeholder: 'Search ...',
		clearTitle: 'Clear',
		disabled: false,
	},
)

const search = defineModel<string | null>({ default: '' })

const clearSearch = (): void => {
	search.value = ''
}
</script>

<template>
	<div class="relative w-full max-w-96">
		<Search
			class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
		/>

		<input
			v-model="search"
			type="search"
			:placeholder="placeholder"
			:disabled="disabled"
			class="border-input bg-background text-foreground h-10 w-full rounded-md border pl-9 pr-9 text-sm shadow-none focus-visible:outline-none focus-visible:ring-0 focus-visible:ring-offset-0 disabled:cursor-not-allowed disabled:opacity-50 [&::-webkit-search-cancel-button]:appearance-none"
		/>

		<button
			v-if="search"
			type="button"
			@click="clearSearch"
			class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 cursor-pointer"
			:title="clearTitle"
		>
			<X class="h-4 w-4" />
		</button>
	</div>
</template>
