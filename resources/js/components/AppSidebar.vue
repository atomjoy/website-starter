<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3'
import {
	Activity,
	BookOpen,
	ChartSpline,
	Cog,
	FolderGit2,
	Funnel,
	Handshake,
	LayoutGrid,
	SquareText,
	TrendingUp,
	Users,
} from '@lucide/vue'
import AppLogo from '@/components/AppLogo.vue'
import NavFooter from '@/components/NavFooter.vue'
import NavMain from '@/components/NavMain.vue'
import NavUser from '@/components/NavUser.vue'
import NavAdmin from '@/components/NavAdmin.vue'
import NavTrader from '@/components/NavTrader.vue'
import {
	Sidebar,
	SidebarContent,
	SidebarFooter,
	SidebarHeader,
	SidebarMenu,
	SidebarMenuButton,
	SidebarMenuItem,
} from '@/components/ui/sidebar'
import { dashboard } from '@/routes'
import type { NavItem } from '@/types'
import { hasRole } from '@/utils/pages/roles'

const page = usePage()
const user = page.props.auth.user ?? null

const mainNavItems: NavItem[] = [
	{
		title: 'Dashboard',
		href: dashboard(),
		icon: LayoutGrid,
	},
]

const traderNavItems: NavItem[] = [
	{
		title: 'Leads',
		href: '/admin/leads',
		icon: Funnel,
	},
	{
		title: 'Deals',
		href: '/admin/deals',
		icon: Handshake,
	},
]

const adminNavItems: NavItem[] = [
	{
		title: 'Pages',
		href: '/admin/pages',
		icon: SquareText,
	},
	{
		title: 'Seo',
		href: '/admin/seo',
		icon: Activity,
	},
	{
		title: 'Settings',
		href: '/admin/settings',
		icon: Cog,
	},
	{
		title: 'Users',
		href: '/admin/users',
		icon: Users,
	},
	{
		title: 'Analytics',
		href: '/admin/analytics',
		icon: TrendingUp,
	},
	{
		title: 'Utm Report',
		href: '/admin/utm-reports',
		icon: ChartSpline,
	},
]

const footerNavItems: NavItem[] = [
	// {
	//     title: 'Repository',
	//     href: 'https://github.com/laravel/vue-starter-kit',
	//     icon: FolderGit2,
	// },
	// {
	//     title: 'Documentation',
	//     href: 'https://laravel.com/docs/starter-kits#vue',
	//     icon: BookOpen,
	// },
]
</script>

<template>
	<Sidebar collapsible="icon" variant="inset">
		<SidebarHeader>
			<SidebarMenu>
				<SidebarMenuItem>
					<SidebarMenuButton size="lg" as-child>
						<Link :href="dashboard()">
							<AppLogo />
						</Link>
					</SidebarMenuButton>
				</SidebarMenuItem>
			</SidebarMenu>
		</SidebarHeader>

		<SidebarContent>
			<NavMain :items="mainNavItems" />
			<NavTrader
				:items="traderNavItems"
				v-if="hasRole('trader') || hasRole('admin') || hasRole('superadmin')"
			/>
			<NavAdmin :items="adminNavItems" v-if="hasRole('admin')" />
			<!-- <NavDonate :items="donateNavItems" v-if="hasRole('admin') || hasRole('moderator')" /> -->
		</SidebarContent>

		<SidebarFooter>
			<NavFooter :items="footerNavItems" />
			<NavUser />
		</SidebarFooter>
	</Sidebar>
	<slot />
</template>
