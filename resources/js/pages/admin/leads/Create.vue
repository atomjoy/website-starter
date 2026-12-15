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

const title = 'New Lead'
const description = 'Create a new lead.'
const routeUrl = '/admin/leads'

const props = defineProps<{ users: any }>()

const form = useForm<{
	name: string
	email: string
	phone: string
	message: string
	note: string
	utm_source: string
	status: string
	cost: number
	user_id: number | null
}>({
	name: '',
	email: '',
	phone: '',
	message: '',
	note: '',
	utm_source: 'trader',
	status: 'pending',
	cost: 0,
	user_id: null,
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
						rows="2"
						class="border-input mt-1 min-h-48 w-full rounded shadow-none"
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
						rows="2"
						class="border-input mt-1 min-h-48 w-full rounded shadow-none"
					/>
					<div v-if="form.errors.note" class="mt-1 text-xs text-red-500">
						{{ form.errors.note }}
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
								<SelectItem v-for="item in users" :key="item.id" :value="item.id">
									{{ item.name }}
								</SelectItem>
							</SelectGroup>
						</SelectContent>
					</Select>
				</div>
			</div>

			<div class="mt-6 flex justify-end rounded-b-lg border-t py-0 pt-6">
				<Button type="submit" :disabled="form.processing" class="gap-2">
					<Loader2 v-if="form.processing" class="h-4 w-4 animate-spin" />
					<Plus v-else class="h-4 w-4" /> {{ t('Create') }}
				</Button>
			</div>
		</form>
	</AdminActionLayout>
</template>
