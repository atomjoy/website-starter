import { User } from '@/types'

export interface HasRoles extends User {
	roles?: string[] | null
	permissions?: string[] | null
}

export function hasRole(user: HasRoles | null | undefined, role: string): boolean {
	return Boolean(user?.roles?.includes(role))
}

export function hasAnyRole(user: HasRoles | null | undefined, roles: string[]): boolean {
	return roles.some((role) => hasRole(user, role))
}

export function can(user: HasRoles | null | undefined, permission: string): boolean {
	return Boolean(user?.permissions?.includes(permission))
}
