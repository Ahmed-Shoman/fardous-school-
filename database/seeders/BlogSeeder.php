<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'title' => 'أهمية التعليم في القرن الواحد والعشرين',
                'description' => 'مقال عن دور التعليم في تطوير مهارات الطلاب لمواكبة العصر الحديث.',
                'thumbnail' => 'thumbnails/education.jpg',
                'images' => ['images/education1.jpg', 'images/education2.jpg'],
                'status' => 'published',
                'is_active' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'أفضل طرق التعلم الذاتي',
                'description' => 'مقال يوضح كيفية تطوير نفسك من خلال التعلم الذاتي والموارد المتاحة.',
                'thumbnail' => 'thumbnails/self_learning.jpg',
                'images' => ['images/self1.jpg', 'images/self2.jpg'],
                'status' => 'draft',
                'is_active' => false,
                'published_at' => now(),
            ],
            [
                'title' => 'التكنولوجيا والتعليم',
                'description' => 'كيف أثرت التكنولوجيا على طرق التدريس والتعلم في المدارس.',
                'thumbnail' => 'thumbnails/tech_education.jpg',
                'images' => ['images/tech1.jpg', 'images/tech2.jpg'],
                'status' => 'published',
                'is_active' => true,
                'published_at' => now(),
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::create([
                'title' => $blog['title'],
                'description' => $blog['description'],
                'slug' => Str::slug($blog['title']),
                'thumbnail' => $blog['thumbnail'],
                'images' => $blog['images'],
                'status' => $blog['status'],
                'is_active' => $blog['is_active'],
                'published_at' => $blog['published_at'],
            ]);
        }
    }
}
