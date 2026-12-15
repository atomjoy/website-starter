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
const title = 'Edit Lead'
const description = 'Update your lead details.'
const routeUrl = '/admin/leads'

const props = defineProps<{ payload: any; users: any; statuses: Array<string> }>()

const form = useForm<{
	_method: 'PUT'
	name: string
	email: string
	phone: string
	message: string
	note: string
	utm_source: string
	status: string
	cost: number
	score: number
	user_id: number | null
	backup_user_id: number | null
	qualification_level: number
	has_budget: boolean
	has_authority: boolean
	has_defined_need: boolean
	has_timeline: boolean
	note_has_budget: string
	note_has_authority: string
	note_has_defined_need: string
	note_has_timeline: string
}>({
	_method: 'PUT',
	name: props.payload.name,
	email: props.payload.email,
	phone: props.payload.phone,
	message: props.payload.message,
	note: props.payload.note,
	utm_source: props.payload.utm_source,
	status: props.payload.status,
	cost: props.payload.cost ?? 0.0,
	score: props.payload.score ?? 0,
	user_id: props.payload.user_id,
	backup_user_id: props.payload.backup_user_id,
	qualification_level: props.payload.qualification_level,
	has_budget: props.payload.has_budget,
	has_authority: props.payload.has_authority,
	has_defined_need: props.payload.has_defined_need,
	has_timeline: props.payload.has_timeline,
	note_has_budget: props.payload.note_has_budget,
	note_has_authority: props.payload.note_has_authority,
	note_has_defined_need: props.payload.note_has_defined_need,
	note_has_timeline: props.payload.note_has_timeline,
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
			<h3 class="mb-1 font-bold">{{ t('Lead details') }}</h3>
			<p class="text-muted-foreground mb-6 text-sm">
				{{ t('Enter your lead details.') }}
			</p>
		</div>

		<form @submit.prevent="submit">
			<div class="space-y-4">
				<FormErrors :errors="form.errors" />

				<div>
					<Label>
						{{ t('Name') }}
					</Label>
					<Input
						v-model="form.name"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.name" class="mt-1 text-xs text-red-500">
						{{ form.errors.name }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Email') }}
					</Label>
					<Input
						v-model="form.email"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.email" class="mt-1 text-xs text-red-500">
						{{ form.errors.email }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Phone') }}
					</Label>
					<Input
						v-model="form.phone"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.phone" class="mt-1 text-xs text-red-500">
						{{ form.errors.phone }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Message') }}
					</Label>
					<Textarea
						v-model="form.message"
						rows="8"
						class="border-input mt-1 w-full rounded shadow-none"
					/>
					<div v-if="form.errors.message" class="mt-1 text-xs text-red-500">
						{{ form.errors.message }}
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

				<div>
					<Label>
						{{ t('Utm source') }}
					</Label>
					<Input
						v-model="form.utm_source"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.utm_source" class="mt-1 text-xs text-red-500">
						{{ form.errors.utm_source }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Cost') }}
					</Label>
					<Input
						v-model="form.cost"
						step="0.01"
						type="number"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.cost" class="mt-1 text-xs text-red-500">
						{{ form.errors.cost }}
					</div>
				</div>

				<div>
					<Label>
						{{ t('Score') }}
					</Label>
					<Input
						v-model="form.score"
						type="text"
						class="border-input mt-1 w-full rounded shadow-none focus:border-blue-500 focus:ring-blue-500"
					/>
					<div v-if="form.errors.score" class="mt-1 text-xs text-red-500">
						{{ form.errors.score }}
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
						{{ t('Qualification level (BANT - required for status qualified)') }}
					</Label>
				</div>

				<!-- 1. BUDŻET -->
				<div class="border-b pb-4">
					<div class="flex items-center space-x-3">
						<input type="checkbox" id="has_budget" v-model="form.has_budget" />
						<Label for="has_budget">{{ t('Has budget') }}</Label>
					</div>
					<div v-if="form.errors.has_budget" class="mt-1 text-xs text-red-500">
						{{ form.errors.has_budget }}
					</div>
					<!-- Notatka wyświetla się tylko jeśli checkbox jest zaznaczony -->
					<div v-if="form.has_budget" class="mt-2 pl-6">
						<Textarea
							v-model="form.note_has_budget"
							class="w-full border p-2 text-sm shadow-none"
						></Textarea>
						<div v-if="form.errors.note_has_budget" class="mt-1 text-xs text-red-500">
							{{ form.errors.note_has_budget }}
						</div>
					</div>
				</div>

				<!-- 2. DECYZYJNOŚĆ (Authority) -->
				<div class="border-b pb-4">
					<div class="flex items-center space-x-3">
						<input type="checkbox" id="has_authority" v-model="form.has_authority" />
						<Label for="has_authority">{{ t('Has authority') }}</Label>
					</div>
					<div v-if="form.errors.has_authority" class="mt-1 text-xs text-red-500">
						{{ form.errors.has_authority }}
					</div>
					<div v-if="form.has_authority" class="mt-2 pl-6">
						<Textarea
							v-model="form.note_has_authority"
							class="w-full border p-2 text-sm shadow-none"
						></Textarea>
						<div
							v-if="form.errors.note_has_authority"
							class="mt-1 text-xs text-red-500"
						>
							{{ form.errors.note_has_authority }}
						</div>
					</div>
				</div>

				<!-- 3. POTRZEBA (Defined Need) -->
				<div class="border-b pb-4">
					<div class="flex items-center space-x-3">
						<input
							type="checkbox"
							id="has_defined_need"
							v-model="form.has_defined_need"
						/>
						<Label for="has_defined_need">{{ t('Has defined need') }}</Label>
					</div>
					<div v-if="form.errors.has_defined_need" class="mt-1 text-xs text-red-500">
						{{ form.errors.has_defined_need }}
					</div>
					<div v-if="form.has_defined_need" class="mt-2 pl-6">
						<Textarea
							v-model="form.note_has_defined_need"
							class="w-full border p-2 text-sm shadow-none"
						></Textarea>
						<div
							v-if="form.errors.note_has_defined_need"
							class="mt-1 text-xs text-red-500"
						>
							{{ form.errors.note_has_defined_need }}
						</div>
					</div>
				</div>

				<!-- 4. CZAS REALIZACJI (Timeline) -->
				<div class="border-b pb-4">
					<div class="flex items-center space-x-3">
						<input type="checkbox" id="has_timeline" v-model="form.has_timeline" />
						<Label for="has_timeline">{{ t('Has timeline') }}</Label>
					</div>
					<div v-if="form.errors.has_timeline" class="mt-1 text-xs text-red-500">
						{{ form.errors.has_timeline }}
					</div>
					<div v-if="form.has_timeline" class="mt-2 pl-6">
						<Textarea
							v-model="form.note_has_timeline"
							class="w-full border p-2 text-sm shadow-none"
						></Textarea>
						<div v-if="form.errors.note_has_timeline" class="mt-1 text-xs text-red-500">
							{{ form.errors.note_has_timeline }}
						</div>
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
