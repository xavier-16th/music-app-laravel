<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    track: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    title: props.track?.title ?? '',
    artist: props.track?.artist ?? '',
    music: null,
    image: null,
    display: props.track?.display ?? true,
});

function submit() {
    if (props.track) {
        form.transform((data) => ({ ...data, _method: 'put' }))
            .post(route('tracks.update', props.track.uuid), {
                forceFormData: true,
            });
        return;
    }

    form.post(route('tracks.store'), {
        forceFormData: true,
    });
}
</script>

<template>
    <form class="max-w-2xl space-y-6 rounded-md bg-white p-6 shadow" @submit.prevent="submit">
        <div>
            <label for="track-title" class="block text-sm font-medium text-gray-700">Titre</label>
            <input
                id="track-title"
                v-model="form.title"
                type="text"
                maxlength="255"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
            <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
        </div>

        <div>
            <label for="track-artist" class="block text-sm font-medium text-gray-700">Artiste</label>
            <input
                id="track-artist"
                v-model="form.artist"
                type="text"
                maxlength="255"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
            <p v-if="form.errors.artist" class="mt-2 text-sm text-red-600">{{ form.errors.artist }}</p>
        </div>

        <div>
            <label for="track-music" class="block text-sm font-medium text-gray-700">
                Fichier audio {{ track ? '(facultatif)' : '' }}
            </label>
            <input
                id="track-music"
                type="file"
                accept="audio/*,.mp3,.wav,.ogg,.m4a,.aac"
                :required="!track"
                class="mt-1 block w-full text-sm text-gray-700"
                @change="form.music = $event.target.files[0] ?? null"
            >
            <p v-if="track" class="mt-1 text-sm text-gray-500">Fichier actuel : {{ track.music }}</p>
            <p v-if="form.errors.music" class="mt-2 text-sm text-red-600">{{ form.errors.music }}</p>
        </div>

        <div>
            <label for="track-image" class="block text-sm font-medium text-gray-700">
                Image de couverture (facultative)
            </label>
            <input
                id="track-image"
                type="file"
                accept="image/*"
                class="mt-1 block w-full text-sm text-gray-700"
                @change="form.image = $event.target.files[0] ?? null"
            >
            <p v-if="form.errors.image" class="mt-2 text-sm text-red-600">{{ form.errors.image }}</p>
        </div>

        <label class="flex items-center gap-3">
            <input
                v-model="form.display"
                type="checkbox"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            >
            <span class="text-sm text-gray-700">Afficher cette musique publiquement</span>
        </label>
        <p v-if="form.errors.display" class="text-sm text-red-600">{{ form.errors.display }}</p>

        <div class="flex items-center gap-4">
            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 disabled:opacity-50"
            >
                {{ track ? 'Enregistrer' : 'Créer la musique' }}
            </button>
            <Link :href="route('tracks.index')" class="text-sm text-gray-600 underline">Annuler</Link>
        </div>
    </form>
</template>
