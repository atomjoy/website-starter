<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { dashboard, login, register } from '@/routes'

defineProps<{
	links?: any
}>()
</script>

<template>
	<nav class="flex items-center justify-end gap-4 p-4">
		<Link href="/" class="inline-block rounded-sm text-sm"> Home </Link>

		<Link href="/contact" class="inline-block rounded-sm text-sm"> Contact </Link>

		<Link
			v-if="$page.props.auth.user"
			:href="dashboard()"
			class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
		>
			Dashboard
		</Link>
		<template v-else>
			<Link :href="login()" class="inline-block rounded-sm text-sm"> Log in </Link>

			<Link
				:href="register()"
				class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
			>
				Register
			</Link>
		</template>
	</nav>
</template>
