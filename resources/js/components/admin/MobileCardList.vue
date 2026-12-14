<script setup lang="ts" generic="T extends { id: number | string }">
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'
import type { CardAction, PaginatedData, CardColumnRender } from '@/types/admin/cardList'

const props = withDefaults(
	defineProps<{
		items: PaginatedData<T>
		columns: CardColumnRender<T>[]
		actions?: CardAction<T>[]
		emptyText?: string
		isAllSelected?: boolean
		selectable?: boolean
	}>(),
	{
		actions: () => [],
		emptyText: 'No data to display.',
		isAllSelected: false,
		selectable: true,
	},
)

const selectedIds = defineModel<T['id'][]>('selectedIds', { default: () => [] })

const toggleAll = (): void => {
	const currentPageIds = props.items.data.map((item) => item.id)

	if (props.isAllSelected) {
		selectedIds.value = selectedIds.value.filter((id) => !currentPageIds.includes(id))
	} else {
		selectedIds.value = Array.from(new Set([...selectedIds.value, ...currentPageIds]))
	}
}

const toggleSelect = (id: T['id']): void => {
	if (selectedIds.value.includes(id)) {
		selectedIds.value = selectedIds.value.filter((item) => item !== id)
	} else {
		selectedIds.value = [...selectedIds.value, id]
	}
}

const isSelected = (id: T['id']): boolean => {
	return selectedIds.value.includes(id)
}

const getNestedValue = (obj: Record<string, any>, path: string): any => {
	return path.split('.').reduce((acc, part) => acc?.[part], obj)
}

const getCellValue = (item: T, col: CardColumnRender<T>): string | number => {
	const rawValue = getNestedValue(item, col.key as string)
	if (col.format) return col.format(rawValue, item)
	return rawValue ?? ''
}

const headerCol = computed(() => props.columns.find((c) => c.isHeader))
const bodyCols = computed(() => props.columns.filter((c) => !c.isHeader))

const getVisibleActions = (item: T): CardAction<T>[] => {
	return props.actions.filter((action) => !action.show || action.show(item))
}

const handleAction = (action: CardAction<T>, item: T): void => {
	if (action.confirm && !window.confirm(action.confirm)) {
		return
	}

	router.visit(action.href(item), {
		method: action.method || 'get',
		preserveScroll: true,
	})
}
</script>

<template>
	<div
		v-if="!items.data || items.data.length === 0"
		class="bg-white border rounded-xl p-8 text-center text-gray-500 text-sm"
	>
		{{ emptyText }}
	</div>

	<div v-else class="space-y-4">
		<div v-if="selectable" class="flex items-center gap-2 px-1">
			<input
				id="select-all-cards"
				type="checkbox"
				:checked="isAllSelected"
				@change="toggleAll"
				class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"
			/>
			<label for="select-all-cards" class="text-sm text-gray-600 cursor-pointer select-none">
				Select all ({{ selectedIds.length }} z {{ items.data.length }})
			</label>
		</div>

		<ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
			<li
				v-for="item in items.data"
				:key="item.id"
				:class="[
					'border rounded-xl p-4 flex flex-col justify-between transition-colors',
					isSelected(item.id) ? 'border-indigo-500 bg-indigo-50/20' : 'border-muted',
				]"
			>
				<div>
					<div
						v-if="headerCol || selectable"
						class="border-b pb-2 mb-3 flex justify-between items-center gap-2"
					>
						<div class="flex items-center gap-2 min-w-0">
							<input
								v-if="selectable"
								type="checkbox"
								:checked="isSelected(item.id)"
								@change="toggleSelect(item.id)"
								class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer shrink-0"
							/>
							<span v-if="headerCol" class="font-semibold text-base truncate">
								{{ getCellValue(item, headerCol) }}
							</span>
						</div>
						<span class="text-xs text-gray-400 shrink-0"> #{{ item.id }} </span>
					</div>

					<dl class="space-y-2 text-sm">
						<div
							v-for="col in bodyCols"
							:key="String(col.key)"
							class="flex justify-between items-center gap-2"
						>
							<dt class="text-gray-500 font-medium shrink-0">{{ col.label }}:</dt>
							<dd class="text-right truncate">
								<component
									v-if="col.render"
									:is="
										() =>
											col.render!(
												getNestedValue(item, col.key as string),
												item,
											)
									"
								/>
								<template v-else>
									{{ getCellValue(item, col) }}
								</template>
							</dd>
						</div>
					</dl>
				</div>

				<div
					v-if="getVisibleActions(item).length"
					class="mt-4 pt-3 border-t flex flex-wrap justify-end gap-2"
				>
					<button
						v-for="action in getVisibleActions(item)"
						:key="action.label"
						type="button"
						@click="handleAction(action, item)"
						:class="[
							'px-3 py-1.5 text-xs font-medium rounded-lg transition cursor-pointer',
							action.class || 'text-gray-700 bg-gray-100 hover:bg-gray-200',
						]"
					>
						{{ action.label }}
					</button>
				</div>
			</li>
		</ul>
	</div>
</template>
