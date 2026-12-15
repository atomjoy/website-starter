<script setup lang="ts">
import AdminActionLayout from '@/layouts/panel/AdminActionLayout.vue'
import FormErrors from '@/components/utils/errors/FormErrors.vue'
import { hasRole } from '@/utils/pages/roles'
import { Loader2, Save } from '@lucide/vue'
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
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()

// Admin layout
const title = 'Edit Deal'
const description = 'Update your deal details.'
const routeUrl = '/admin/deals'

const props = defineProps<{ payload: any; users: any; statuses: Array<string> }>()

const form = useForm<{
	_method: 'PUT'
	title: string
	lost_reason: string
	note: string
	status: string
	actual_value: number
	estimated_value: number
	user_id: number | null
	backup_user_id: number | null
}>({
	_method: 'PUT',
	title: props.payload.title,
	lost_reason: props.payload.lost_reason,
	note: props.payload.note,
	status: props.payload.status,
	actual_value: props.payload.actual_value ?? 0,
	estimated_value: props.payload.estimated_value ?? 0,
	user_id: props.payload.user_id,
	backup_user_id: props.payload.backup_user_id,
})

const submit = () => {
	form.put(routeUrl + `/${props.payload.id}`, {
		forceFormData: true,
		onSuccess: () => {},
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
				<FormErrors :errors="form.errors" />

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
						{{ t('Estimated value') }}
					</Label>
					<Input
						v-model="form.estimated_value"
						step="0.01"
						type="number"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.estimated_value" class="mt-1 text-xs text-red-500">
						{{ form.errors.estimated_value }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Actual value') }}
					</Label>
					<Input
						v-model="form.actual_value"
						step="0.01"
						type="number"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.actual_value" class="mt-1 text-xs text-red-500">
						{{ form.errors.actual_value }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Note') }}
					</Label>
					<Textarea
						v-model="form.note"
						rows="8"
						class="border-input mt-1 w-full rounded shadow-none"
					/>
					<div v-if="form.errors.note" class="mt-1 text-xs text-red-500">
						{{ form.errors.note }}
					</div>
				</div>

				<div
					v-if="
						hasRole($page.props.auth.user, 'admin') ||
						hasRole($page.props.auth.user, 'superadmin')
					"
				>
					<Label>
						{{ t('Trader') }}
					</Label>
					<Select
						v-model="form.user_id"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					>
						<SelectTrigger class="mt-1 w-full shadow-none focus:shadow-none">
							<SelectValue placeholder="Select" />
						</SelectTrigger>
						<SelectContent>
							<SelectGroup>
								<SelectLabel>{{ t('Trader') }}</SelectLabel>
								<SelectItem :key="0" :value="null"> {{ t('Empty') }} </SelectItem>
								<SelectItem v-for="item in users" :key="item.id" :value="item.id">
									{{ item.name }}
								</SelectItem>
							</SelectGroup>
						</SelectContent>
					</Select>
				</div>

				<div
					v-if="
						hasRole($page.props.auth.user, 'admin') ||
						hasRole($page.props.auth.user, 'superadmin')
					"
				>
					<Label>
						{{ t('Trader (backup)') }}
					</Label>
					<Select
						v-model="form.backup_user_id"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					>
						<SelectTrigger class="mt-1 w-full shadow-none focus:shadow-none">
							<SelectValue placeholder="Select" />
						</SelectTrigger>
						<SelectContent>
							<SelectGroup>
								<SelectLabel>{{ t('Trader (backup)') }}</SelectLabel>
								<SelectItem :key="0" :value="null"> {{ t('Empty') }} </SelectItem>
								<SelectItem v-for="item in users" :key="item.id" :value="item.id">
									{{ item.name }}
								</SelectItem>
							</SelectGroup>
						</SelectContent>
					</Select>
				</div>

				<div>
					<Label>
						{{ t('Status') }}
					</Label>
					<Select v-model="form.status">
						<SelectTrigger class="mt-1 w-full shadow-none focus:shadow-none">
							<SelectValue placeholder="Select" />
						</SelectTrigger>
						<SelectContent>
							<SelectGroup>
								<SelectLabel>{{ t('Status') }}</SelectLabel>
								<SelectItem
									v-for="status in statuses"
									:key="status"
									:value="status"
								>
									{{ status }}
								</SelectItem>
							</SelectGroup>
						</SelectContent>
					</Select>
					<div v-if="form.errors.status" class="mt-1 text-xs text-red-500">
						{{ form.errors.status }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Lost reason') }}
					</Label>
					<Input
						v-model="form.lost_reason"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.lost_reason" class="mt-1 text-xs text-red-500">
						{{ form.errors.lost_reason }}
					</div>
				</div>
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
