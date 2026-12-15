<script setup lang="ts">
import AdminActionLayout from '@/layouts/panel/AdminActionLayout.vue'
import LeadClientInfo from '@/components/utils/leads/LeadClientInfo.vue'
import { buttonVariants } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Label } from '@/components/ui/label'
import { formatDateTime } from '@/utils/pages/helpers'
import { Link } from '@inertiajs/vue3'
import { Edit2 } from '@lucide/vue'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

// Admin layout
const title = 'Lead'
const description = 'Detailed information about the lead.'
const routeUrl = '/admin/leads'

const props = defineProps<{
	payload: any
}>()
</script>

<template>
	<AdminActionLayout :title="title" :description="description" :route-url="routeUrl">
		<LeadClientInfo :payload="payload" />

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
					<Label>{{ t('Name') }}</Label>
					<p>{{ payload.name }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Email') }}</Label>
					<p>{{ payload.email }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Phone') }}</Label>
					<p>{{ payload.phone }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Message') }}</Label>
					<div class="whitespace-pre-line">{{ payload.message }}</div>
				</div>

				<div class="w-full">
					<Label>{{ t('Note') }}</Label>
					<div class="whitespace-pre-line">{{ payload.note ?? t('No content') }}</div>
				</div>

				<div class="w-full">
					<Label>{{ t('Status') }}</Label>
					<p>{{ payload.status }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Cost') }}</Label>
					<p>{{ payload.cost }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Trader') }}</Label>
					<p>{{ payload?.trader?.name ?? t('Select trader') }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Trader (backup)') }}</Label>
					<p>{{ payload?.backup_trader?.name ?? t('Select backup trader') }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Utm source') }}</Label>
					<p>{{ payload.utm_source }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Utm campaing') }}</Label>
					<p>{{ payload.utm_campaing }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Utm medium') }}</Label>
					<p>{{ payload.utm_medium }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Ip address') }}</Label>
					<p>{{ payload.ip }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Url') }}</Label>
					<p>{{ payload.url }}</p>
				</div>

				<div class="w-full">
					<Label>{{ t('Browser') }}</Label>
					<p>{{ payload.browser }}</p>
				</div>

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
