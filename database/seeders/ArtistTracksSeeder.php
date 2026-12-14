<?php

namespace Database\Seeders;

use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ArtistTracksSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = [
            [
                'uuid' => '5286270d-5d10-4db4-bf6c-8eecb14528c1',
                'title' => "God's Plan",
                'artist' => 'Drake',
                'image' => 'drake.jpg',
            ],
            [
                'uuid' => '142318ae-7f97-4def-97ec-ac503c0fe802',
                'title' => 'Shutdown',
                'artist' => 'Skepta',
                'image' => 'skepta.png',
            ],
            [
                'uuid' => 'e4c2580d-e075-4860-b97b-2abec169408e',
                'title' => 'Heartbreak Anniversary',
                'artist' => 'Giveon',
                'image' => 'giveon.jpg',
            ],
        ];

        foreach ($tracks as $track) {
            $imagePath = 'tracks/images/artists/'.$track['image'];

            if (! Storage::disk('public')->exists($imagePath)) {
                $image = File::get(public_path('images/artists/'.$track['image']));

                if (! Storage::disk('public')->put($imagePath, $image)) {
                    throw new RuntimeException("Unable to store artist image: {$imagePath}");
                }
            }

            Track::query()->firstOrCreate(
                ['uuid' => $track['uuid']],
                [
                    'title' => $track['title'],
                    'artist' => $track['artist'],
                    'music' => 'tracks/musics/unavailable-'.$track['uuid'].'.mp3',
                    'image' => $imagePath,
                    'display' => true,
                ],
            );
        }
    }
}
