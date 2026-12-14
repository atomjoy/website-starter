// Imports
import { TableFilters } from '@/types/admin/cardList'
import { router } from '@inertiajs/vue3'
import {
	ref,
	watch,
	toValue,
	type Ref,
	type MaybeRefOrGetter,
	type Component,
	type VNode,
} from 'vue'

// Helpers

/**
 * Search timer
 */
export let timeout: ReturnType<typeof setTimeout>

// Functions

/**
 * Uniwersalna funkcja czyszcząca obiekt z pustych wartości (null, undefined, '', []).
 * Przyjmuje T i zwraca obiekt z opcjonalnymi wartościami (Partial).
 */
export function getParamsClean<T extends Record<string, any>>(
	data: MaybeRefOrGetter<T>,
): Partial<T> {
	const rawData = toValue(data)

	return Object.fromEntries(
		Object.entries(rawData).filter(([_, value]) => {
			if (Array.isArray(value)) {
				return value.length > 0
			}
			return value !== null && value !== undefined && value !== ''
		}),
	) as Partial<T>
}

/**
 * Funkcja do inicjalizacji tableState z props.filters
 */
export function updateStateClean<T extends Record<string, any>, K extends Record<string, any>>(
	tableState: Ref<T>,
	filters: K,
): void {
	tableState.value = {
		...tableState.value,
		...getParamsClean(filters),
	} as T
}

/**
 * Update server data and page url
 */
export function updateTableData(baseRoute: string, data: any) {
	const cleanParams = getParamsClean(data)

	console.log(baseRoute)

	router.get(baseRoute, cleanParams, {
		preserveState: true,
		preserveScroll: true,
		replace: true,
	})
}

/**
 * Funkcja obserwująca stan filtrów/tabeli
 * @param {Ref} tableState - Reaktywny obiekt tableState z Vue
 * @param {Function} callback - Funkcja wywoływana przy każdej zmianie (dla search z debouncem)
 */
export function tableStateWatcher(tableState: Ref<TableFilters>, callback: () => void) {
	watch(
		// Klonuje czysty obiekt (deep clone) dla debouncer (inaczej nie dziła)
		// () => JSON.parse(JSON.stringify(tableState.value)),
		() => Object.assign({}, tableState.value),
		(newState, oldState, onCleanup) => {
			if (newState.search !== oldState?.search) {
				const searchTimeout = setTimeout(() => {
					console.log('Watch search:', newState.search)
					tableState.value.page = 1
					callback()
				}, 400)

				onCleanup(() => clearTimeout(searchTimeout))
			} else {
				console.log('Watch filtry:', newState)
				tableState.value.page = 1
				callback()
			}
		},
		{ deep: true, immediate: false },
	)
}
