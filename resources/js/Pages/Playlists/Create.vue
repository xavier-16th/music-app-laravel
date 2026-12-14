<script setup>
import MusicLayout from '@/Layouts/MusicLayout.vue';
import PlaylistForm from '@/Components/PlaylistForm.vue';

defineProps({
    tracks: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <MusicLayout>
        <template #title>Créer une playlist</template>
        <template #content>
            <PlaylistForm :tracks="tracks" />
        </template>
    </MusicLayout>
</template>
