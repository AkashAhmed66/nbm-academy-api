<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all enrollments to create reviews
        $enrollments = Enrollment::all();

        $reviewComments = [
            5 => [
                'Absolutely amazing course! The instructor explains everything clearly and the projects are very practical.',
                'Best course I have ever taken. Worth every penny!',
                'Outstanding content and presentation. Highly recommend to everyone!',
                'This course exceeded all my expectations. Perfect for beginners and advanced learners.',
                'Incredible depth of knowledge and real-world applications. Five stars!',
            ],
            4 => [
                'Great course overall. Very comprehensive and well-structured.',
                'Really good content. A few minor issues but nothing major.',
                'Very helpful and informative. Would definitely recommend.',
                'Solid course with good examples and explanations.',
                'Good value for money. Learned a lot from this course.',
            ],
            3 => [
                'Decent course. Some parts could be explained better.',
                'It\'s okay. Nothing special but gets the job done.',
                'Average course. Some good sections, some not so much.',
                'The course is fine but could use some updates.',
                'Good for basics but lacks advanced concepts.',
            ],
            2 => [
                'Not what I expected. Some content is outdated.',
                'Could be better. The pace is too slow for me.',
                'Disappointed with the quality. Expected more depth.',
                'Some good parts but overall not worth the price.',
            ],
            1 => [
                'Very disappointing. Not worth the money.',
                'Poor quality content. Would not recommend.',
                'Expected much more from this course.',
            ],
        ];

        // Create reviews for about 60% of enrollments
        $enrollmentsToReview = $enrollments->random(min((int)($enrollments->count() * 0.6), $enrollments->count()));

        foreach ($enrollmentsToReview as $enrollment) {
            // Only create reviews for enrollments with some progress
            if ($enrollment->progress >= 20) {
                // Higher progress leads to better ratings
                if ($enrollment->progress >= 80) {
                    $rating = rand(4, 5);
                } elseif ($enrollment->progress >= 50) {
                    $rating = rand(3, 5);
                } else {
                    $rating = rand(2, 4);
                }

                $comments = $reviewComments[$rating];
                $comment = $comments[array_rand($comments)];

                Review::create([
                    'user_id' => $enrollment->user_id,
                    'course_id' => $enrollment->course_id,
                    'rating' => $rating,
                    'comment' => $comment,
                    'created_at' => $enrollment->enrolled_at->addDays(rand(7, 30)),
                ]);
            }
        }
    }
}
