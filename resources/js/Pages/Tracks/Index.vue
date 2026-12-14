<template>
    <MusicLayout>
        <template #title>Mes musiques</template>

        <template #action>
            <Link
                v-if="isAdmin"
                :href="route('tracks.create')"
                class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700"
            >
                Ajouter une musique
            </Link>
        </template>

        <template #content>
            <div class="mb-6">
                <label for="track-search" class="mb-1 block text-sm font-medium text-gray-700">
                    Rechercher par titre ou artiste
                </label>
                <input
                    id="track-search"
                    v-model="search"
                    type="search"
                    class="w-full max-w-xl rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Rechercher..."
                >
            </div>

            <p v-if="playError" role="alert" class="mb-4 text-sm text-red-600">
                {{ playError }}
            </p>
            <div v-show="playingTrack" class="mb-6 rounded-md bg-gray-100 p-4">
                <p v-if="playingTrack" class="mb-2 font-medium">
                    {{ playingTrack.title }} — {{ playingTrack.artist }}
                </p>
                <audio
                    ref="audioPlayer"
                    controls
                    class="w-full"
                    @play="isPlaying = true"
                    @pause="isPlaying = false"
                    @ended="isPlaying = false"
                    @error="playError = 'Impossible de lire ce fichier audio.'"
                >
                    Your browser does not support audio playback.
                </audio>
            </div>

            <p v-if="filteredTracks.length === 0" class="text-gray-600">
                Aucune musique trouvée.
            </p>
            <ul v-else class="divide-y divide-gray-200 rounded-md border border-gray-200 bg-white">
                <li
                    v-for="track in filteredTracks"
                    :key="track.uuid"
                    class="flex flex-wrap items-center justify-between gap-4 p-4"
                >
                    <Track
                        :track="track"
                        :is-playing="playingTrack?.uuid === track.uuid && isPlaying"
                        @play="playTrack"
                    />
                    <div v-if="isAdmin" class="flex items-center gap-3">
                        <Link
                            :href="route('tracks.edit', track.uuid)"
                            class="text-sm font-medium text-indigo-700 underline"
                        >Modifier</Link>
                        <button
                            type="button"
                            class="text-sm font-medium text-red-600 underline"
                            @click.stop="deleteTrack(track)"
                        >Supprimer</button>
                    </div>
                </li>
            </ul>
            <details class="mt-6 text-sm text-gray-600">
                <summary class="cursor-pointer">Crédits des photos d'artistes</summary>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    <li>
                        Drake : <a class="underline" href="https://commons.wikimedia.org/wiki/File:Drake_in_2011.jpg">thecomeupshow</a>,
                        <a class="underline" href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a> (image recadrée par Wikimedia).
                    </li>
                    <li>
                        Skepta : <a class="underline" href="https://commons.wikimedia.org/wiki/File:Skepta_photo.PNG">Jm131131</a>,
                        <a class="underline" href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a> (image originale).
                    </li>
                    <li>
                        Giveon : <a class="underline" href="https://commons.wikimedia.org/wiki/File:Giveon_in_2025.jpg">WBLS</a>,
                        <a class="underline" href="https://creativecommons.org/licenses/by/3.0/">CC BY 3.0</a> (image recadrée par Wikimedia).
                    </li>
                </ul>
            </details>
        </template>
    </MusicLayout>
</template>

<script setup>
import { computed, onUnmounted, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import Track from '@/Components/track.vue';

const props = defineProps({
    tracks: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const isAdmin = computed(() => page.props.isAdmin);
const search = ref('');
const audioPlayer = ref(null);
const playingTrack = ref(null);
const isPlaying = ref(false);
const playError = ref('');

const filteredTracks = computed(() => {
    const query = search.value.trim().toLocaleLowerCase();

    return props.tracks.filter((track) => (
        track.title.toLocaleLowerCase().includes(query)
        || track.artist.toLocaleLowerCase().includes(query)
    ));
});

async function playTrack(track) {
    if (!audioPlayer.value) {
        return;
    }

    if (playingTrack.value?.uuid === track.uuid && !audioPlayer.value.paused) {
        audioPlayer.value.pause();
        return;
    }

    playError.value = '';

    if (playingTrack.value?.uuid !== track.uuid) {
        playingTrack.value = track;
        audioPlayer.value.src = track.musicUrl;
        audioPlayer.value.load();
    }

    try {
        await audioPlayer.value.play();
    } catch {
        playError.value = 'Impossible de lire ce fichier audio.';
    }
}

function deleteTrack(track) {
    if (!window.confirm(`Supprimer « ${track.title} » ?`)) {
        return;
    }

    router.delete(route('tracks.destroy', track.uuid), {
        preserveScroll: true,
    });
}

onUnmounted(() => {
    audioPlayer.value?.pause();
});
</script>