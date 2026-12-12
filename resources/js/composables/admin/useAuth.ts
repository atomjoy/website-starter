import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { User } from '@/types';

export interface WithRoles {
    roles?: string[] | null;
    permissions?: string[] | null;
}

export type AuthUser = User & WithRoles;

export function useAuth() {
    const page = usePage();

    const user = computed(() => page.props.auth?.user as AuthUser | null);
    const isAuthenticated = computed(() => Boolean(user.value));

    const hasRole = (role: string, targetUser: WithRoles | null = user.value): boolean => {
        return Boolean(targetUser?.roles?.includes(role));
    };

    const hasAnyRole = (roles: string[], targetUser: WithRoles | null = user.value): boolean => {
        return roles.some((role) => hasRole(role, targetUser));
    };

    const hasPermission = (permission: string, targetUser: WithRoles | null = user.value): boolean => {
        return Boolean(targetUser?.permissions?.includes(permission));
    };

    const hasAnyPermission = (permissions: string[], targetUser: WithRoles | null = user.value): boolean => {
        return permissions.some((permission) => hasPermission(permission, targetUser));
    };

    const isAdmin = computed(() => hasRole('admin'));

    return {
        user,
        isAuthenticated,
        hasRole,
        hasAnyRole,
        hasPermission,
        hasAnyPermission,
        isAdmin,
    };
}

/*
<script setup lang="ts">
import { useAuth } from '@/composables/useAuth';

const { user, isAdmin, hasRole, hasAnyRole } = useAuth();

show: (targetUser) => !hasRole('admin', targetUser),
</script>

<template>
    <div v-if="isAdmin">
        Panel administratora dla {{ user?.name }}
    </div>

    <button v-if="hasAnyRole(['admin', 'editor'])">
        Dodaj wpis
    </button>
</template>
*/