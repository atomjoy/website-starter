<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

withDefaults(
	defineProps<{
		payload?: Record<string, any>
	}>(),
	{
		payload: () => ({}),
	},
)
</script>

<template>
	<Head :title="$page.props.seo?.title ?? 'Welcome'">
		<meta
			v-if="$page.props.seo?.description"
			:content="t($page.props.seo?.description)"
			name="description"
		/>
	</Head>

	<div class="min-h-screen">
		<h1 class="p-6 text-2xl text-center">{{ t('Welcome') }}</h1>
	</div>
</template>
