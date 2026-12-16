<script setup lang="ts">
import LeadContactForm from '@/components/utils/leads/LeadContactForm.vue'
import Header from '@/pages/website/Header.vue'
import Footer from '@/pages/website/Footer.vue'
</script>

<template>
	<header>
		<Header />
	</header>
	<main>
		<slot />
	</main>
	<footer>
		<Footer />
	</footer>
	<LeadContactForm />
</template>
