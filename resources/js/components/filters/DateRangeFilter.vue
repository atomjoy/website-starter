<script setup lang="ts">
withDefaults(
	defineProps<{
		fromPlaceholder?: string
		toPlaceholder?: string
		disabled?: boolean
	}>(),
	{
		fromPlaceholder: 'Date from',
		toPlaceholder: 'Date to',
		disabled: false,
	},
)

const dateFrom = defineModel<string | null>('dateFrom', { default: '' })
const dateTo = defineModel<string | null>('dateTo', { default: '' })
</script>

<template>
	<div class="col-span-2 md:col-span-2 flex items-center gap-4">
		<div class="flex w-full gap-4">
			<input
				v-model="dateFrom"
				type="date"
				:max="dateTo || undefined"
				:aria-label="fromPlaceholder"
				:disabled="disabled"
				class="border-input bg-background text-foreground h-10 w-full rounded-md border px-3 py-2 text-sm shadow-none focus-visible:outline-none focus-visible:ring-0 focus-visible:ring-offset-0 disabled:cursor-not-allowed disabled:opacity-50"
			/>
			<input
				v-model="dateTo"
				type="date"
				:min="dateFrom || undefined"
				:aria-label="toPlaceholder"
				:disabled="disabled"
				class="border-input bg-background text-foreground h-10 w-full rounded-md border px-3 py-2 text-sm shadow-none focus-visible:outline-none focus-visible:ring-0 focus-visible:ring-offset-0 disabled:cursor-not-allowed disabled:opacity-50"
			/>
		</div>
	</div>
</template>
