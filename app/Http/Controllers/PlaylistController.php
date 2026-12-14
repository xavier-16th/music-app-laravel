<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PlaylistController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Playlists/Index', [
            'playlists' => $request->user()->playlists()
                ->withCount('tracks')
                ->orderBy('title')
                ->get(['id', 'name', 'title', 'slug']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Playlists/Create', [
            'tracks' => $this->availableTracks(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePlaylist($request);

        DB::transaction(function () use ($request, $validated): void {
            $title = $validated['title'];
            $playlist = $request->user()->playlists()->create([
                'name' => $title,
                'title' => $title,
                'slug' => $this->makeSlug($title),
            ]);

            $playlist->tracks()->sync($validated['tracks'] ?? []);
        });

        return redirect()->route('playlists.index');
    }

    public function edit(Request $request, Playlist $playlist): Response
    {
        $playlist = $request->user()->playlists()
            ->with('tracks:id,title,artist')
            ->whereKey($playlist->id)
            ->firstOrFail();

        return Inertia::render('Playlists/Edit', [
            'playlist' => $playlist,
            'tracks' => $this->availableTracks($playlist),
        ]);
    }

    public function update(Request $request, Playlist $playlist): RedirectResponse
    {
        $playlist = $request->user()->playlists()->whereKey($playlist->id)->firstOrFail();
        $validated = $this->validatePlaylist($request, $playlist);

        DB::transaction(function () use ($playlist, $validated): void {
            $title = $validated['title'];
            $playlist->update([
                'name' => $title,
                'title' => $title,
                'slug' => $title === $playlist->title ? $playlist->slug : $this->makeSlug($title),
            ]);
            $playlist->tracks()->sync($validated['tracks'] ?? []);
        });

        return redirect()->route('playlists.index');
    }

    public function destroy(Request $request, Playlist $playlist): RedirectResponse
    {
        $request->user()->playlists()->whereKey($playlist->id)->firstOrFail()->delete();

        return redirect()->route('playlists.index');
    }

    private function validatePlaylist(Request $request, ?Playlist $playlist = null): array
    {
        $trackExists = Rule::exists('tracks', 'id')->where(function ($query) use ($playlist): void {
            $query->where('display', true);

            if ($playlist) {
                $query->orWhereIn('id', $playlist->tracks()->select('tracks.id'));
            }
        });

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tracks' => ['sometimes', 'array'],
            'tracks.*' => ['integer', 'distinct', $trackExists],
        ]);
    }

    private function availableTracks(?Playlist $playlist = null): array
    {
        $query = Track::query()->where('display', true);

        if ($playlist) {
            $query->orWhereHas('playlists', fn ($query) => $query->whereKey($playlist->id));
        }

        return $query
            ->orderBy('title')
            ->get(['id', 'title', 'artist'])
            ->all();
    }

    private function makeSlug(string $title): string
    {
        return Str::slug($title, '-').'-'.Str::lower(Str::random(8));
    }
}
