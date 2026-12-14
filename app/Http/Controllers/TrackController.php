<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class TrackController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Track::query()->orderBy('title');

        if (! $request->user()?->is_admin) {
            $query->where('display', true);
        }

        $tracks = $query->get()->map(fn (Track $track): array => [
            ...$track->only(['uuid', 'title', 'artist', 'display', 'plays_count']),
            'musicUrl' => Storage::disk('public')->exists($track->music)
                ? Storage::disk('public')->url($track->music)
                : null,
            'imageUrl' => $track->image && Storage::disk('public')->exists($track->image)
                ? Storage::disk('public')->url($track->image)
                : null,
        ]);

        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Tracks/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'music' => ['required', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:51200'],
            'image' => ['nullable', 'image', 'max:5120'],
            'display' => ['required', 'boolean'],
        ]);

        $musicPath = $request->file('music')->store('tracks/music', 'public');

        if ($musicPath === false) {
            throw new RuntimeException('The music file could not be stored.');
        }

        $imagePath = $request->file('image')?->store('tracks/images', 'public');

        if ($request->hasFile('image') && $imagePath === false) {
            throw new RuntimeException('The image file could not be stored.');
        }

        Track::query()->create([
            'uuid' => (string) Str::uuid(),
            'title' => $validated['title'],
            'artist' => $validated['artist'],
            'music' => $musicPath,
            'image' => $imagePath,
            'display' => $validated['display'],
        ]);

        return redirect()->route('tracks.index');
    }

    public function edit(Track $track): Response
    {
        return Inertia::render('Tracks/Edit', [
            'track' => $track->only(['uuid', 'title', 'artist', 'music', 'image', 'display']),
        ]);
    }

    public function update(Request $request, Track $track): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'music' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:51200'],
            'image' => ['nullable', 'image', 'max:5120'],
            'display' => ['required', 'boolean'],
        ]);

        $oldMusicPath = $track->music;
        $oldImagePath = $track->image;
        $newMusicPath = $request->file('music')?->store('tracks/music', 'public');
        $newImagePath = $request->file('image')?->store('tracks/images', 'public');

        if ($request->hasFile('music') && $newMusicPath === false) {
            throw new RuntimeException('The music file could not be stored.');
        }

        if ($request->hasFile('image') && $newImagePath === false) {
            throw new RuntimeException('The image file could not be stored.');
        }

        $track->update([
            'title' => $validated['title'],
            'artist' => $validated['artist'],
            'music' => $newMusicPath ?: $track->music,
            'image' => $newImagePath ?: $track->image,
            'display' => $validated['display'],
        ]);

        if ($newMusicPath) {
            Storage::disk('public')->delete($oldMusicPath);
        }

        if ($newImagePath && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('tracks.index');
    }

    public function destroy(Track $track): RedirectResponse
    {
        $musicPath = $track->music;
        $imagePath = $track->image;
        $track->delete();

        Storage::disk('public')->delete(array_filter([$musicPath, $imagePath]));

        return redirect()->route('tracks.index');
    }
}
