<?php

use App\Models\ApiKey;
use App\Models\Track;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('users can create api keys and see the secret only on creation', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('api-keys.store'), ['name' => 'My app'])
        ->assertRedirect(route('api-keys.index'));

    $apiKey = ApiKey::query()->where('user_id', $user->id)->firstOrFail();
    $plainTextKey = session('createdKey');

    expect($plainTextKey)->toBeString()
        ->and($apiKey->key_hash)->toBe(hash('sha256', $plainTextKey));

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Index')
            ->where('apiKeys.0.name', 'My app')
            ->where('createdKey', $plainTextKey));

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertInertia(fn (Assert $page) => $page->where('createdKey', null));
});

test('users can rename and delete only their own api keys', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $apiKey = $user->apiKeys()->create([
        'name' => 'Old name',
        'key_hash' => hash('sha256', 'secret'),
    ]);
    $otherApiKey = $otherUser->apiKeys()->create([
        'name' => 'Other key',
        'key_hash' => hash('sha256', 'other-secret'),
    ]);

    $this->actingAs($user)
        ->patch(route('api-keys.update', $apiKey), ['name' => 'New name'])
        ->assertRedirect(route('api-keys.index'));

    expect($apiKey->fresh()->name)->toBe('New name');

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $otherApiKey))
        ->assertNotFound();

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertRedirect(route('api-keys.index'));

    expect(ApiKey::query()->find($apiKey->id))->toBeNull()
        ->and(ApiKey::query()->find($otherApiKey->id))->not->toBeNull();
});

test('api keys authenticate playlist requests and return only the owners playlists with tracks', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $plainTextKey = 'music-api-key';
    $apiKey = $user->apiKeys()->create([
        'name' => 'Test key',
        'key_hash' => hash('sha256', $plainTextKey),
    ]);
    $playlist = $user->playlists()->create(['name' => 'Favorites']);
    $track = Track::query()->create([
        'uuid' => 'track-uuid',
        'title' => 'Song',
        'artist' => 'Artist',
        'music' => 'song.mp3',
    ]);
    $playlist->tracks()->attach($track);
    $otherUser->playlists()->create(['name' => 'Private playlist']);

    $this->getJson('/api/playlists')
        ->assertUnauthorized();

    $this->withHeader('x-api-key', 'invalid-key')
        ->getJson('/api/playlists')
        ->assertUnauthorized();

    $this->withHeader('x-api-key', $plainTextKey)
        ->getJson('/api/playlists')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Favorites')
        ->assertJsonPath('data.0.tracks.0.title', 'Song')
        ->assertJsonMissing(['name' => 'Private playlist']);

    expect($apiKey->fresh()->last_used_at)->not->toBeNull();
});
