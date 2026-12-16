<script setup lang="ts">
import AdminActionLayout from '@/layouts/panel/AdminActionLayout.vue'
import YesNoSelect from '@/components/utils/YesNoSelect.vue'
import SeoForm from '@/components/utils/seo/SeoForm.vue'
import { Loader2, Save } from '@lucide/vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { useForm, router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

// Admin layout
const title = 'Edit Page'
const description = 'Update your page details.'
const routeUrl = '/admin/pages'

const props = defineProps<{ payload: any; seo: any }>()

const form = useForm<{
	_method: 'PUT'
	title: string
	link_name: string
	slug: string
	description: string
	content: string
	show_form: number
	show_menu: number
	show_footer: number
	image: File | null
	// seo: {
	// 	title: string
	// 	description: string
	// 	keywords: string
	// 	canonical: string
	// 	alternates: string
	// 	schema: string
	// 	is_noindex: number
	// 	is_nofollow: number
	// }
}>({
	_method: 'PUT',
	title: props.payload.title,
	link_name: props.payload.link_name,
	slug: props.payload.slug,
	description: props.payload.description,
	content: props.payload.content,
	show_form: Number(props.payload.show_form),
	show_menu: Number(props.payload.show_menu),
	show_footer: Number(props.payload.show_footer),
	image: null,
	// Nie potrzebne tutaj
	// seo: {
	// 	title: props.seo.title || '',
	// 	description: props.seo.description || '',
	// 	keywords: props.seo.keywords || '',
	// 	canonical: props.seo.canonical || '',
	// 	alternates: props.seo.alternates || '',
	// 	schema: props.seo.schema || '',
	// 	is_noindex: Number(props.seo.is_noindex),
	// 	is_nofollow: Number(props.seo.is_nofollow),
	// },
})

const submit = () => {
	form.put(routeUrl + `/${props.payload.id}`, {
		forceFormData: true,
		onSuccess: () => {},
	})
}

const handleFileUpload = (event: Event) => {
	const target = event.target as HTMLInputElement
	if (target.files && target.files.length > 0) {
		form.image = target.files[0]
	}
}
</script>
<template>
	<AdminActionLayout :title="title" :description="description" :route-url="routeUrl">
		<div>
			<h3 class="mb-1 font-bold">{{ t('Page details') }}</h3>
			<p class="text-muted-foreground mb-6 text-sm">
				{{ t('Enter your page details.') }}
			</p>
		</div>

		<form @submit.prevent="submit">
			<div class="space-y-4">
				<div>
					<Label>
						{{ t('Title') }}
					</Label>
					<Input
						v-model="form.title"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.title" class="mt-1 text-xs text-red-500">
						{{ form.errors.title }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Link name') }}
					</Label>
					<Input
						v-model="form.link_name"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.link_name" class="mt-1 text-xs text-red-500">
						{{ form.errors.link_name }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Slug') }}
					</Label>
					<Input
						v-model="form.slug"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.slug" class="mt-1 text-xs text-red-500">
						{{ form.errors.slug }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Description') }}
					</Label>
					<Textarea
						v-model="form.description"
						rows="8"
						class="border-input mt-1 w-full rounded shadow-none"
					/>
					<div v-if="form.errors.description" class="mt-1 text-xs text-red-500">
						{{ form.errors.description }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Content') }}
					</Label>
					<Textarea
						v-model="form.content"
						rows="8"
						class="border-input mt-1 min-h-48 w-full rounded shadow-none"
					/>
					<div v-if="form.errors.content" class="mt-1 text-xs text-red-500">
						{{ form.errors.content }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Show form') }}
					</Label>
					<YesNoSelect v-model="form.show_form" />
					<div v-if="form.errors.show_form" class="mt-1 text-xs text-red-500">
						{{ form.errors.show_form }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Show menu') }}
					</Label>
					<YesNoSelect v-model="form.show_menu" />
					<div v-if="form.errors.show_menu" class="mt-1 text-xs text-red-500">
						{{ form.errors.show_menu }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Show footer') }}
					</Label>
					<YesNoSelect v-model="form.show_footer" />
					<div v-if="form.errors.show_footer" class="mt-1 text-xs text-red-500">
						{{ form.errors.show_footer }}
					</div>
				</div>

				<!-- Seo form (optional) -->
				<!-- <SeoForm :form="form" /> -->

				<!-- <div>
					<Label>
						{{ t('Image') }}
					</Label>
					<input
						type="file"
						@input="handleFileUpload"
						class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100"
					/>
					<div v-if="form.errors.image" class="mt-1 text-xs text-red-500">
						{{ form.errors.image }}
					</div>
					<div v-if="payload.image" class="mt-2 mb-2">
						<Label>{{ t('Current image') }}</Label>
						<img
							:src="payload.image"
							class="mt-1 h-48 max-w-full rounded border object-cover"
						/>
					</div>
				</div> -->
			</div>

			<div class="mt-6 flex justify-end rounded-b-lg border-t py-0 pt-6">
				<Button type="submit" :disabled="form.processing" class="gap-2">
					<Loader2 v-if="form.processing" class="h-4 w-4 animate-spin" />
					<Save v-else class="h-4 w-4" /> {{ t('Save') }}
				</Button>
			</div>
		</form>
	</AdminActionLayout>
</template>
