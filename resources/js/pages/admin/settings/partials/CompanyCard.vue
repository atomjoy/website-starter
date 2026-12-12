<script setup lang="ts">
import { update, destroyImage } from '@/actions/App/Http/Controllers/Admin/SettingController';
import { router, useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

interface CompanySettings {
    company_name?: string | null;
    company_nip?: string | null;
    company_email?: string | null;
    company_phone?: string | null;
    company_logo?: string | null;
    company_banner?: string | null;
    company_country?: string | null;
    company_street?: string | null;
    company_city?: string | null;
    company_postal?: string | null;
}

interface CompanyForm {
    company_name: string;
    company_nip: string;
    company_email: string;
    company_phone: string;
    company_logo: File | null;
    company_banner: File | null;
    company_country: string | null;
    company_street: string | null;
    company_city: string | null;
    company_postal: string | null;
}

const props = defineProps<{
    settings: CompanySettings;
}>();

const fileInput = ref<HTMLInputElement | null>(null);

const form = useForm<CompanyForm>({
    company_name: props.settings.company_name ?? '',
    company_nip: props.settings.company_nip ?? '',
    company_email: props.settings.company_email ?? '',
    company_phone: props.settings.company_phone ?? '',
    company_logo: null,
    company_banner: null,
    company_country: props.settings.company_country ?? '',
    company_street: props.settings.company_street ?? '',
    company_city: props.settings.company_city ?? '',
    company_postal: props.settings.company_postal ?? '',
});

const submit = (): void => {
    form.submit(update.post(), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            form.company_logo = null;
            form.company_banner = null;
            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
};

const onFileChange = (event: Event, field: keyof typeof form): void => {
    const target = event.target as HTMLInputElement;
    form[field] = (target.files?.[0] ?? null) as never;
};

const removeLogo = (field: keyof typeof form): void => {
    if (!confirm('Are you sure you want to delete the image?')) return;

    router.visit(destroyImage.delete(field), {
        preserveScroll: true,
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="p-6 rounded-lg space-y-4 border">
        <h2 class="text-lg font-semibold border-b pb-2">Company Info</h2>

        <div>
            <label class="block text-sm font-medium mb-1">Company</label>
            <input v-model="form.company_name" type="text" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_name" class="text-red-500 text-xs mt-1">{{ form.errors.company_name }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">NIP</label>
            <input v-model="form.company_nip" type="text" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_nip" class="text-red-500 text-xs mt-1">{{ form.errors.company_nip }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email address</label>
            <input v-model="form.company_email" type="email" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_email" class="text-red-500 text-xs mt-1">{{ form.errors.company_email }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Phone number</label>
            <input v-model="form.company_phone" type="text" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_phone" class="text-red-500 text-xs mt-1">{{ form.errors.company_phone }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Country</label>
            <input v-model="form.company_country" type="text" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_country" class="text-red-500 text-xs mt-1">{{ form.errors.company_country }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">City</label>
            <input v-model="form.company_city" type="text" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_city" class="text-red-500 text-xs mt-1">{{ form.errors.company_city }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Street</label>
            <input v-model="form.company_street" type="text" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_street" class="text-red-500 text-xs mt-1">{{ form.errors.company_street }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Postal code</label>
            <input v-model="form.company_postal" type="text" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.company_postal" class="text-red-500 text-xs mt-1">{{ form.errors.company_postal }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Logo</label>

            <div v-if="settings.company_logo" class="flex items-center gap-3 mb-2">
                <img :src="`/storage/${settings.company_logo}`" alt="Company Logo" class="h-12 rounded border p-1" />
                <button
                    type="button"
                    @click="removeLogo('company_logo')"
                    class="text-red-600 hover:text-red-800 text-xs font-medium underline"
                >
                    Delete
                </button>
            </div>

            <input
                ref="fileInput"
                type="file"
                accept="image/*"
                @change="onFileChange($event, 'company_logo')"
                class="text-sm"
            />
            <p v-if="form.errors.company_logo" class="text-red-500 text-xs mt-1">{{ form.errors.company_logo }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Banner</label>

            <div v-if="settings.company_banner" class="flex items-center gap-3 mb-2">
                <img :src="`/storage/${settings.company_banner}`" alt="Company banner" class="h-12 rounded border p-1" />
                <button
                    type="button"
                    @click="removeLogo('company_banner')"
                    class="text-red-600 hover:text-red-800 text-xs font-medium underline"
                >
                    Delete
                </button>
            </div>

            <input
                ref="fileInput"
                type="file"
                accept="image/*"
                @change="onFileChange($event, 'company_banner')"
                class="text-sm"
            />
            <p v-if="form.errors.company_banner" class="text-red-500 text-xs mt-1">{{ form.errors.company_banner }}</p>
        </div>

        <div class="pt-4 border-t flex items-center justify-end gap-2">
            <span v-if="form.recentlySuccessful" class="text-green-600 text-sm font-medium">Saved</span>
            <Link :href="update()" class="px-4 py-2 text-sm font-medium rounded"> Cancel </Link>
            <button
                type="submit"
                :disabled="form.processing"
                class="px-4 py-2 text-sm font-medium rounded disabled:opacity-50 cursor-pointer hover:bg-gray-600 bg-black text-white"
            >
                {{ form.processing ? "Saving..." : "Save" }}
            </button>
        </div>
    </form>
</template>
