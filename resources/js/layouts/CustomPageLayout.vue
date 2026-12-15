<script setup lang="ts">
import ContactForm from '@/components/fallback/ContactForm.vue'
import Header from '@/components/fallback/Header.vue'
import Footer from '@/components/fallback/Footer.vue'
import { CustomPage } from '@/utils/pages/helpers'
import { Head } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

const props = defineProps<{
	page: CustomPage
	links: any
}>()
</script>

<template>
	<Head :title="t(page.title as string)">
		<meta v-if="page.description" name="description" :content="t(page.description)" />
	</Head>

	<div class="custom-page m-0 w-full p-0">
		<Header v-if="page.show_menu" :links="links" />
		<!-- Theme width -->
		<main v-if="page.show_menu" class="prose mx-auto flow-root w-full max-w-7xl px-8">
			<slot />
		</main>
		<!-- Full width -->
		<main v-else class="prose flow-root w-full max-w-none">
			<slot />
		</main>
		<Footer v-if="page.show_footer" :links="links" />
		<ContactForm v-if="page.show_form" />
	</div>
</template>

<style>
.custom-page code {
	white-space: pre-wrap;
}
</style>
