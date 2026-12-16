import { h } from 'vue'
import { edit, destroy, show } from '@/routes/admin/pages'
import type { CardAction, CardColumnRender } from '@/types/admin/cardList'
import { AuthUser, useAuth } from '@/composables/admin/useAuth'

export const userColumns: CardColumnRender<AuthUser>[] = [
	{ key: 'link_name', label: 'Name', isHeader: true },
	{ key: 'title', label: 'Title' },
	{ key: 'slug', label: 'slug' },
	{
		key: 'created_at',
		label: 'Created',
		format: (val: string) => new Date(val).toLocaleDateString('pl-PL'),
	},
]

export const userActions: CardAction<AuthUser>[] = [
	{
		label: 'Show',
		href: (item) => show.url(item.id),
		method: 'get',
		class: 'text-gray-700 bg-gray-100 hover:bg-gray-200',
	},
	{
		label: 'Edit',
		href: (item) => edit.url(item.id),
		method: 'get',
		class: 'text-gray-700 bg-gray-100 hover:bg-gray-200',
	},
	{
		label: 'Delete',
		href: (item) => destroy.url(item.id),
		method: 'delete',
		class: 'text-red-700 bg-red-50 hover:bg-red-100',
		show: (item) => true,
		confirm: 'Are you sure you want to remove this item?',
	},
]
