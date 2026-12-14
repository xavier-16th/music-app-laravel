<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    playlist: {
        type: Object,
        default: null,
    },
    tracks: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    title: props.playlist?.title ?? '',
    tracks: props.playlist?.tracks.map((track) => track.id) ?? [],
});

function submit() {
    if (props.playlist) {
        form.put(route('playlists.update', props.playlist.slug));
        return;
    }

    form.post(route('playlists.store'));
}
</script>

<template>
    <form class="max-w-2xl space-y-6 rounded-md bg-white p-6 shadow" @submit.prevent="submit">
        <div>
            <label for="playlist-title" class="block text-sm font-medium text-gray-700">Titre</label>
            <input
                id="playlist-title"
                v-model="form.title"
                type="text"
                maxlength="255"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
            <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
        </div>

        <fieldset>
            <legend class="text-sm font-medium text-gray-700">Musiques</legend>
            <p v-if="form.errors.tracks" class="mt-2 text-sm text-red-600">{{ form.errors.tracks }}</p>
            <p v-if="tracks.length === 0" class="mt-2 text-sm text-gray-600">
                Aucune musique publiée n’est disponible.
            </p>
            <div v-else class="mt-3 max-h-72 space-y-3 overflow-y-auto">
                <label
                    v-for="track in tracks"
                    :key="track.id"
                    class="flex items-center gap-3"
                >
                    <input
                        v-model="form.tracks"
                        type="checkbox"
                        :value="track.id"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    >
                    <span class="text-sm text-gray-800">{{ track.title }} — {{ track.artist }}</span>
                </label>
            </div>
        </fieldset>

        <p v-if="form.errors['tracks.0']" class="text-sm text-red-600">
            {{ form.errors['tracks.0'] }}
        </p>

        <div class="flex items-center gap-4">
            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 disabled:opacity-50"
            >
                {{ playlist ? 'Enregistrer' : 'Créer la playlist' }}
            </button>
            <Link :href="route('playlists.index')" class="text-sm text-gray-600 underline">Annuler</Link>
        </div>
    </form>
</template>
