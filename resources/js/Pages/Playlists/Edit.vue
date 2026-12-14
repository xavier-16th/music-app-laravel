<script setup>
import MusicLayout from '@/Layouts/MusicLayout.vue';
import PlaylistForm from '@/Components/PlaylistForm.vue';

defineProps({
    playlist: {
        type: Object,
        required: true,
    },
    tracks: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <MusicLayout>
        <template #title>Modifier {{ playlist.title }}</template>
        <template #content>
            <PlaylistForm :playlist="playlist" :tracks="tracks" />
        </template>
    </MusicLayout>
</template>
