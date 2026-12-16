import { usePage } from '@inertiajs/vue3'
import { User } from '@/types'

export interface HasRoles extends User {
	roles?: string[] | null
	permissions?: string[] | null
}

// Sprawdzanie ról z props
export const hasRole = (role: string): boolean => {
	const page = usePage()
	const roles = (page.props.auth as any)?.user?.roles || []
	return Boolean(roles.includes(role))
}

// Sprawdzanie uprawnień z props
export const can = (permission: string): boolean => {
	const page = usePage()
	const permissions = (page.props.auth as any)?.user?.permissions || []
	return Boolean(permissions.includes(permission))
}

// Sprawdzanie ról dla usera
export function userHasRole(user: HasRoles | null | undefined, role: string): boolean {
	return Boolean(user?.roles?.includes(role))
}

export function userHasAnyRole(user: HasRoles | null | undefined, roles: string[]): boolean {
	return roles.some((role) => userHasRole(user, role))
}

export function userCan(user: HasRoles | null | undefined, permission: string): boolean {
	return Boolean(user?.permissions?.includes(permission))
}
