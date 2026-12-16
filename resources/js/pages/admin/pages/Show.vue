<script setup lang="ts">
import AdminActionLayout from '@/layouts/panel/AdminActionLayout.vue'
import { formatDateTime } from '@/utils/pages/helpers'
import { buttonVariants } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Label } from '@/components/ui/label'
import { Link } from '@inertiajs/vue3'
import { Edit2 } from '@lucide/vue'
import { useI18n } from 'vue-i18n'
import Textarea from '@/components/ui/textarea/Textarea.vue'
const { t } = useI18n()

// Admin layout
const title = 'Page'
const description = 'Detailed information about the page.'
const routeUrl = '/admin/pages'

const props = defineProps<{
	payload: any
}>()
</script>

<template>
	<AdminActionLayout :title="title" :description="description" :route-url="routeUrl">
		<div class="shadow-none">
			<div class="w-full space-y-6">
				<!-- ID Systemowe -->
				<div class="w-full">
					<Label>{{ t('ID') }}</Label>
					<div class="font-mono text-sm sm:col-span-2">
						<Badge variant="secondary">#{{ payload.id }}</Badge>
					</div>
				</div>

				<div class="w-full">
					<Label>{{ t('Title') }}</Label>
					<p>{{ payload.title }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Link name') }}</Label>
					<p>{{ payload.link_name }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Slug') }}</Label>
					<p>{{ payload.slug }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Description') }}</Label>
					<div>{{ payload.description }}</div>
				</div>

				<div class="w-full">
					<Label>{{ t('Content') }}</Label>
					<!-- <div class="whitespace-pre-line">{{ payload.content }}</div> -->
					<Textarea
						:model-value="payload.content"
						class="min-h-32 whitespace-pre-line"
					></Textarea>
				</div>

				<div class="w-full">
					<Label>{{ t('Show leads form') }}</Label>
					<p>{{ payload.show_form ? 'Yes' : 'No' }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Show menu') }}</Label>
					<p>{{ payload.show_menu ? 'Yes' : 'No' }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Show footer') }}</Label>
					<p>{{ payload.show_footer ? 'Yes' : 'No' }}</p>
				</div>

				<!-- <div class="w-full" v-if="payload.image">
					<Label>{{ t('Image') }}</Label>
					<p>{{ payload.image }}</p>
					<img
						:src="payload.image"
						class="mt-1 h-48 max-w-full rounded border object-cover"
					/>
				</div> -->

				<!-- Daty systemowe -->
				<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
					<div class="space-y-1">
						<div class="text-muted-foreground text-sm font-medium">
							{{ t('Date of creation') }}
						</div>
						<div class="text-sm font-medium">
							{{ formatDateTime(props.payload.created_at) }}
						</div>
					</div>
					<div class="space-y-1">
						<div class="text-muted-foreground text-sm font-medium">
							{{ t('Last modified') }}
						</div>
						<div class="text-sm font-medium">
							{{ formatDateTime(props.payload.updated_at) }}
						</div>
					</div>
				</div>
			</div>

			<!-- Dolny pasek akcji -->
			<div class="mt-6 flex justify-end rounded-b-lg border-t px-0 pt-6 pb-0">
				<Link
					:href="routeUrl + `/${payload.id}/edit`"
					:class="buttonVariants({ variant: 'default' })"
					class="gap-2"
				>
					<Edit2 class="h-4 w-4" />
					{{ t('Edit') }}
				</Link>
			</div>
		</div>
	</AdminActionLayout>
</template>
