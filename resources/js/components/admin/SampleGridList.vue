<script setup lang="ts">
import {
    create,
    destroy,
    edit,
    index,
} from "@/actions/App/Http/Controllers/Admin/SeoController";
import Pagination from "@/components/utils/pagination/Pagination.vue";
import Button from "@/components/ui/button/Button.vue";
import { Link, router } from "@inertiajs/vue3";
import { Download, Filter } from "@lucide/vue";
import { ref, watch } from "vue";

const props = defineProps<{
    payload: {
        data: Record<string, any>[];
        links: { url: string | null; label: string; active: boolean }[];
        total: number;
    };
    filters: {
        search?: string;
    };
}>();

const search = ref(props.filters.search ?? "");
let searchTimeout: ReturnType<typeof setTimeout>;

watch(search, (value) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.visit(index.get({ query: { search: value || undefined } }), {
            preserveState: true,
            replace: true,
        });
    }, 300);
});

const removeItem = (id: number, url: string): void => {
    if (!confirm(`Are you sure you want to delete SEO settings for "${url}"?`))
        return;

    router.visit(destroy.delete(id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="p-6 space-y-6">
        <div class="flex flex-row items-center justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold">SEO Management</h1>

            <Link
                :href="create.url()"
                class="bg-black text-white px-4 py-2 rounded hover:bg-gray-600 text-sm font-medium text-center"
            >
                + Create
            </Link>
        </div>

        <div class="data-wrapper border rounded-xl">
            <div class="flex justify-center gap-2 border-b">
                <div class="w-full p-4">
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Search (e.g. /about-us) or title..."
                        class="max-w-96 border rounded px-3 py-2 text-sm bg-white"
                    />
                </div>
                <div class="flex gap-2 p-4">
                    <Button variant="outline"><Filter /> Filter</Button>
                    <Button variant="outline"><Download /> Export</Button>
                </div>
            </div>

            <div class="overflow-hidden border-b">
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 -mb-px [&>div]:p-4 [&>div]:border-b md:[&>div]:border-r md:[&>div:nth-child(2n)]:border-r-0 lg:[&>div:nth-child(2n)]:border-r lg:[&>div:nth-child(3n)]:border-r-0"
                >
                    <div v-for="item in payload.data">{{ item }}</div>
                </div>
            </div>

            <Pagination :links="payload.links" :total="payload.total" />
        </div>
    </div>
</template>
