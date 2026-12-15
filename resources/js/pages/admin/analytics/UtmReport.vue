<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import {
	Table,
	TableBody,
	TableCell,
	TableHead,
	TableHeader,
	TableRow,
} from '@/components/ui/table'
import { Badge } from '@/components/ui/badge'
import ChartLineUtm from '@/components/utils/charts/ChartLineUtm.vue'
import { Mouse, ShoppingCart, UserPlus } from '@lucide/vue'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

interface UtmTrend {
	date: string
	clicks: number
	registrations: number
	orders: number
}

interface UtmSource {
	utm_source: string | null
	utm_medium: string | null
	total_clicks: number
	total_registrations: number
	total_orders: number
}

interface UtmCampaign {
	utm_campaign: string | null
	utm_source: string | null
	total_clicks: number
	total_registrations: number
	total_orders: number
}

const props = defineProps<{
	trendsData: UtmTrend[]
	topSources: UtmSource[]
	topCampaigns: UtmCampaign[]
}>()

// Calculate summary values for KPI cards at the top of the page
const totalClicks = props.trendsData.reduce((sum, item) => sum + item.clicks, 0)
const totalRegistrations = props.trendsData.reduce((sum, item) => sum + item.registrations, 0)
const totalOrders = props.trendsData.reduce((sum, item) => sum + item.orders, 0)
</script>

<template>
	<Head :title="t('UTM Reports')" />

	<div class="bg-background text-foreground flex-1 space-y-4 p-8 pt-6">
		<div class="flex items-center justify-between space-y-2">
			<div>
				<h2 class="text-3xl font-bold tracking-tight">
					{{ t('UTM Analytics & Conversion') }}
				</h2>
				<p class="text-muted-foreground text-sm">
					{{
						t(
							'Reliable marketing campaign statistics from the last 7 days with data integrity.',
						)
					}}
				</p>
			</div>
		</div>

		<!-- KPI Cards (Shadcn Card) -->
		<div class="grid gap-4 md:grid-cols-3">
			<Card class="border shadow-none">
				<CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
					<CardTitle class="text-sm font-medium">{{ t('Unique Clicks') }}</CardTitle>
					<div class="text-chart-1 h-4 w-4"><Mouse /></div>
				</CardHeader>
				<CardContent>
					<div class="text-chart-1 text-2xl font-bold">{{ totalClicks }}</div>
					<p class="text-muted-foreground text-xs">
						{{ t('Total visits from UTM links') }}
					</p>
				</CardContent>
			</Card>

			<Card class="border shadow-none">
				<CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
					<CardTitle class="text-sm font-medium">{{ t('New Registrations') }}</CardTitle>
					<div class="text-chart-2 h-4 w-4"><UserPlus /></div>
				</CardHeader>
				<CardContent>
					<div class="text-chart-2 text-2xl font-bold">{{ totalRegistrations }}</div>
					<p class="text-muted-foreground text-xs">
						{{ t('Accounts created directly from campaigns') }}
					</p>
				</CardContent>
			</Card>

			<Card class="border shadow-none">
				<CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
					<CardTitle class="text-sm font-medium">{{ t('Orders Placed') }}</CardTitle>
					<div class="text-chart-3 h-4 w-4"><ShoppingCart /></div>
				</CardHeader>
				<CardContent>
					<div class="text-chart-3 text-2xl font-bold">{{ totalOrders }}</div>
					<p class="text-muted-foreground text-xs">{{ t('Completed transactions') }}</p>
				</CardContent>
			</Card>
		</div>

		<!-- Shadcn Line Chart -->
		<ChartLineUtm :trends-data="trendsData" />

		<!-- Detailed Tables -->
		<div class="grid gap-4 md:grid-cols-1 lg:grid-cols-2">
			<!-- Table: Sources -->
			<Card class="border shadow-none">
				<CardHeader>
					<CardTitle>{{ t('Top 10 Traffic Sources') }}</CardTitle>
					<CardDescription>
						{{ t('Performance breakdown by Source / Medium.') }}
					</CardDescription>
				</CardHeader>
				<CardContent>
					<Table>
						<TableHeader>
							<TableRow>
								<TableHead>{{ t('Source / Medium') }}</TableHead>
								<TableHead class="text-center">{{ t('Clicks') }}</TableHead>
								<TableHead class="text-center">{{ t('Registrations') }}</TableHead>
								<TableHead class="text-center">{{ t('Orders') }}</TableHead>
							</TableRow>
						</TableHeader>
						<TableBody>
							<TableRow v-for="(source, index) in topSources" :key="index">
								<TableCell class="font-medium">
									<Badge variant="outline" class="mr-2">{{
										source.utm_source || t('direct')
									}}</Badge>
									<span class="text-muted-foreground text-xs">{{
										source.utm_medium || t('none')
									}}</span>
								</TableCell>
								<TableCell class="text-center">{{ source.total_clicks }}</TableCell>
								<TableCell class="text-center font-medium text-emerald-600">{{
									source.total_registrations
								}}</TableCell>
								<TableCell class="text-center font-bold text-blue-600">{{
									source.total_orders
								}}</TableCell>
							</TableRow>
						</TableBody>
					</Table>
				</CardContent>
			</Card>

			<!-- Table: Campaigns -->
			<Card class="border shadow-none">
				<CardHeader>
					<CardTitle>{{ t('Top 10 Campaigns') }}</CardTitle>
					<CardDescription>
						{{ t('Performance comparison of named marketing campaigns.') }}
					</CardDescription>
				</CardHeader>
				<CardContent>
					<Table>
						<TableHeader>
							<TableRow>
								<TableHead>{{ t('Campaign Name') }}</TableHead>
								<TableHead>{{ t('Source') }}</TableHead>
								<TableHead class="text-center">{{ t('Registrations') }}</TableHead>
								<TableHead class="text-center">{{ t('Orders') }}</TableHead>
							</TableRow>
						</TableHeader>
						<TableBody>
							<TableRow v-for="(campaign, index) in topCampaigns" :key="index">
								<TableCell class="text-primary font-medium">
									{{ campaign.utm_campaign || t('Organic Traffic') }}
								</TableCell>
								<TableCell class="text-muted-foreground text-xs">{{
									campaign.utm_source || '-'
								}}</TableCell>
								<TableCell class="text-center font-medium text-emerald-600">{{
									campaign.total_registrations
								}}</TableCell>
								<TableCell class="text-center font-bold text-blue-600">{{
									campaign.total_orders
								}}</TableCell>
							</TableRow>
						</TableBody>
					</Table>
				</CardContent>
			</Card>
		</div>
	</div>
</template>
