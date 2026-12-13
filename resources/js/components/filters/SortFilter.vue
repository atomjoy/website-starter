<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue'
import { ArrowUp, ArrowDown, ArrowUpDown } from '@lucide/vue'

export interface SortOption {
	value: string
	label: string
}

withDefaults(
	defineProps<{
		options: SortOption[]
		label?: string
	}>(),
	{
		label: 'Sort by',
	},
)

const sortBy = defineModel<string | null>('sortBy', { default: null })
const sortDir = defineModel<'asc' | 'desc'>('sortDir', { default: 'desc' })

const toggleSort = (column: string) => {
	if (sortBy.value === column) {
		sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
	} else {
		sortBy.value = column
		sortDir.value = 'desc'
	}
}
</script>

<template>
	<div class="col-span-2 md:col-span-1 flex items-center gap-2">
		<!-- <span v-if="label" class="text-xs font-medium text-gray-500 whitespace-nowrap">
			{{ label }}
		</span> -->
		<div class="flex flex-1 gap-2">
			<Button
				v-for="option in options"
				:key="option.value"
				type="button"
				:variant="sortBy === option.value ? 'default' : 'outline'"
				class="flex-1 gap-1.5"
				@click="toggleSort(option.value)"
			>
				<span>{{ option.label }}</span>
				<template v-if="sortBy === option.value">
					<ArrowUp v-if="sortDir === 'asc'" class="h-3.5 w-3.5" />
					<ArrowDown v-else class="h-3.5 w-3.5" />
				</template>
				<ArrowUpDown v-else class="h-3.5 w-3.5 opacity-50" />
			</Button>
		</div>
	</div>
</template>
