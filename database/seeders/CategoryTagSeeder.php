<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Tag;

class CategoryTagSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'color' => '#3b82f6', 'description' => 'Seputar dunia teknologi dan IT'],
            ['name' => 'Web Development', 'color' => '#6366f1', 'description' => 'Tutorial frontend dan backend modern'],
            ['name' => 'Laravel Tips', 'color' => '#ef4444', 'description' => 'Tips & trik pemrograman Laravel'],
            ['name' => 'Design & UI', 'color' => '#ec4899', 'description' => 'UI/UX dan desain web'],
            ['name' => 'Productivity', 'color' => '#10b981', 'description' => 'Tips produktivitas dan alur kerja'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }

        $tags = ['Laravel', 'Livewire', 'TailwindCSS', 'PHP', 'JavaScript', 'Database', 'Tips'];

        foreach ($tags as $tagName) {
            Tag::firstOrCreate(['name' => $tagName]);
        }
    }
}
