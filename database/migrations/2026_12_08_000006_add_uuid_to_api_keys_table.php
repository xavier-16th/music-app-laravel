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
        Schema::table('api_keys', function (Blueprint $table) {
            $table->string('uuid')->nullable();
        });

        DB::table('api_keys')->whereNull('uuid')->orderBy('id')->get(['id'])->each(function ($apiKey): void {
            DB::table('api_keys')
                ->where('id', $apiKey->id)
                ->update(['uuid' => (string) Str::uuid()]);
        });

        Schema::table('api_keys', function (Blueprint $table) {
            $table->unique('uuid');
        });
    }

    public function down(): void
    {
        Schema::table('api_keys', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropColumn('uuid');
        });
    }
};
