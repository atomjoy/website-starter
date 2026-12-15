<script setup lang="ts">
// import Chart from '@/components/utils/charts/ChartLine.vue'
import Chart from '@/components/utils/charts/Chart.vue'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

const props = defineProps<{
	currentRange: string
	metrics: any
	chartData: any
	topReferrers: any
	topPages: any
	topLocations: any
	devices: { os: any; browsers: any }
}>()

const changeRange = (rangeId: string) => {
	router.get('/admin/analytics', { range: rangeId }, { preserveState: true })
}
</script>

<template>
	<div class="min-h-screen p-6">
		<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
			<h1 class="text-2xl font-bold text-gray-900">{{ t('Server Statistics') }}</h1>

			<!-- PRZEŁĄCZNIK ZAKRESU DATY -->
			<div class="inline-flex rounded-lg bg-gray-200 p-0.5">
				<button
					v-for="option in [
						{ id: '7', label: t('7 days') },
						{ id: '30', label: t('30 days') },
						{ id: '90', label: t('90 days') },
						{ id: '180', label: t('180 days') },
						{ id: '365', label: t('Year') },
					]"
					:key="option.id"
					@click="changeRange(option.id)"
					:class="[
						'rounded-md px-3 py-1.5 text-xs font-medium transition-all',
						currentRange === option.id
							? 'bg-white text-gray-900 shadow-xs'
							: 'text-gray-500 hover:text-gray-900',
					]"
				>
					{{ option.label }}
				</button>
			</div>
		</div>

		<!-- KAFELKI Z METRYKAMI -->
		<div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">
			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<span class="text-xs font-medium tracking-wider text-gray-400 uppercase">{{
					t('Page views')
				}}</span>
				<div class="mt-1 text-3xl font-bold text-gray-900">{{ metrics.pageviews }}</div>
			</div>
			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<span class="text-xs font-medium tracking-wider text-gray-400 uppercase">{{
					t('Unique users')
				}}</span>
				<div class="mt-1 text-3xl font-bold text-gray-950">{{ metrics.unique_users }}</div>
			</div>
			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<span class="text-xs font-medium tracking-wider text-gray-400 uppercase">
					{{ t('Readership structure') }}
				</span>
				<div class="mt-1 flex items-center justify-between">
					<div>
						<div class="text-xs font-semibold text-gray-700">
							{{ t('New') }}: {{ metrics.new_visitors }} ({{
								metrics.new_percentage
							}}%)
						</div>
						<div class="text-custom mt-0.5 text-xs font-semibold">
							{{ t('Returning') }}: {{ metrics.returning_visitors }} ({{
								metrics.returning_percentage
							}}%)
						</div>
					</div>
					<div class="flex h-2 w-12 overflow-hidden rounded-full bg-gray-100">
						<div
							class="h-full bg-gray-300"
							:style="{ width: metrics.new_percentage + '%' }"
						></div>
						<div
							class="bg-custom h-full"
							:style="{ width: metrics.returning_percentage + '%' }"
						></div>
					</div>
				</div>
			</div>
		</div>

		<!-- CHART DATA -->
		<Chart :chart-data="chartData" class="mb-8 shadow-none" />

		<!-- LISTY I STATYSTYKI URZĄDZEŃ -->
		<div class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<h2 class="mb-3 text-xs font-bold tracking-wider text-gray-900 uppercase">
					{{ t('Most read') }}
				</h2>
				<div
					v-for="page in topPages"
					:key="page.url_path"
					class="flex justify-between border-b border-gray-50 py-1.5 text-xs last:border-0"
				>
					<span class="max-w-45 truncate font-mono text-gray-600">{{
						page.url_path
					}}</span>
					<span class="font-semibold text-gray-900">{{ page.views }}</span>
				</div>
			</div>

			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<h2 class="mb-3 text-xs font-bold tracking-wider text-gray-900 uppercase">
					{{ t('Traffic sources') }}
				</h2>
				<div
					v-for="(ref, i) in topReferrers"
					:key="i"
					class="flex justify-between border-b border-gray-50 py-1.5 text-xs last:border-0"
				>
					<span
						:class="
							ref.referrer_host === 'Bezpośredmie'
								? 'text-gray-400 italic'
								: 'font-medium text-gray-700'
						"
						>{{ ref.referrer_host }}</span
					>
					<span class="font-semibold text-gray-900">{{ ref.count }}</span>
				</div>
			</div>

			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<h2 class="mb-3 text-xs font-bold tracking-wider text-gray-900 uppercase">
					{{ t('Location') }}
				</h2>
				<div
					v-for="(loc, i) in topLocations"
					:key="i"
					class="flex justify-between border-b border-gray-50 py-1.5 text-xs last:border-0"
				>
					<span class="text-gray-700"
						>{{ loc.city }}
						<span class="text-[10px] font-bold text-gray-400"
							>[{{ loc.country_code }}]</span
						></span
					>
					<span class="font-semibold text-gray-900">{{ loc.visits }}</span>
				</div>
			</div>
		</div>

		<!-- SEKCJA URZĄDZEŃ (Dół ekranu) -->
		<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<h2 class="mb-3 text-xs font-bold tracking-wider text-gray-900 uppercase">
					{{ t('Operating Systems') }}
				</h2>
				<div
					v-for="os in devices.os"
					:key="os.os_name"
					class="flex justify-between border-b border-gray-50 py-2 text-xs last:border-0"
				>
					<span class="font-medium text-gray-700">{{ os.os_name }}</span>
					<span class="font-bold text-gray-900">{{ os.count }}</span>
				</div>
			</div>
			<div class="rounded-xl border border-gray-200 bg-white p-5">
				<h2 class="mb-3 text-xs font-bold tracking-wider text-gray-900 uppercase">
					{{ t('Browsers') }}
				</h2>
				<div
					v-for="br in devices.browsers"
					:key="br.browser_name"
					class="flex justify-between border-b border-gray-50 py-2 text-xs last:border-0"
				>
					<span class="font-medium text-gray-700">{{ br.browser_name }}</span>
					<span class="font-bold text-gray-900">{{ br.count }}</span>
				</div>
			</div>
		</div>
	</div>
</template>
