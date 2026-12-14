<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $playlists = $request->user()
            ->playlists()
            ->with('tracks:id,uuid,title,artist,music,image')
            ->get(['id', 'name', 'title', 'slug']);

        return response()->json([
            'data' => $playlists,
        ]);
    }
}
