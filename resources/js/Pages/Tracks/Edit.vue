<script setup>
import MusicLayout from '@/Layouts/MusicLayout.vue';
import TrackForm from '@/Components/TrackForm.vue';

defineProps({
    track: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <MusicLayout>
        <template #title>Modifier {{ track.title }}</template>
        <template #content>
            <TrackForm :track="track" />
        </template>
    </MusicLayout>
</template>
