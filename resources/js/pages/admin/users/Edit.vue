<script setup lang="ts">
import { Link, useForm } from "@inertiajs/vue3";
import { index, update } from "@/routes/admin/users";
import { AuthUser } from "@/composables/admin/useAuth";

const props = defineProps<{
    user: AuthUser;
}>();

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: "",
    password_confirmation: "",
});

const submit = () => {
    // Zmien na route url z props.user.id
    form.put(update.url(props.user.id), {
        preserveScroll: true,
        onSuccess: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <div class="p-4">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-xl font-bold">Edit user</h1>
                <p class="text-sm text-gray-500">ID: #{{ user.id }} • Rola:                     
                     {{ user.roles?.join(', ') || 'unknown' }}
                </p>
            </div>
            <Link
                :href="index()"
                class="flex gap-2 items-center px-4 py-2 text-sm font-medium rounded hover:bg-gray-600 bg-black text-white"
            >
                ← Back
            </Link>
        </div>

        <!-- Karta formularza -->
        <form @submit.prevent="submit" class="border rounded-xl p-4 sm:p-6 space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium mb-1"> Name / Alias </label>
                <input id="name" v-model="form.name" type="text" required />
                <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">
                    {{ form.errors.name }}
                </p>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1"> Email address </label>
                <input id="email" v-model="form.email" type="email" required />
                <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">
                    {{ form.errors.email }}
                </p>
            </div>

            <div class="pt-3 border-t space-y-4">
                <p class="text-xs text-gray-500">
                    Leave the fields below blank if you do not wish to change the user's password.
                </p>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1"> Password </label>
                    <input id="password" v-model="form.password" type="password" autocomplete="new-password" />
                    <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">
                        {{ form.errors.password }}
                    </p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-1">
                        Repeat the new password
                    </label>
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                    />
                </div>
            </div>

            <!-- Przyciski akcji -->
            <div class="pt-4 border-t flex items-center justify-end gap-2">
                <Link :href="index()" class="px-4 py-2 text-sm font-medium rounded"> Cancel </Link>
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
