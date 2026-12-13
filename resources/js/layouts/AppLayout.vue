<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import type { BreadcrumbItem } from '@/types'
import { Head } from '@inertiajs/vue3'

const { breadcrumbs = [] } = defineProps<{
	breadcrumbs?: BreadcrumbItem[]
}>()
</script>

<template>
	<Head :title="$page.props.seo?.title ?? 'Panel'"></Head>

	<AppLayout :breadcrumbs="breadcrumbs">
		<slot />
	</AppLayout>
</template>
