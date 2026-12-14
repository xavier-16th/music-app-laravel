<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('playlists', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('slug')->nullable();
        });

        DB::table('playlists')->orderBy('id')->get(['id', 'name'])->each(function ($playlist): void {
            $title = $playlist->name;

            DB::table('playlists')
                ->where('id', $playlist->id)
                ->update([
                    'title' => $title,
                    'slug' => Str::slug($title).'-'.$playlist->id,
                ]);
        });

        Schema::table('playlists', function (Blueprint $table) {
            $table->unique('slug');
        });

        Schema::table('playlist_track', function (Blueprint $table) {
            $table->unsignedInteger('play_count')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('playlist_track', function (Blueprint $table) {
            $table->dropColumn('play_count');
        });

        Schema::table('playlists', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['title', 'slug']);
        });
    }
};
