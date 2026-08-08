<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin NiuVerse',
            'username' => 'admin',
            'email' => 'admin@niuverse.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        collect(['Fantasía', 'Retrato', 'Paisaje', 'Cómic', 'Abstracto'])
            ->each(fn ($name) => Category::create(['name' => $name, 'slug' => Str::slug($name)]));

        collect(['digital', 'tradicional', 'lineart', 'color', 'sketch'])
            ->each(fn ($name) => Tag::create(['name' => $name, 'slug' => Str::slug($name)]));
    }
}