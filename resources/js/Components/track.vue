<template>
    <article class="flex items-center gap-4">
        <img
            :src="track.imageUrl || '/images/track-placeholder.svg'"
            :alt="track.imageUrl ? `${track.title} cover` : ''"
            class="h-14 w-14 rounded object-cover"
        >
        <div class="min-w-0 flex-1">
            <strong class="block truncate">{{ track.title }}</strong>
            <span class="text-sm text-gray-600">{{ track.artist }}</span>
        </div>
        <button
            v-if="track.musicUrl"
            type="button"
            class="rounded bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
            :aria-label="`${isPlaying ? 'Pause' : 'Play'} ${track.title}`"
            :aria-pressed="isPlaying"
            @click="$emit('play', track)"
        >
            {{ isPlaying ? 'Pause' : 'Play' }}
        </button>
    </article>
</template>

<script>
export default {
    props: {
        track: {
            type: Object,
            required: true,
        },
        isPlaying: {
            type: Boolean,
            default: false,
        },
    },
    emits: ['play'],
};
</script>