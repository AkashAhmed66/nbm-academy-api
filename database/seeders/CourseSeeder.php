<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $instructors = User::role('instructor')->get();
        $categories = Category::all();

        $courses = [
            // Web Development Courses
            [
                'instructor_id' => $instructors[0]->id,
                'category_id' => $categories->where('slug', 'web-development')->first()->id,
                'title' => 'Complete Web Development Bootcamp 2026',
                'slug' => 'complete-web-development-bootcamp-2026',
                'description' => 'Learn web development from scratch. Master HTML, CSS, JavaScript, React, Node.js, and more.',
                'what_you_will_learn' => 'HTML5, CSS3, JavaScript ES6+, React, Node.js, Express, MongoDB, REST APIs, Git & GitHub',
                'requirements' => 'Basic computer knowledge. No programming experience required.',
                'price' => 49.99,
                'level' => 'beginner',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085',
                'preview_video' => 'https://www.youtube.com/watch?v=example1',
                'duration' => 300,
            ],
            [
                'instructor_id' => $instructors[1]->id,
                'category_id' => $categories->where('slug', 'web-development')->first()->id,
                'title' => 'Advanced React and Redux Masterclass',
                'slug' => 'advanced-react-redux-masterclass',
                'description' => 'Master advanced React patterns, Redux, Context API, Hooks, and performance optimization.',
                'what_you_will_learn' => 'Advanced React patterns, Redux Toolkit, Context API, Custom Hooks, Performance optimization, Testing',
                'requirements' => 'Basic knowledge of React and JavaScript',
                'price' => 79.99,
                'level' => 'advanced',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee',
                'preview_video' => 'https://www.youtube.com/watch?v=example2',
                'duration' => 180,
            ],

            // Mobile Development
            [
                'instructor_id' => $instructors[0]->id,
                'category_id' => $categories->where('slug', 'mobile-development')->first()->id,
                'title' => 'React Native - Build Mobile Apps',
                'slug' => 'react-native-build-mobile-apps',
                'description' => 'Build cross-platform mobile applications for iOS and Android using React Native.',
                'what_you_will_learn' => 'React Native, Navigation, Redux, API Integration, Publishing to App Store',
                'requirements' => 'Basic JavaScript knowledge',
                'price' => 59.99,
                'level' => 'intermediate',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c',
                'preview_video' => 'https://www.youtube.com/watch?v=example3',
                'duration' => 240,
            ],

            // Data Science
            [
                'instructor_id' => $instructors[2]->id,
                'category_id' => $categories->where('slug', 'data-science')->first()->id,
                'title' => 'Python for Data Science and Machine Learning',
                'slug' => 'python-data-science-machine-learning',
                'description' => 'Learn Python, NumPy, Pandas, Matplotlib, Scikit-Learn, and build ML models.',
                'what_you_will_learn' => 'Python, NumPy, Pandas, Data Visualization, Machine Learning, Deep Learning',
                'requirements' => 'Basic programming knowledge',
                'price' => 89.99,
                'level' => 'intermediate',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71',
                'preview_video' => 'https://www.youtube.com/watch?v=example4',
                'duration' => 360,
            ],

            // Programming Languages
            [
                'instructor_id' => $instructors[1]->id,
                'category_id' => $categories->where('slug', 'programming-languages')->first()->id,
                'title' => 'Java Programming Masterclass',
                'slug' => 'java-programming-masterclass',
                'description' => 'Complete Java programming course from basics to advanced concepts.',
                'what_you_will_learn' => 'Java fundamentals, OOP, Collections, Streams, Multithreading, Spring Boot',
                'requirements' => 'No programming experience required',
                'price' => 69.99,
                'level' => 'beginner',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97',
                'preview_video' => 'https://www.youtube.com/watch?v=example5',
                'duration' => 420,
            ],

            // Database Design
            [
                'instructor_id' => $instructors[3]->id,
                'category_id' => $categories->where('slug', 'database-design')->first()->id,
                'title' => 'Complete SQL and Database Bootcamp',
                'slug' => 'complete-sql-database-bootcamp',
                'description' => 'Master SQL, database design, and work with MySQL, PostgreSQL, and MongoDB.',
                'what_you_will_learn' => 'SQL queries, Database design, Normalization, Indexes, Transactions, NoSQL',
                'requirements' => 'Basic computer knowledge',
                'price' => 44.99,
                'level' => 'beginner',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d',
                'preview_video' => 'https://www.youtube.com/watch?v=example6',
                'duration' => 200,
            ],

            // Cloud Computing
            [
                'instructor_id' => $instructors[2]->id,
                'category_id' => $categories->where('slug', 'cloud-computing')->first()->id,
                'title' => 'AWS Certified Solutions Architect',
                'slug' => 'aws-certified-solutions-architect',
                'description' => 'Prepare for AWS certification and learn cloud architecture on AWS.',
                'what_you_will_learn' => 'EC2, S3, Lambda, RDS, VPC, CloudFormation, Auto Scaling, Load Balancing',
                'requirements' => 'Basic understanding of networking and servers',
                'price' => 94.99,
                'level' => 'intermediate',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa',
                'preview_video' => 'https://www.youtube.com/watch?v=example7',
                'duration' => 280,
            ],

            // DevOps
            [
                'instructor_id' => $instructors[3]->id,
                'category_id' => $categories->where('slug', 'devops')->first()->id,
                'title' => 'Docker and Kubernetes Masterclass',
                'slug' => 'docker-kubernetes-masterclass',
                'description' => 'Master containerization with Docker and orchestration with Kubernetes.',
                'what_you_will_learn' => 'Docker, Docker Compose, Kubernetes, Helm, CI/CD, Jenkins, GitLab CI',
                'requirements' => 'Basic Linux and command line knowledge',
                'price' => 74.99,
                'level' => 'intermediate',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1605745341112-85968b19335b',
                'preview_video' => 'https://www.youtube.com/watch?v=example8',
                'duration' => 260,
            ],

            // Pending Course
            [
                'instructor_id' => $instructors[0]->id,
                'category_id' => $categories->where('slug', 'cybersecurity')->first()->id,
                'title' => 'Ethical Hacking and Cybersecurity',
                'slug' => 'ethical-hacking-cybersecurity',
                'description' => 'Learn ethical hacking, penetration testing, and cybersecurity fundamentals.',
                'what_you_will_learn' => 'Network security, Penetration testing, Vulnerability assessment, Security tools',
                'requirements' => 'Basic networking knowledge',
                'price' => 84.99,
                'level' => 'intermediate',
                'status' => 'pending',
                'thumbnail' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b',
                'preview_video' => 'https://www.youtube.com/watch?v=example9',
                'duration' => 320,
            ],

            // Draft Course
            [
                'instructor_id' => $instructors[1]->id,
                'category_id' => $categories->where('slug', 'game-development')->first()->id,
                'title' => 'Unity Game Development Course',
                'slug' => 'unity-game-development-course',
                'description' => 'Create 2D and 3D games using Unity and C#.',
                'what_you_will_learn' => 'Unity basics, C# scripting, Physics, Animation, UI, Publishing games',
                'requirements' => 'Basic programming knowledge helpful but not required',
                'price' => 69.99,
                'level' => 'beginner',
                'status' => 'draft',
                'thumbnail' => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc',
                'preview_video' => 'https://www.youtube.com/watch?v=example10',
                'duration' => 340,
            ],

            // UI/UX Design
            [
                'instructor_id' => $instructors[3]->id,
                'category_id' => $categories->where('slug', 'ui-ux-design')->first()->id,
                'title' => 'Complete UI/UX Design Bootcamp',
                'slug' => 'complete-ui-ux-design-bootcamp',
                'description' => 'Master UI/UX design with Figma, user research, prototyping, and design systems.',
                'what_you_will_learn' => 'Figma, User research, Wireframing, Prototyping, Design systems, Usability testing',
                'requirements' => 'No design experience required',
                'price' => 54.99,
                'level' => 'beginner',
                'status' => 'published',
                'thumbnail' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5',
                'preview_video' => 'https://www.youtube.com/watch?v=example11',
                'duration' => 220,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
