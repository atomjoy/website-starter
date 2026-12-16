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
	<div class="p-4">
		<div class="flex justify-between items-center mb-4">
			<div>
				<h1 class="text-xl font-bold">{{ t(title) }}</h1>
				<p class="text-sm text-gray-500">{{ t(description) }}</p>
			</div>
			<Link
				:href="routeUrl"
				class="flex gap-2 items-center px-4 py-2 text-sm font-medium rounded hover:bg-gray-600 bg-black text-white"
			>
				← Back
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
