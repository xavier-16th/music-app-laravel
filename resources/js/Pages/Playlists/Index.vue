<script setup>
import { Link, router } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';

defineProps({
    playlists: {
        type: Array,
        required: true,
    },
});

function deletePlaylist(playlist) {
    if (!window.confirm(`Supprimer « ${playlist.title} » ?`)) {
        return;
    }

    router.delete(route('playlists.destroy', playlist.slug));
}
</script>

<template>
    <MusicLayout>
        <template #title>Mes playlists</template>

        <template #action>
            <Link
                :href="route('playlists.create')"
                class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700"
            >
                Créer une playlist
            </Link>
        </template>

        <template #content>
            <p v-if="playlists.length === 0" class="text-gray-600">Vous n’avez pas encore de playlist.</p>
            <ul v-else class="divide-y divide-gray-200 rounded-md border border-gray-200 bg-white">
                <li
                    v-for="playlist in playlists"
                    :key="playlist.slug"
                    class="flex flex-wrap items-center justify-between gap-4 p-4"
                >
                    <div>
                        <h3 class="font-medium text-gray-900">{{ playlist.title }}</h3>
                        <p class="text-sm text-gray-600">{{ playlist.tracks_count }} musique(s)</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <Link
                            :href="route('playlists.edit', playlist.slug)"
                            class="text-sm font-medium text-indigo-700 underline"
                        >Modifier</Link>
                        <button
                            type="button"
                            class="text-sm font-medium text-red-600 underline"
                            @click="deletePlaylist(playlist)"
                        >Supprimer</button>
                    </div>
                </li>
            </ul>
        </template>
    </MusicLayout>
</template>
