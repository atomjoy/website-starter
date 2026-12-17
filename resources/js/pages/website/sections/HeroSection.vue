<script setup lang="ts">
import SectionWrapper from '@/components/atoms/SectionWrapper.vue'
import { ArrowRight } from '@lucide/vue'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

const props = defineProps<{
	cityName: string | null
}>()
</script>

<template>
	<section id="hero">
		<SectionWrapper>
			<div class="md:flex md:gap-[1%]">
				<div class="w-full p-6 pl-0">
					<h1 class="mb-6 text-center text-6xl md:text-left">
						{{ t('Responsive Website Creation') }}
						<span class="text-custom">{{ cityName ?? 'Przasnysz' }}</span>
					</h1>
					<p class="mb-8 max-md:text-center">
						{{
							t(
								'I develop modern websites and web applications. I tailor each site to the clients specific technical requirements, ensuring complete consistency throughout the entire process—without compromising between design and code.',
							)
						}}
					</p>
					<div class="text-center md:text-left">
						<a
							href="#kontakt"
							class="bg-custom mx-auto inline-flex grow-0 gap-2 rounded-3xl px-6 py-4 text-black hover:animate-[shake_0.5s_ease-in-out_infinite] hover:text-white hover:shadow-xl"
						>
							{{ t('Ask about the project') }} <ArrowRight class="text-sm" />
						</a>
					</div>
				</div>
				<div class="w-full p-6 pr-0">
					<img
						alt="Banner image"
						src="default/banner.webp"
						class="max-h-96 w-full rounded-2xl object-cover"
					/>
				</div>
			</div>
		</SectionWrapper>
	</section>
</template>
