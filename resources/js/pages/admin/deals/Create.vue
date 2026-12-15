<script setup lang="ts">
import AdminActionLayout from '@/layouts/panel/AdminActionLayout.vue'
import { hasRole } from '@/utils/pages/roles'
import { useForm } from '@inertiajs/vue3'
import { Plus, Loader2 } from '@lucide/vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import {
	Select,
	SelectContent,
	SelectGroup,
	SelectItem,
	SelectLabel,
	SelectTrigger,
	SelectValue,
} from '@/components/ui/select'
import { useI18n } from 'vue-i18n'
import FormErrors from '@/components/utils/errors/FormErrors.vue'
const { t } = useI18n()

const title = 'New Deal'
const description = 'Create a new deal.'
const routeUrl = '/admin/deals'

const props = defineProps<{ users: any }>()

const form = useForm<{
	title: string
	lost_reason: string
	note: string
	status: string
	actual_value: number
	estimated_value: number
	user_id: number | null
	backup_user_id: number | null
}>({
	title: '',
	lost_reason: '',
	note: '',
	status: 'proposal_preparation',
	actual_value: 0,
	estimated_value: 0,
	user_id: null,
	backup_user_id: null,
})

const submit = () => {
	form.post(routeUrl, {
		forceFormData: true,
		// preserveScroll: true,
	})
}
</script>

<template>
	<AdminActionLayout :title="title" :description="description" :route-url="routeUrl">
		<div>
			<h3 class="mb-1 font-bold">{{ t('Deal details') }}</h3>
			<p class="text-muted-foreground mb-6 text-sm">
				{{ t('Enter your deal details.') }}
			</p>
		</div>

		<form @submit.prevent="submit">
			<div class="space-y-4">
				<FormErrors :errors="form.errors" :show-all="true" />

				<div class="text-red-500">
					{{ t('Create a lead, then change its status to qualified!') }}
				</div>
			</div>

			<div class="mt-6 flex justify-end rounded-b-lg border-t py-0 pt-6">
				<Button type="submit" :disabled="true" class="gap-2">
					<Loader2 v-if="form.processing" class="h-4 w-4 animate-spin" />
					<Plus v-else class="h-4 w-4" /> {{ t('Create') }}
				</Button>

				<!-- Default -->
				<!-- <Button type="submit" :disabled="form.processing" class="gap-2">
					<Loader2 v-if="form.processing" class="h-4 w-4 animate-spin" />
					<Plus v-else class="h-4 w-4" /> {{ t('Create') }}
				</Button> -->
			</div>
		</form>
	</AdminActionLayout>
</template>
