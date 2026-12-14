<script setup>
import MusicLayout from '@/Layouts/MusicLayout.vue';
import TrackForm from '@/Components/TrackForm.vue';
</script>

<template>
    <MusicLayout>
        <template #title>Ajouter une musique</template>
        <template #content>
            <TrackForm />
        </template>
    </MusicLayout>
</template>
