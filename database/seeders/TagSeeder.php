<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'Python', 'slug' => 'python'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'Machine Learning', 'slug' => 'machine-learning'],
            ['name' => 'Deep Learning', 'slug' => 'deep-learning'],
            ['name' => 'NLP', 'slug' => 'nlp'],
            ['name' => 'Computer Vision', 'slug' => 'computer-vision'],
            ['name' => 'Blockchain', 'slug' => 'blockchain'],
            ['name' => 'IoT', 'slug' => 'iot'],
            ['name' => 'Cloud Computing', 'slug' => 'cloud-computing'],
            ['name' => 'DevOps', 'slug' => 'devops'],
            ['name' => 'Mobile Development', 'slug' => 'mobile-development'],
            ['name' => 'Web Development', 'slug' => 'web-development'],
            ['name' => 'API', 'slug' => 'api'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
