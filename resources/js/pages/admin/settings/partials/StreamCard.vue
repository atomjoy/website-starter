<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { update } from '@/actions/App/Http/Controllers/Admin/SettingController';
import { Link } from '@inertiajs/vue3';

const props = defineProps<{
    settings: Record<string, any>;
}>();

const form = useForm({
    stream_start_at: props.settings.stream_start_at ?? '',
    stream_url: props.settings.stream_url ?? '',
    stream_active: Boolean(Number(props.settings.stream_active ?? 0)),
});

const submit = (): void => {
    form.submit(update.post(), {
        preserveScroll: true,
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="p-6 rounded-lg space-y-4 border">
        <h2 class="text-lg font-semibold border-b pb-2">Stream Settings</h2>

        <div>
            <label class="block text-sm font-medium mb-1">Start Date & Time</label>
            <input v-model="form.stream_start_at" type="datetime-local" class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.stream_start_at" class="text-red-500 text-xs mt-1">{{ form.errors.stream_start_at }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Stream URL</label>
            <input v-model="form.stream_url" type="url" placeholder="https://..." class="w-full border rounded px-3 py-2" />
            <p v-if="form.errors.stream_url" class="text-red-500 text-xs mt-1">{{ form.errors.stream_url }}</p>
        </div>

        <div class="flex items-center gap-2 pt-1">
            <input id="stream_active" v-model="form.stream_active" type="checkbox" class="rounded" />
            <label for="stream_active" class="text-sm font-medium">Stream active on homepage</label>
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
