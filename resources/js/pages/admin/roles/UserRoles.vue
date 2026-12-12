<script setup>
import { index } from "@/routes/admin/users";
import { useForm, Link } from "@inertiajs/vue3";

const props = defineProps({
    user: Object,
    availableRoles: Array,
});

const form = useForm({
    roles: [...(props.user.roles || [])],
});

const submit = () => {
    form.put(`/admin/users/${props.user.id}/roles`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="p-4">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-xl font-bold">Edit Roles</h1>
                <p class="text-sm text-gray-500">
                    {{ user.name }} ({{ user.email }})
                </p>
            </div>
            <Link
                :href="index()"
                class="bg-black text-white px-4 py-2 rounded hover:bg-gray-600 text-sm font-medium text-center"
            >
                ← Back
            </Link>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div class="border rounded p-4 space-y-2">
                <label
                    v-for="role in availableRoles"
                    :key="role"
                    class="flex items-center gap-2 cursor-pointer"
                >
                    <input type="checkbox" :value="role" v-model="form.roles" />
                    <span>{{ role }}</span>
                </label>
            </div>

            <div v-if="form.errors.roles" class="text-red-600 text-sm">
                {{ form.errors.roles }}
            </div>

            <div class="pt-4 border-t flex items-center justify-end gap-2">
                <span
                    v-if="form.recentlySuccessful"
                    class="text-green-600 text-sm"
                >
                    Roles updated.
                </span>
                <Link
                    :href="index()"
                    class="px-4 py-2 text-sm font-medium rounded"
                >
                    Cancel
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-4 py-2 text-sm font-medium rounded disabled:opacity-50 cursor-pointer hover:bg-gray-600 bg-black text-white"
                >
                    {{ form.processing ? "Saving..." : "Save" }}
                </button>
            </div>
        </form>
    </div>
</template>
