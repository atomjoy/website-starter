<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import HeroSection from './sections/HeroSection.vue'
import SectionWrapper from '@/components/atoms/SectionWrapper.vue'
import MarqueeTech from '@/components/elements/MarqueeTech.vue'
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
	<!-- <Head title="Overwrite vue homepage title">
		<meta :content="t('Home page seo description.')" name="description" />
	</Head> -->

	<div class="min-h-screen">
		<HeroSection city-name="Colorado" />
		<MarqueeTech />

		<SectionWrapper>
			<h2 class="text-2xl my-6">More sections goes here...</h2>
			<p class="my-6">
				Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquid, eveniet rerum
				perferendis numquam at nobis ea dolorum cumque sequi culpa eaque. Aliquam
				temporibus, quis voluptate autem accusamus laboriosam debitis. Repellat.
			</p>
		</SectionWrapper>
	</div>
</template>
