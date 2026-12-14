import { h } from 'vue'
import { edit, destroy } from '@/routes/admin/users'
import type { CardAction, CardColumnRender } from '@/types/admin/cardList'
import { AuthUser, useAuth } from '@/composables/admin/useAuth'
import { Badge } from '@/components/ui/badge'

const { hasRole } = useAuth()

export const userColumns: CardColumnRender<AuthUser>[] = [
	{ key: 'name', label: 'Użytkownik', isHeader: true },
	{ key: 'email', label: 'E-mail' },
	{
		key: 'role',
		label: 'Rola',
		render: (val: string) => h('div', { class: 'flex flex-wrap gap-1' }, val),
	},
	{
		key: 'roles',
		label: 'Role',
		render: (roles: string[]) =>
			h(
				'div',
				{ class: 'flex flex-wrap gap-1' },
				(roles ?? []).map((role) =>
					h(
						'span',
						{
							class: [
								'px-2 py-0.5 text-xs font-semibold rounded-full',
								role === 'admin'
									? 'bg-purple-100 text-purple-800'
									: role === 'moderator'
										? 'bg-blue-100 text-blue-800'
										: 'bg-gray-100 text-gray-700',
							],
						},
						role,
					),
				),
			),
	},
	{
		key: 'two_factor_confirmed_at',
		label: 'Status 2FA',
		render: (val: string) =>
			h(
				'div',
				{ class: 'flex flex-wrap justify-end gap-1' },
				val ? [h(Badge, { variant: 'secondary' }, () => val)] : '-',
			),
	},
	{
		key: 'status',
		label: 'Status',
		render: (val: string) =>
			h(
				'div',
				{ class: 'flex flex-wrap justify-end gap-1' },
				val ? [h(Badge, { variant: 'secondary' }, () => val)] : '-',
			),
	},
	{
		key: 'has_2fa',
		label: 'Status 2FA',
		render: (val: boolean) =>
			h('div', { class: 'flex flex-wrap justify-end gap-1' }, [
				h(
					Badge,
					{
						variant: val ? 'default' : 'secondary',
						class: val
							? 'bg-emerald-600 hover:bg-emerald-600/90 text-white'
							: 'bg-gray-100 text-gray-600 hover:bg-gray-100',
					},
					() => (val ? 'Active' : 'Inactive'),
				),
			]),
	},
	{
		key: 'created_at',
		label: 'Dołączył',
		format: (val: string) => new Date(val).toLocaleDateString('pl-PL'),
	},
]

export const userActions: CardAction<AuthUser>[] = [
	{
		label: 'Edytuj',
		href: (user) => edit.url(user.id),
		method: 'get',
		class: 'text-gray-700 bg-gray-100 hover:bg-gray-200',
	},
	{
		label: 'Usuń',
		href: (user) => destroy.url(user.id),
		method: 'delete',
		class: 'text-red-700 bg-red-50 hover:bg-red-100',
		show: (user) => !hasRole('admin', user),
		confirm: 'Na pewno usunąć tego użytkownika?',
	},
]
