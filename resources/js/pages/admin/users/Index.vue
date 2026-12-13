<script setup lang="ts">
import MobileCardList from '@/components/admin/MobileCardList.vue'
import Pagination from '@/components/utils/pagination/Pagination.vue'
import PerPage from '@/components/filters/PerPageSelect.vue'
import Button from '@/components/ui/button/Button.vue'
import type { PaginatedData } from '@/types/admin/cardList'
import { userColumns, userActions } from '@/columns/admin/userColumns'
import { AuthUser } from '@/composables/admin/useAuth'
import { ref, watch } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { index, create, destroy, edit } from '@/actions/App/Http/Controllers/Admin/UserController'
import { Download, Filter } from '@lucide/vue'
import StatusFilter from '@/components/filters/StatusFilter.vue'
import SortFilter, { type SortOption } from '@/components/filters/SortFilter.vue'

interface StatusOption {
	value: string
	label: string
	count: number
}

const props = defineProps<{
	users: PaginatedData<AuthUser>
	roles: StatusOption[]
	filters: {
		search?: string
		per_page?: number
		roles?: string[]
		sort_by?: string | null
		sort_dir?: 'asc' | 'desc'
	}
}>()

let timeout: ReturnType<typeof setTimeout>
const isopen = ref(false)
const search = ref(props.filters.search ?? '')
const selectedStats = ref<string[]>(props.filters?.roles ?? [])

const sortBy = ref<string | null>(props.filters.sort_by ?? null)
const sortDir = ref<'asc' | 'desc'>(props.filters.sort_dir ?? 'desc')
const sortOptions: SortOption[] = [
	{ value: 'id', label: 'ID' },
	{ value: 'created_at', label: 'Date' },
]

const clearSearch = () => {
	search.value = ''
}

const toggle = () => {
	isopen.value = !isopen.value
}

watch(
	[search, selectedStats, sortBy, sortDir],
	([newSearch], [oldSearch]) => {
		clearTimeout(timeout)
		const delay = newSearch !== oldSearch ? 300 : 0

		timeout = setTimeout(() => {
			router.visit(
				index.get({
					query: {
						search: search.value || undefined,
						roles: selectedStats.value.length ? selectedStats.value : undefined,
						per_page: props.filters.per_page,
						sort_by: sortBy.value || undefined,
						sort_dir: sortBy.value ? sortDir.value : undefined,
					},
				}),
				{ preserveState: true, preserveScroll: true, replace: true },
			)
		}, delay)
	},
	{ deep: true },
)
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
							v-model="search"
							type="search"
							placeholder="Search ..."
							class="border rounded px-3 py-2 text-sm"
						/>
						<button
							v-if="search"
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
				<StatusFilter v-model="selectedStats" :options="roles" label="Roles" />
				<PerPage :filters="filters" />
				<SortFilter
					v-model:sort-by="sortBy"
					v-model:sort-dir="sortDir"
					:options="sortOptions"
				/>
			</div>

			<div class="overflow-hidden border-b p-4">
				<MobileCardList
					:items="users"
					:columns="userColumns"
					:actions="userActions"
					empty-text="No users found."
				/>
			</div>

			<Pagination :links="users?.meta?.links ?? []" :total="users?.meta?.total ?? 0" />
		</div>
	</div>
</template>
