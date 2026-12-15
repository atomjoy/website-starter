<script setup lang="ts">
import AdminActionLayout from '@/layouts/panel/AdminActionLayout.vue'
import LeadClientInfo from '@/components/utils/leads/LeadClientInfo.vue'
import { buttonVariants } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Label } from '@/components/ui/label'
import { formatDateTime } from '@/utils/pages/helpers'
import { Link } from '@inertiajs/vue3'
import { Edit2, History, ArrowRight } from '@lucide/vue'
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card'
import { useI18n } from 'vue-i18n'
import LeadHistoryInfo from '@/components/utils/leads/LeadHistoryInfo.vue'
import RestoreLeadButton from '@/components/utils/leads/RestoreLeadButton.vue'
const { t } = useI18n()

// Admin layout
const title = 'Lead'
const description = 'Detailed information about the lead.'
const routeUrl = '/admin/leads'

const props = defineProps<{
	payload: any
	histories: any
	is_deleted: any
}>()
</script>

<template>
	<AdminActionLayout :title="title" :description="description" :route-url="routeUrl">
		<RestoreLeadButton :payload="payload" :is_deleted="is_deleted" />

		<LeadClientInfo :payload="payload" />

		<div class="space-y-6">
			<!-- GŁÓWNA SIATKA (DANE LEADA) -->
			<div class="grid grid-cols-1 gap-6 md:grid-cols-3">
				<!-- Podstawowe dane kontaktowe -->
				<Card class="shadow-none">
					<CardHeader>
						<CardTitle
							class="flex items-center justify-between text-base font-semibold"
						>
							{{ t('Contact Information') }}
							<Badge variant="secondary">#{{ payload.id }}</Badge>
						</CardTitle>
					</CardHeader>
					<CardContent class="space-y-4">
						<div>
							<Label class="text-muted-foreground text-xs">{{ t('Name') }}</Label>
							<p class="mt-0.5 text-sm font-medium">{{ payload.name }}</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{ t('Email') }}</Label>
							<p class="mt-0.5 text-sm font-medium">{{ payload.email }}</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{ t('Phone') }}</Label>
							<p class="mt-0.5 text-sm font-medium">{{ payload.phone || '-' }}</p>
						</div>
					</CardContent>
				</Card>

				<!-- Szczegóły Handlowe & Status -->
				<Card class="shadow-none">
					<CardHeader>
						<CardTitle class="text-base font-semibold">{{
							t('Deal Details')
						}}</CardTitle>
					</CardHeader>
					<CardContent class="space-y-4">
						<div>
							<Label class="text-muted-foreground text-xs">{{ t('Status') }}</Label>
							<p class="text-primary mt-0.5 text-sm font-semibold">
								{{ payload.status }}
							</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{ t('Cost') }}</Label>
							<p class="mt-0.5 text-sm font-medium">
								{{ payload.cost ?? '0.00' }}
							</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{ t('Trader') }}</Label>
							<p class="mt-0.5 text-sm font-medium">
								{{ payload?.trader?.name ?? t('Select trader') }}
							</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{
								t('Trader (backup)')
							}}</Label>
							<p class="mt-0.5 text-sm font-medium">
								{{ payload?.backup_trader?.name ?? t('Select backup trader') }}
							</p>
						</div>
					</CardContent>
				</Card>

				<!-- Analityka Marketingowa & Systemowa -->
				<Card class="shadow-none">
					<CardHeader>
						<CardTitle class="text-base font-semibold">{{
							t('Marketing & System')
						}}</CardTitle>
					</CardHeader>
					<CardContent class="space-y-3 text-sm">
						<div class="grid grid-cols-2 gap-2 border-b pb-2">
							<div>
								<span class="text-muted-foreground block text-xs">{{
									t('Source')
								}}</span>
								<span class="font-mono text-xs">{{
									payload.utm_source || '-'
								}}</span>
							</div>
							<div>
								<span class="text-muted-foreground block text-xs">{{
									t('Medium')
								}}</span>
								<span class="font-mono text-xs">{{
									payload.utm_medium || '-'
								}}</span>
							</div>
						</div>
						<div class="border-b pb-2">
							<span class="text-muted-foreground block text-xs">{{
								t('Campaign')
							}}</span>
							<span class="font-mono text-xs">{{ payload.utm_campaing || '-' }}</span>
						</div>
						<div class="space-y-1 pt-1 text-xs">
							<p>
								<span class="text-muted-foreground">IP:</span>
								{{ payload.ip || '-' }}
							</p>
							<p class="truncate">
								<span class="text-muted-foreground">URL:</span>
								{{ payload.url || '-' }}
							</p>
							<p class="truncate">
								<span class="text-muted-foreground">Browser:</span>
								{{ payload.browser || '-' }}
							</p>
						</div>
					</CardContent>
				</Card>
			</div>

			<!-- HISTORIA LEADA -->
			<LeadHistoryInfo :histories="histories" />

			<!-- SYSTEMOWE DATY & PASEK AKCJI -->
			<div
				class="flex flex-col gap-4 border-t pt-4 sm:flex-row sm:items-center sm:justify-between"
			>
				<div class="text-muted-foreground flex gap-6 text-xs">
					<p>
						{{ t('Date of creation') }}:
						<span class="text-foreground font-medium">{{
							formatDateTime(payload.created_at)
						}}</span>
					</p>
					<p>
						{{ t('Last modified') }}:
						<span class="text-foreground font-medium">{{
							formatDateTime(payload.updated_at)
						}}</span>
					</p>
				</div>

				<div class="flex justify-end">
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
		</div>
	</AdminActionLayout>
</template>
