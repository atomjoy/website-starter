<script setup lang="ts" generic="T extends number | string">
import { Trash2 } from '@lucide/vue'
import { Button } from '@/components/ui/button'
import { useI18n } from 'vue-i18n'

withDefaults(
	defineProps<{
		selectedIds: T[]
		loading?: boolean
		deleteLabel?: string
		selectedLabel?: string
	}>(),
	{
		loading: false,
	},
)

const emit = defineEmits<{
	(e: 'delete'): void
}>()

const { t } = useI18n()
</script>

<template>
	<div
		v-if="selectedIds.length > 0"
		class="mb-4 flex items-center justify-between rounded-lg border border-dashed text-red-600 border-red-100 bg-red-50 p-4"
	>
		<span class="text-sm font-medium">
			{{ selectedLabel || t('Selected items:') }}
			<span class="text-red-700 font-bold">{{ selectedIds.length }}</span>
		</span>

		<div class="flex items-center gap-2">
			<slot />
			<Button
				variant="destructive"
				size="sm"
				class="gap-2 cursor-pointer hover:bg-red-600!"
				:disabled="loading"
				@click="emit('delete')"
			>
				<Trash2 class="h-4 w-4" />
				{{ deleteLabel || t('Delete selected') }}
			</Button>
		</div>
	</div>
</template>
