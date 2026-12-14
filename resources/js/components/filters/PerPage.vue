<script setup lang="ts">
const perPage = defineModel<number>({ default: 6 })

const perPageOptions: number[] = [6, 12, 24, 48, 96]
</script>

<template>
	<div class="inline-flex rounded-md shadow-sm" role="group">
		<button
			v-for="option in perPageOptions"
			:key="option"
			type="button"
			@click="perPage = option"
			:class="[
				'px-3 py-1.5 text-sm font-medium border first:rounded-l-lg last:rounded-r-lg',
				Number(perPage) === option
					? 'bg-gray-600 text-white border-gray-600'
					: 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50',
			]"
		>
			{{ option }}
		</button>
	</div>
</template>
