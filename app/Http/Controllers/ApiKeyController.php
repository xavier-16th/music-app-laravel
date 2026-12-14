<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $request->user()->apiKeys()
                ->latest()
                ->get(['id', 'uuid', 'name', 'last_used_at', 'created_at']),
            'createdKey' => session('createdKey'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $plainTextKey = Str::random(64);

        $request->user()->apiKeys()->create([
            'name' => $validated['name'],
            'key_hash' => hash('sha256', $plainTextKey),
        ]);

        return redirect()->route('api-keys.index')->with('createdKey', $plainTextKey);
    }

    public function update(Request $request, ApiKey $apiKey): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $ownedKey = $request->user()->apiKeys()->find($apiKey->id);

        if (! $ownedKey) {
            abort(404);
        }

        $ownedKey->update(['name' => $validated['name']]);

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        $ownedKey = $request->user()->apiKeys()->find($apiKey->id);

        if (! $ownedKey) {
            abort(404);
        }

        $ownedKey->delete();

        return redirect()->route('api-keys.index');
    }
}
