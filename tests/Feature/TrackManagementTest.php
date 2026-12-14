<?php

use App\Models\Track;
use App\Models\User;
use Database\Seeders\ArtistTracksSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('public track listing is alphabetized and hides unpublished tracks from non-admins', function () {
    Track::factory()->create(['title' => 'Zebra', 'display' => true]);
    Track::factory()->create(['title' => 'Hidden', 'display' => false]);
    Track::factory()->create(['title' => 'Apple', 'display' => true]);

    $this->get(route('tracks.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tracks/Index')
            ->where('tracks.0.title', 'Apple')
            ->where('tracks.1.title', 'Zebra')
            ->has('tracks', 2)
            ->where('isAdmin', false));
});

test('the home URL displays the public track listing', function () {
    Track::factory()->create(['title' => 'Home track', 'display' => true]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tracks/Index')
            ->where('tracks.0.title', 'Home track'));
});

test('only admins can manage tracks and uploads are stored on the public disk', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['is_admin' => true]);
    $listener = User::factory()->create();

    $this->actingAs($listener)
        ->post(route('tracks.store'), [])
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('tracks.store'), [
            'title' => 'New song',
            'artist' => 'New artist',
            'music' => UploadedFile::fake()->create('new-song.mp3', 100, 'audio/mpeg'),
            'image' => UploadedFile::fake()->image('cover.jpg'),
            'display' => true,
        ])
        ->assertRedirect(route('tracks.index'));

    $track = Track::query()->where('title', 'New song')->firstOrFail();
    Storage::disk('public')->assertExists($track->music);
    Storage::disk('public')->assertExists($track->image);

    $this->actingAs($admin)
        ->patch(route('tracks.update', $track), [
            'title' => 'Updated song',
            'artist' => 'Updated artist',
            'display' => false,
        ])
        ->assertRedirect(route('tracks.index'));

    expect($track->fresh()->title)->toBe('Updated song')
        ->and($track->fresh()->display)->toBeFalse();

    $this->actingAs($admin)
        ->delete(route('tracks.destroy', $track))
        ->assertRedirect(route('tracks.index'));

    expect(Track::query()->find($track->id))->toBeNull();
    Storage::disk('public')->assertMissing($track->music);
    Storage::disk('public')->assertMissing($track->image);
});

test('artist tracks are seeded with portraits and no playable audio without duplicating them', function () {
    Storage::fake('public');

    $this->seed(ArtistTracksSeeder::class);
    $this->seed(ArtistTracksSeeder::class);

    $tracks = Track::query()->whereIn('artist', ['Drake', 'Skepta', 'Giveon'])->get();

    expect($tracks)->toHaveCount(3);

    foreach ($tracks as $track) {
        Storage::disk('public')->assertExists($track->image);
        Storage::disk('public')->assertMissing($track->music);
    }

    $this->get(route('tracks.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('tracks.0.artist', 'Drake')
            ->where('tracks.0.musicUrl', null)
            ->where('tracks.0.imageUrl', Storage::disk('public')->url('tracks/images/artists/drake.jpg'))
            ->has('tracks', 3));
});
