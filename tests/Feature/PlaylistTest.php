<?php

use App\Models\Track;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('users can create, edit, and delete their playlists by slug', function () {
    $user = User::factory()->create();
    $track = Track::factory()->create(['display' => true]);

    $this->actingAs($user)
        ->post(route('playlists.store'), [
            'title' => 'Road Trip',
            'tracks' => [$track->id],
        ])
        ->assertRedirect(route('playlists.index'));

    $playlist = $user->playlists()->firstOrFail();

    expect($playlist->title)->toBe('Road Trip')
        ->and($playlist->slug)->toContain('road-trip')
        ->and($playlist->tracks()->first()->pivot->play_count)->toBe(0);

    $this->actingAs($user)
        ->get(route('playlists.edit', $playlist))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Playlists/Edit')
            ->where('playlist.title', 'Road Trip')
            ->where('playlist.tracks.0.id', $track->id));

    $playlist->tracks()->updateExistingPivot($track->id, ['play_count' => 7]);

    $this->actingAs($user)
        ->put(route('playlists.update', $playlist), [
            'title' => 'Commute',
            'tracks' => [$track->id],
        ])
        ->assertRedirect(route('playlists.index'));

    $playlist->refresh();
    expect($playlist->title)->toBe('Commute')
        ->and($playlist->tracks()->count())->toBe(1)
        ->and($playlist->tracks()->first()->pivot->play_count)->toBe(7);

    $this->actingAs($user)
        ->put(route('playlists.update', $playlist), [
            'title' => 'Commute',
            'tracks' => [],
        ])
        ->assertRedirect(route('playlists.index'));

    expect($playlist->fresh()->tracks()->count())->toBe(0);

    $this->actingAs($user)
        ->delete(route('playlists.destroy', $playlist))
        ->assertRedirect(route('playlists.index'));

    expect($user->playlists()->count())->toBe(0);
});

test('users cannot read or modify another users playlist', function () {
    $owner = User::factory()->create();
    $anotherUser = User::factory()->create();
    $playlist = $owner->playlists()->create([
        'name' => 'Private',
        'title' => 'Private',
        'slug' => 'private-playlist',
    ]);

    $this->actingAs($anotherUser)
        ->get(route('playlists.edit', $playlist))
        ->assertNotFound();

    $this->actingAs($anotherUser)
        ->put(route('playlists.update', $playlist), ['title' => 'Stolen'])
        ->assertNotFound();

    $this->actingAs($anotherUser)
        ->delete(route('playlists.destroy', $playlist))
        ->assertNotFound();

    expect($playlist->fresh()->title)->toBe('Private');
});

test('users cannot add unpublished tracks to playlists', function () {
    $user = User::factory()->create();
    $hiddenTrack = Track::factory()->create(['display' => false]);

    $this->actingAs($user)
        ->post(route('playlists.store'), [
            'title' => 'Hidden music',
            'tracks' => [$hiddenTrack->id],
        ])
        ->assertSessionHasErrors('tracks.0');

    expect($user->playlists()->count())->toBe(0);
});

test('editing a playlist retains its already selected unpublished tracks', function () {
    $user = User::factory()->create();
    $hiddenTrack = Track::factory()->create(['display' => false]);
    $playlist = $user->playlists()->create([
        'name' => 'Archive',
        'title' => 'Archive',
        'slug' => 'archive',
    ]);
    $playlist->tracks()->attach($hiddenTrack);

    $this->actingAs($user)
        ->get(route('playlists.edit', $playlist))
        ->assertInertia(fn (Assert $page) => $page
            ->where('tracks.0.id', $hiddenTrack->id));

    $this->actingAs($user)
        ->put(route('playlists.update', $playlist), [
            'title' => 'Archive',
            'tracks' => [$hiddenTrack->id],
        ])
        ->assertRedirect(route('playlists.index'));

    expect($playlist->tracks()->count())->toBe(1);
});
