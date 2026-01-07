<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Learn modern web development including HTML, CSS, JavaScript, and frameworks',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile Development',
                'slug' => 'mobile-development',
                'description' => 'Build mobile applications for iOS and Android',
                'is_active' => true,
            ],
            [
                'name' => 'Data Science',
                'slug' => 'data-science',
                'description' => 'Master data analysis, machine learning, and AI',
                'is_active' => true,
            ],
            [
                'name' => 'Programming Languages',
                'slug' => 'programming-languages',
                'description' => 'Learn popular programming languages from scratch',
                'is_active' => true,
            ],
            [
                'name' => 'Database Design',
                'slug' => 'database-design',
                'description' => 'Learn database design, SQL, and database management',
                'is_active' => true,
            ],
            [
                'name' => 'Cloud Computing',
                'slug' => 'cloud-computing',
                'description' => 'Master AWS, Azure, and Google Cloud Platform',
                'is_active' => true,
            ],
            [
                'name' => 'DevOps',
                'slug' => 'devops',
                'description' => 'Learn CI/CD, Docker, Kubernetes, and automation',
                'is_active' => true,
            ],
            [
                'name' => 'Cybersecurity',
                'slug' => 'cybersecurity',
                'description' => 'Protect systems and networks from cyber threats',
                'is_active' => true,
            ],
            [
                'name' => 'Game Development',
                'slug' => 'game-development',
                'description' => 'Create games using Unity, Unreal Engine, and more',
                'is_active' => true,
            ],
            [
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'description' => 'Design beautiful and user-friendly interfaces',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
