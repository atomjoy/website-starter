<script setup lang="ts">
import LeadContactForm from '@/components/utils/leads/LeadContactForm.vue'
import PageMenu from '@/pages/website/PageMenu.vue'
import PageFooter from '@/pages/website/PageFooter.vue'
</script>

<template>
	<header>
		<PageMenu />
	</header>
	<main>
		<slot />
	</main>
	<footer>
		<PageFooter />
	</footer>
	<LeadContactForm />
</template>
