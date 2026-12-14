<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    apiKeys: {
        type: Array,
        required: true,
    },
    createdKey: {
        type: String,
        default: null,
    },
});

const createForm = useForm({ name: '' });
const renameForm = useForm({ name: '' });
const deleteForm = useForm({});
const editingKeyUuid = ref(null);
const showingCreatedKey = ref(Boolean(props.createdKey));

watch(() => props.createdKey, (createdKey) => {
    showingCreatedKey.value = Boolean(createdKey);
});

const createKey = () => {
    createForm.post(route('api-keys.store'), {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
};

const startRenaming = (apiKey) => {
    editingKeyUuid.value = apiKey.uuid;
    renameForm.name = apiKey.name;
    renameForm.clearErrors();
};

const renameKey = () => {
    renameForm.patch(route('api-keys.update', editingKeyUuid.value), {
        preserveScroll: true,
        onSuccess: () => {
            editingKeyUuid.value = null;
        },
    });
};

const deleteKey = (apiKey) => {
    deleteForm.delete(route('api-keys.destroy', apiKey.uuid), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout title="API Keys">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                API Keys
            </h2>
        </template>

        <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
            <section class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Create an API key</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Use this key in the <code>x-api-key</code> header to access your playlists.
                </p>

                <form class="mt-5 flex flex-wrap items-end gap-4" @submit.prevent="createKey">
                    <div class="min-w-64 flex-1">
                        <label for="api-key-name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input
                            id="api-key-name"
                            v-model="createForm.name"
                            type="text"
                            maxlength="255"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                        <p v-if="createForm.errors.name" class="mt-2 text-sm text-red-600">
                            {{ createForm.errors.name }}
                        </p>
                    </div>
                    <button
                        type="submit"
                        :disabled="createForm.processing"
                        class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 disabled:opacity-50"
                    >
                        Create key
                    </button>
                </form>

                <div
                    v-if="createdKey && showingCreatedKey"
                    class="mt-5 rounded-md border border-green-300 bg-green-50 p-4"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-medium text-green-900">Copy your new API key now</p>
                            <p class="mt-1 text-sm text-green-800">It will not be shown again.</p>
                            <code class="mt-3 block break-all rounded bg-white p-3 text-sm text-gray-900">{{ createdKey }}</code>
                        </div>
                        <button
                            type="button"
                            class="text-sm font-medium text-green-900 underline"
                            @click="showingCreatedKey = false"
                        >
                            Dismiss
                        </button>
                    </div>
                </div>
            </section>

            <section class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Your API keys</h3>
                <p v-if="apiKeys.length === 0" class="mt-4 text-sm text-gray-600">
                    You have not created any API keys yet.
                </p>

                <ul v-else class="mt-4 divide-y divide-gray-200">
                    <li v-for="apiKey in apiKeys" :key="apiKey.uuid" class="flex flex-wrap items-center justify-between gap-4 py-4">
                        <div v-if="editingKeyUuid !== apiKey.uuid">
                            <p class="font-medium text-gray-900">{{ apiKey.name }}</p>
                            <p class="mt-1 text-sm text-gray-500">
                                Created {{ new Date(apiKey.created_at).toLocaleDateString() }}
                                <span v-if="apiKey.last_used_at">
                                    · Last used {{ new Date(apiKey.last_used_at).toLocaleDateString() }}
                                </span>
                            </p>
                        </div>

                        <form v-else class="flex flex-1 flex-wrap items-center gap-3" @submit.prevent="renameKey">
                            <input
                                v-model="renameForm.name"
                                type="text"
                                maxlength="255"
                                required
                                :aria-label="`Rename ${apiKey.name}`"
                                class="min-w-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                            <p v-if="renameForm.errors.name" class="text-sm text-red-600">
                                {{ renameForm.errors.name }}
                            </p>
                            <button
                                type="submit"
                                :disabled="renameForm.processing"
                                class="text-sm font-medium text-indigo-700 underline disabled:opacity-50"
                            >
                                Save
                            </button>
                            <button
                                type="button"
                                class="text-sm text-gray-600 underline"
                                @click="editingKeyUuid = null"
                            >
                                Cancel
                            </button>
                        </form>

                        <div v-if="editingKeyUuid !== apiKey.uuid" class="flex items-center gap-4">
                            <button
                                type="button"
                                class="text-sm font-medium text-indigo-700 underline"
                                @click="startRenaming(apiKey)"
                            >
                                Rename
                            </button>
                            <button
                                type="button"
                                :disabled="deleteForm.processing"
                                class="text-sm font-medium text-red-600 underline disabled:opacity-50"
                                @click="deleteKey(apiKey)"
                            >
                                Delete
                            </button>
                        </div>
                    </li>
                </ul>
            </section>
        </div>
    </AppLayout>
</template>
