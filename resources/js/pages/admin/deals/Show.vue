<script setup lang="ts">
import AdminActionLayout from '@/layouts/panel/AdminActionLayout.vue'
import DealClientInfo from '@/components/utils/deals/DealClientInfoSlim.vue'
import DealHistoryInfo from '@/components/utils/deals/DealHistoryInfo.vue'
import { buttonVariants } from '@/components/ui/button'
import { Label } from '@/components/ui/label'
import { formatDateTime } from '@/utils/pages/helpers'
import { Link } from '@inertiajs/vue3'
import { Edit2, Calendar, Ban } from '@lucide/vue'
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card'
import { useI18n } from 'vue-i18n'
import RestoreDealButton from '@/components/utils/deals/RestoreDealButton.vue'
const { t } = useI18n()

// Admin layout configuration
const title = 'Deal'
const description = 'Detailed information about the sale deal.'
const routeUrl = '/admin/deals'

const props = defineProps<{
	payload: any
	histories: any
	is_deleted: any
}>()
</script>

<template>
	<AdminActionLayout :title="title" :description="description" :route-url="routeUrl">
		<RestoreDealButton :payload="payload" :is_deleted="is_deleted" />

		<DealClientInfo :payload="payload" />

		<div class="space-y-6">
			<div class="grid grid-cols-1 gap-6 md:grid-cols-3">
				<Card class="shadow-none">
					<CardHeader>
						<CardTitle class="text-base font-semibold">{{
							t('Deal Assignment')
						}}</CardTitle>
					</CardHeader>
					<CardContent class="space-y-4">
						<div>
							<Label class="text-muted-foreground text-xs">{{ t('Status') }}</Label>
							<p
								class="text-primary mt-0.5 text-sm font-semibold tracking-wider uppercase"
							>
								{{ payload.status }}
							</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{
								t('Responsible User')
							}}</Label>
							<p class="mt-0.5 text-sm font-medium">
								{{ payload?.trader?.name ?? t('Unassigned') }}
							</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{
								t('Backup User')
							}}</Label>
							<p class="mt-0.5 text-sm font-medium">
								{{ payload?.backup_trader?.name ?? t('No backup user') }}
							</p>
						</div>
					</CardContent>
				</Card>

				<Card class="shadow-none">
					<CardHeader>
						<CardTitle class="text-base font-semibold">{{ t('Financials') }}</CardTitle>
					</CardHeader>
					<CardContent class="space-y-4">
						<div>
							<Label class="text-muted-foreground text-xs">{{
								t('Estimated Value')
							}}</Label>
							<p class="mt-0.5 text-lg font-bold text-zinc-700 dark:text-zinc-300">
								{{ payload.estimated_value ?? '0.00' }}
								<span class="text-muted-foreground text-xs font-normal">PLN</span>
							</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{
								t('Actual Value')
							}}</Label>
							<p
								class="mt-0.5 text-lg font-bold text-emerald-600 dark:text-emerald-400"
							>
								{{ payload.actual_value ?? '0.00' }}
								<span class="text-muted-foreground text-xs font-normal">PLN</span>
							</p>
						</div>
						<div>
							<Label class="text-muted-foreground text-xs">{{
								t('Weighted Value')
							}}</Label>
							<p class="mt-0.5 text-lg font-bold text-blue-600 dark:text-blue-400">
								{{ payload.weighted_value ?? '0.00' }}
								<span class="text-muted-foreground text-xs font-normal">PLN</span>
							</p>
						</div>
					</CardContent>
				</Card>

				<Card class="shadow-none">
					<CardHeader>
						<CardTitle class="text-base font-semibold">{{
							t('Closing Analytics')
						}}</CardTitle>
					</CardHeader>
					<CardContent class="space-y-4">
						<div>
							<Label class="text-muted-foreground flex items-center gap-1 text-xs">
								<Calendar class="h-3 w-3" /> {{ t('Closed At') }}
							</Label>
							<p class="mt-0.5 text-sm font-medium">
								{{
									payload.closed_at
										? formatDateTime(payload.closed_at)
										: t('Deal is active')
								}}
							</p>
						</div>
						<div v-if="payload.lost_reason">
							<Label class="text-destructive flex items-center gap-1 text-xs">
								<Ban class="h-3 w-3" /> {{ t('Lost Reason') }}
							</Label>
							<p
								class="bg-destructive/10 text-destructive mt-1 rounded p-2 text-xs font-medium"
							>
								{{ payload.lost_reason }}
							</p>
						</div>
					</CardContent>
				</Card>
			</div>

			<DealHistoryInfo :histories="histories" />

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
