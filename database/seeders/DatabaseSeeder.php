<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CreatorSeeder::class);

        $user = User::create(['name' => 'Demo User', 'email' => 'demo@example.com', 'password' => Hash::make('password')]);
        $anime = Media::create(['title' => 'One Piece', 'type' => 'anime', 'genre' => 'Adventure', 'episodes' => 1100]);
        $manga = Media::create(['title' => 'Naruto', 'type' => 'manga', 'genre' => 'Action', 'chapters' => 700]);
        $user->media()->attach($anime);
    }
}
