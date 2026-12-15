<script setup lang="ts">
import FlashMessages from '@/components/utils/errors/FlashMessages.vue'
import { ArrowLeft } from '@lucide/vue'
import { Link } from '@inertiajs/vue3'
import { buttonVariants } from '@/components/ui/button'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

type Props = {
	title: string
	description: string
	routeUrl: string
}

withDefaults(defineProps<Props>(), {
	title: 'Users',
	description: 'Manage user accounts, email verification, and 2FA security.',
	routeUrl: '/admin/users',
})
</script>

<template>
	<div class="w-full space-y-6 p-6">
		<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
			<div class="space-y-1">
				<h1 class="text-3xl font-bold tracking-tight">{{ t(title) }}</h1>
				<p class="text-muted-foreground text-sm">
					{{ t(description) }}
				</p>
			</div>
			<Link
				:href="routeUrl"
				:class="buttonVariants({ variant: 'outline' })"
				class="gap-2 self-start sm:self-auto"
			>
				<ArrowLeft class="h-4 w-4" /> {{ t('Back to list') }}
			</Link>
		</div>

		<FlashMessages />

		<div class="space-y-4">
			<!-- Item list container -->
			<div class="w-full rounded-xl border-0 shadow-none md:border">
				<div class="w-full space-y-2 py-6 md:p-6">
					<slot />
				</div>
				<div class="w-full">
					<slot name="pagination" />
				</div>
			</div>
		</div>
	</div>
</template>
