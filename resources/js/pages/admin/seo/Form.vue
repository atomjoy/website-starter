<script setup lang="ts">
import { store, update, index } from '@/actions/App/Http/Controllers/Admin/SeoController';
import { breadcrumbs, schema } from '@/lib/schema';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    seo?: Record<string, any> | null;
}>();

const isEdit = Boolean(props.seo?.id);

const form = useForm({
    url: props.seo?.url ?? '/',
    title: props.seo?.title ?? '',
    description: props.seo?.description ?? '',
    keywords: props.seo?.keywords ?? '',
    robots: props.seo?.robots ?? 'index, follow',
    canonical: props.seo?.canonical ?? '',
    og_title: props.seo?.og_title ?? '',
    og_description: props.seo?.og_description ?? '',
    og_image: props.seo?.og_image ?? '',
    schema: props.seo?.schema ? JSON.stringify(props.seo.schema, null, 2) : '',
    breadcrumbs: props.seo?.breadcrumbs ? JSON.stringify(props.seo.breadcrumbs, null, 2) : '',    
});

const submit = (): void => {
    const action = isEdit ? update.put(props.seo!.id) : store.post();
    form.submit(action);
};
</script>

<template>
    <div class="p-4">
        <div class="flex flex-row items-center justify-between gap-4 mb-6">
            <h1 class="text-xl font-bold">{{ isEdit ? `Edit SEO: ${seo?.url}` : 'New SEO for url' }}</h1>

            <Link
                :href="index.url()"
                class="bg-black text-white px-4 py-2 rounded hover:bg-gray-600 text-sm font-medium text-center"
            >
                ← Back
            </Link>
        </div>

        <div class="rounded-xl border p-6">
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Card 1: URL & Basic Meta -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold border-b pb-2">Basic Information</h2>

                    <div>
                        <label class="block text-sm font-medium mb-1">URL Path *</label>
                        <input v-model="form.url" type="text" placeholder="/about-us" class="w-full border rounded px-3 py-2 text-sm" />
                        <p v-if="form.errors.url" class="text-red-500 text-xs mt-1">{{ form.errors.url }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <label class="font-medium">Meta Title</label>
                                <span class="text-gray-400 text-xs">{{ form.title.length }} / 70</span>
                            </div>
                            <input v-model="form.title" type="text" maxlength="70" class="w-full border rounded px-3 py-2" />
                            <p v-if="form.errors.title" class="text-red-500 text-xs mt-1">{{ form.errors.title }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Robots</label>
                            <select v-model="form.robots" class="w-full border rounded px-3 py-2">
                                <option value="index, follow">index, follow</option>
                                <option value="noindex, follow">noindex, follow</option>
                                <option value="noindex, nofollow">noindex, nofollow</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <label class="font-medium">Meta Description</label>
                            <span class="text-gray-400 text-xs">{{ form.description.length }} / 160</span>
                        </div>
                        <textarea v-model="form.description" rows="2" maxlength="160" class="w-full border rounded px-3 py-2" />
                        <p v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Keywords</label>
                            <input v-model="form.keywords" type="text" class="w-full border rounded px-3 py-2" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Canonical URL (optional)</label>
                            <input v-model="form.canonical" type="url" placeholder="https://..." class="w-full border rounded px-3 py-2" />
                        </div>
                    </div>
                </div>

                <!-- Card 2: Open Graph (Social Media) -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold border-b pb-2">Open Graph (Social Media)</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">OG Title</label>
                            <input v-model="form.og_title" type="text" class="w-full border rounded px-3 py-2" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">OG Image (URL)</label>
                            <input v-model="form.og_image" type="text" class="w-full border rounded px-3 py-2" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">OG Description</label>
                        <textarea v-model="form.og_description" rows="2" class="w-full border rounded px-3 py-2" />
                    </div>
                </div>

                <!-- Card 3: Structured Data JSON -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold border-b pb-2">Advanced (JSON)</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Schema.org (JSON-LD) <span class="text-accent float-right hover:text-custom" @click="form.schema = schema">+ Add</span> </label>
                            <textarea v-model="form.schema" rows="8" placeholder='{"@context": "https://schema.org", "@type": "WebPage"}' class="w-full border rounded px-3 py-2 font-mono text-sm" />
                            <p v-if="form.errors.schema" class="text-red-500 text-xs mt-1">{{ form.errors.schema }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Breadcrumbs (JSON) <span class="text-accent float-right hover:text-custom" @click="form.breadcrumbs = breadcrumbs">+ Add</span> </label>
                            <textarea v-model="form.breadcrumbs" rows="8" placeholder='{"@context": "https://schema.org", "@type": "WebPage"}' class="w-full border rounded px-3 py-2 font-mono text-sm" />
                            <p v-if="form.errors.breadcrumbs" class="text-red-500 text-xs mt-1">{{ form.errors.breadcrumbs }}</p>
                        </div>                    
                    </div>
                </div>

                <div class="pt-4 border-t flex items-center justify-end gap-2">
                    <Link :href="index()" class="px-4 py-2 text-sm font-medium rounded"> Cancel </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 text-sm font-medium rounded disabled:opacity-50 cursor-pointer hover:bg-gray-600 bg-black text-white"
                    >
                        <!-- {{ form.processing ? "Creating..." : "Create" }} -->
                        {{ isEdit ? 'Save' : 'Create' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
