<script setup lang="ts">
import { destroyImage, update } from '@/actions/App/Http/Controllers/Admin/SettingController';
import { router, useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

interface SeoSettings {
    meta_title?: string | null;
    meta_description?: string | null;
    meta_keywords?: string | null;
    og_image?: string | null;
    google_analytics_id?: string | null;
}

interface SeoForm {
    meta_title: string;
    meta_description: string;
    meta_keywords: string;
    og_image: File | null;
    google_analytics_id: string;
}

const props = defineProps<{
    settings: SeoSettings;
}>();

const ogFileInput = ref<HTMLInputElement | null>(null);

const form = useForm<SeoForm>({
    meta_title: props.settings.meta_title ?? '',
    meta_description: props.settings.meta_description ?? '',
    meta_keywords: props.settings.meta_keywords ?? '',
    og_image: null,
    google_analytics_id: props.settings.google_analytics_id ?? '',
});

const onFileChange = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    form.og_image = target.files?.[0] ?? null;
};

const submit = (): void => {
    form.submit(update.post(), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            form.og_image = null;
            if (ogFileInput.value) {
                ogFileInput.value.value = '';
            }
        },
    });
};

const removeOgImage = (): void => {
    if (!confirm('Are you sure you want to delete the OG image?')) return;

    router.visit(destroyImage.delete('og_image'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="p-6 rounded-lg space-y-4 border">
        <h2 class="text-lg font-semibold border-b pb-2">SEO & Analytics</h2>

        <div>
            <div class="flex justify-between text-sm mb-1">
                <label class="font-medium">Meta Title</label>
                <span class="text-gray-400 text-xs">{{ form.meta_title.length }} / 70</span>
            </div>
            <input v-model="form.meta_title" type="text" maxlength="70" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.meta_title" class="text-red-500 text-xs mt-1">{{ form.errors.meta_title }}</p>
        </div>

        <div>
            <div class="flex justify-between text-sm mb-1">
                <label class="font-medium">Meta Description</label>
                <span class="text-gray-400 text-xs">{{ form.meta_description.length }} / 160</span>
            </div>
            <textarea v-model="form.meta_description" rows="3" maxlength="160" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.meta_description" class="text-red-500 text-xs mt-1">{{ form.errors.meta_description }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Meta Keywords</label>
            <input v-model="form.meta_keywords" type="text" placeholder="cms, laravel, firma" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.meta_keywords" class="text-red-500 text-xs mt-1">{{ form.errors.meta_keywords }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Google Analytics ID (GA4)</label>
            <input v-model="form.google_analytics_id" type="text" placeholder="G-XXXXXXXXXX" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.google_analytics_id" class="text-red-500 text-xs mt-1">{{ form.errors.google_analytics_id }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Default Open Graph Image (1200x630)</label>

            <div v-if="settings.og_image" class="flex items-center gap-3 mb-2">
                <img :src="`/storage/${settings.og_image}`" alt="OG Image" class="h-14 rounded border p-1" />
                <button
                    type="button"
                    @click="removeOgImage"
                    class="text-red-600 hover:text-red-800 text-xs font-medium underline"
                >
                    Delete
                </button>
            </div>

            <input
                ref="ogFileInput"
                type="file"
                accept="image/*"
                @change="onFileChange"
                class="text-sm"
            />
            <p v-if="form.errors.og_image" class="text-red-500 text-xs mt-1">{{ form.errors.og_image }}</p>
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
