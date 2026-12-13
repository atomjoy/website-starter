<script setup lang="ts">
import MobileCardList from "@/components/admin/MobileCardList.vue";
import Pagination from "@/components/utils/pagination/Pagination.vue";
import PerPage from "@/components/filters/PerPageSelect.vue";
import Button from "@/components/ui/button/Button.vue";
import { AuthUser } from "@/composables/admin/useAuth";
import { Link, router } from "@inertiajs/vue3";
import { ref, watch } from "vue";
import { Download, Filter } from "@lucide/vue";
import type { PaginatedData } from "@/types/admin/cardList";
import { itemColumns, itemActions } from "@/columns/admin/seoColumns";
import {
    index,
    create,
    destroy,
    edit,
} from "@/actions/App/Http/Controllers/Admin/SeoController";

const props = defineProps<{
    payload: PaginatedData<AuthUser>;
    filters: {
        search?: string;
        per_page?: number;
    };
}>();

const isopen = ref(false);
const search = ref(props.filters.search ?? "");
let searchTimeout: ReturnType<typeof setTimeout>;

const clearSearch = () => {
    search.value = "";
};

const toggle = () => {
    isopen.value = !isopen.value;
};

watch(search, (value) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.visit(index.get({ query: { search: value || undefined } }), {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    }, 300);
});
</script>

<template>
    <div class="p-4">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-xl font-bold">SEO</h1>
                <p class="text-sm text-gray-500">Website seo management.</p>
            </div>
            <Link
                :href="create()"
                class="bg-black text-white px-4 py-2 rounded hover:bg-gray-600 text-sm font-medium text-center"
            >
                + Create
            </Link>
        </div>

        <div class="data-wrapper border rounded-xl">
            <div class="flex justify-center gap-2 border-b">
                <div class="w-full p-4">
                    <div class="relative max-w-96">
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Search ..."
                            class="border rounded px-3 py-2 text-sm"
                        />
                        <button
                            v-if="search"
                            type="button"
                            @click="clearSearch"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 cursor-pointer"
                            title="Clear"
                        >
                            ✕
                        </button>
                    </div>
                </div>
                <div class="flex gap-2 p-4">
                    <!-- <Button variant="outline"><Download/> Export</Button> -->
                    <Button variant="outline" @click="toggle">
                        <Filter /> Filter
                    </Button>
                </div>
            </div>

            <div v-if="isopen" class="overflow-hidden border-b p-4">
                <PerPage :filters="filters" />
            </div>

            <div class="overflow-hidden border-b p-4">
                <MobileCardList
                    :items="payload"
                    :columns="itemColumns"
                    :actions="itemActions"
                    empty-text="No items found."
                />
            </div>

            <Pagination
                :links="payload?.meta?.links ?? []"
                :total="payload?.meta?.total ?? 0"
            />
        </div>
    </div>
</template>
