<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = Section::with('course')->get();

        foreach ($sections as $section) {
            $lessons = [];

            // Create lessons based on section title
            switch (true) {
                case str_contains(strtolower($section->title), 'introduction'):
                    $lessons = [
                        [
                            'title' => 'Welcome to the Course',
                            'content' => 'Introduction and welcome message.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=intro1',
                            'duration' => 5,
                            'order' => 1,
                            'is_preview' => true,
                        ],
                        [
                            'title' => 'Course Overview',
                            'content' => 'What you will learn in this course.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=intro2',
                            'duration' => 8,
                            'order' => 2,
                            'is_preview' => true,
                        ],
                        [
                            'title' => 'Setting Up Your Environment',
                            'content' => 'Installation and setup instructions.',
                            'type' => 'article',
                            'video_url' => null,
                            'duration' => 10,
                            'order' => 3,
                            'is_preview' => false,
                        ],
                    ];
                    break;

                case str_contains(strtolower($section->title), 'fundamentals') ||
                     str_contains(strtolower($section->title), 'basics'):
                    $lessons = [
                        [
                            'title' => 'Core Concepts',
                            'content' => 'Understanding the fundamental concepts.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=basics1',
                            'duration' => 15,
                            'order' => 1,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Practical Examples',
                            'content' => 'Hands-on examples and demonstrations.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=basics2',
                            'duration' => 20,
                            'order' => 2,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Exercise: Practice Problems',
                            'content' => 'Practice exercises to reinforce learning.',
                            'type' => 'quiz',
                            'video_url' => null,
                            'duration' => 30,
                            'order' => 3,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Best Practices',
                            'content' => 'Industry best practices and tips.',
                            'type' => 'article',
                            'video_url' => null,
                            'duration' => 12,
                            'order' => 4,
                            'is_preview' => false,
                        ],
                    ];
                    break;

                case str_contains(strtolower($section->title), 'advanced'):
                    $lessons = [
                        [
                            'title' => 'Advanced Techniques',
                            'content' => 'Deep dive into advanced concepts.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=advanced1',
                            'duration' => 25,
                            'order' => 1,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Real-world Applications',
                            'content' => 'Applying concepts to real-world scenarios.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=advanced2',
                            'duration' => 30,
                            'order' => 2,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Performance Optimization',
                            'content' => 'Optimizing for better performance.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=advanced3',
                            'duration' => 22,
                            'order' => 3,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Case Study',
                            'content' => 'Analyzing a real-world case study.',
                            'type' => 'article',
                            'video_url' => null,
                            'duration' => 18,
                            'order' => 4,
                            'is_preview' => false,
                        ],
                    ];
                    break;

                case str_contains(strtolower($section->title), 'project'):
                    $lessons = [
                        [
                            'title' => 'Project Overview',
                            'content' => 'Introduction to the final project.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=project1',
                            'duration' => 10,
                            'order' => 1,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Planning and Design',
                            'content' => 'Planning your project architecture.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=project2',
                            'duration' => 20,
                            'order' => 2,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Implementation Part 1',
                            'content' => 'Building the core functionality.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=project3',
                            'duration' => 35,
                            'order' => 3,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Implementation Part 2',
                            'content' => 'Adding advanced features.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=project4',
                            'duration' => 35,
                            'order' => 4,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Testing and Debugging',
                            'content' => 'Testing your project thoroughly.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=project5',
                            'duration' => 25,
                            'order' => 5,
                            'is_preview' => false,
                        ],
                    ];
                    break;

                default:
                    $lessons = [
                        [
                            'title' => 'Understanding ' . $section->title,
                            'content' => 'Comprehensive overview of ' . $section->title,
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=lesson1',
                            'duration' => 18,
                            'order' => 1,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Deep Dive',
                            'content' => 'Detailed exploration of key concepts.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=lesson2',
                            'duration' => 22,
                            'order' => 2,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Practical Examples',
                            'content' => 'Hands-on coding examples.',
                            'type' => 'video',
                            'video_url' => 'https://www.youtube.com/watch?v=lesson3',
                            'duration' => 25,
                            'order' => 3,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Quiz: Test Your Knowledge',
                            'content' => 'Test what you have learned.',
                            'type' => 'quiz',
                            'video_url' => null,
                            'duration' => 15,
                            'order' => 4,
                            'is_preview' => false,
                        ],
                        [
                            'title' => 'Summary and Next Steps',
                            'content' => 'Recap and what comes next.',
                            'type' => 'article',
                            'video_url' => null,
                            'duration' => 8,
                            'order' => 5,
                            'is_preview' => false,
                        ],
                    ];
            }

            foreach ($lessons as $lessonData) {
                $type = $lessonData['type'];
                $resourceType = $lessonData['resource_type'] ?? null;

                if ($type === 'video') {
                    $type = 'resource';
                    $resourceType = 'video_link';
                }

                Lesson::create([
                    'section_id' => $section->id,
                    'title' => $lessonData['title'],
                    'content' => $lessonData['content'],
                    'type' => $type,
                    'resource_type' => $resourceType,
                    'video_url' => $lessonData['video_url'],
                    'duration' => $lessonData['duration'],
                    'order' => $lessonData['order'],
                    'is_preview' => $lessonData['is_preview'],
                ]);
            }
        }
    }
}
