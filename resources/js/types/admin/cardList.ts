import type { Method } from '@inertiajs/core'

import type { VNode } from 'vue'

export interface CardColumnRender<T> {
	key: keyof T | string
	label: string
	isHeader?: boolean
	format?: (val: any, item: T) => string
	render?: (val: any, item: T) => VNode | VNode[] | string
}

export interface CardColumn<T = any> {
	key: string
	label: string
	isHeader?: boolean
	badge?: boolean | ((val: any, item: T) => string)
	format?: (val: any, item: T) => string | number
}

export interface CardAction<T = any> {
	label: string
	href: (item: T) => string
	method?: Method
	class?: string
	show?: (item: T) => boolean
	confirm?: string
}

export interface PaginationLink {
	url: string | null
	label: string
	active: boolean
}

// Status filter option
export interface StatusOption {
	value: string
	label: string
	count: number
}

// Sort filter option
export interface SortOption {
	value: string
	label: string
}

// Type reprezentuje czystą tablicę
export type SelectedRoles = number[] | string[] | StatusOption[]

// Tu znaki zapytania co by się linter w tableState nie czepiał!
export interface TableFilters {
	page?: number
	per_page?: number
	search?: string
	sort_by?: 'id' | 'name' | 'email' | 'title' | 'created_at' | 'filter_2fa' | 'filter_verified'
	sort_dir?: 'asc' | 'desc'
	date_from?: string // Format YYYY-MM-DD
	date_to?: string // Format YYYY-MM-DD
	filter_verified?: string | boolean
	filter_2fa?: string | boolean
	roles?: SelectedRoles
	[key: string]: any
}

// Laravel pagination with resource no wrap
export interface PaginatedData<T> {
	data: T[]
	links: PaginationLink[]
	current_page?: number
	last_page?: number
	total?: number
	meta?: {
		current_page: number
		last_page: number
		per_page: number
		total: number
		links: PaginationLink[]
	}
}

// Laravel pagination (without resource)
export interface PaginatedDataPayload<T = any> {
	data: T[]
	links: PaginationLink[]
	current_page: number
	first_page_url: string
	last_page: number
	last_page_url: string
	next_page_url: string | null
	path: string
	per_page: number
	prev_page_url: string | null
	from: number
	to: number
	total: number
}
