<script setup lang="ts">
import MobileCardList from '@/components/admin/MobileCardList.vue'
import Pagination from '@/components/utils/pagination/Pagination.vue'
import PerPage from '@/components/filters/PerPageSelect.vue'
import Button from '@/components/ui/button/Button.vue'
import type { PaginatedData, TableFilters, StatusOption, SortOption } from '@/types/admin/cardList'
import { tableStateWatcher, updateStateClean, updateTableData } from '@/utils/admin/cardList'
import { userColumns, userActions } from '@/columns/admin/userColumns'
import { AuthUser } from '@/composables/admin/useAuth'
import { computed, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { index, create } from '@/actions/App/Http/Controllers/Admin/UserController'
import { Download, Filter, Trash2 } from '@lucide/vue'
import StatusFilter from '@/components/filters/StatusFilter.vue'
import SortFilter from '@/components/filters/SortFilter.vue'
import { useTableSelection } from '@/composables/admin/useTableSelection'
import { useI18n } from 'vue-i18n'
import DateRangeFilter from '@/components/filters/DateRangeFilter.vue'
import BulkActionsBar from '@/components/filters/BulkActionsBar.vue'
const { t } = useI18n()

const props = defineProps<{
	payload: PaginatedData<AuthUser>
	roles: StatusOption[]
	filters: TableFilters
}>()

// Inicjalizacja z serwera
const tableState = ref({
	page: props.payload.current_page || 1,
	per_page: props.payload?.meta?.per_page || 6,
	sort_by: 'id',
	sort_dir: 'asc',
	roles: [],
	search: '',
} as TableFilters)

// Update tableState filters
updateStateClean(tableState, props.filters)

// Watch changes
tableStateWatcher(tableState, () => {
	updateTableData(index().url, tableState)
})

// Need Ref
const rows = computed(() => props.payload.data)

// Multiple actions
const { selectedIds, isAllSelected, handleBulkDelete } = useTableSelection(index().url, rows)

const isopen = ref(false)

const sortOptions: SortOption[] = [
	{ value: 'id', label: 'ID' },
	{ value: 'created_at', label: 'Date' },
]

const clearSearch = () => {
	tableState.value.search = ''
}

const toggle = () => {
	isopen.value = !isopen.value
}
</script>

<template>
	<div class="p-4">
		<div class="flex justify-between items-center mb-4">
			<div>
				<h1 class="text-xl font-bold">Users</h1>
				<p class="text-sm text-gray-500">All user accounts.</p>
			</div>
			<Link
				:href="create()"
				class="bg-black text-white px-4 py-2 rounded hover:bg-gray-600 text-sm font-medium text-center"
			>
				+ Create
			</Link>
		</div>

		<div class="data-wrapper border rounded-xl">
			<div class="flex justify-center gap-1 border-b">
				<div class="w-full p-4">
					<div class="relative max-w-96">
						<input
							v-model="tableState.search"
							type="search"
							placeholder="Search ..."
							class="border rounded px-3 py-2 text-sm"
						/>
						<button
							v-if="tableState.search"
							type="button"
							@click="clearSearch"
							class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 cursor-pointer"
							title="Clear"
						>
							✕
						</button>
					</div>
				</div>
				<div class="flex gap-2 p-4">
					<!-- <Button variant="outline"><Download/> Export</Button> -->
					<Button variant="outline" @click="toggle"> <Filter /> Filter </Button>
				</div>
			</div>

			<div v-if="isopen" class="grid grid-cols-2 md:grid-cols-3 gap-4 border-b p-4">
				<StatusFilter v-model="tableState.roles" :options="roles" label="Roles" />
				<PerPage :filters="filters" />
				<SortFilter
					v-model:sort-by="tableState.sort_by"
					v-model:sort-dir="tableState.sort_dir"
					:options="sortOptions"
				/>
				<DateRangeFilter
					v-model:date-from="tableState.date_from"
					v-model:date-to="tableState.date_to"
				/>
			</div>

			<div class="overflow-hidden border-b p-4">
				<BulkActionsBar :selected-ids="selectedIds" @delete="handleBulkDelete" />

				<MobileCardList
					:items="payload"
					:columns="userColumns"
					:actions="userActions"
					empty-text="No found."
					v-model:selectedIds="selectedIds"
					:isAllSelected="isAllSelected"
				/>
			</div>

			<Pagination :links="payload?.meta?.links ?? []" :total="payload?.meta?.total ?? 0" />
		</div>
	</div>
</template>
