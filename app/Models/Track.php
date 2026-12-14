<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Track extends Model
{
    use HasFactory;

    protected $casts = [
        'display' => 'boolean',
        'plays_count' => 'integer',
    ];

    protected $fillable = [
        'uuid',
        'title',
        'artist',
        'music',
        'image',
        'display',
        'plays_count',
    ];

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)
            ->withPivot('play_count')
            ->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
