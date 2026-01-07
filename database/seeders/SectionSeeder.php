<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();

        foreach ($courses as $course) {
            $sections = [];

            switch ($course->slug) {
                case 'complete-web-development-bootcamp-2026':
                    $sections = [
                        ['title' => 'Introduction to Web Development', 'order' => 1],
                        ['title' => 'HTML Fundamentals', 'order' => 2],
                        ['title' => 'CSS and Responsive Design', 'order' => 3],
                        ['title' => 'JavaScript Basics', 'order' => 4],
                        ['title' => 'Advanced JavaScript', 'order' => 5],
                        ['title' => 'React Fundamentals', 'order' => 6],
                        ['title' => 'Node.js and Express', 'order' => 7],
                        ['title' => 'MongoDB and Database Integration', 'order' => 8],
                        ['title' => 'Building Full Stack Projects', 'order' => 9],
                        ['title' => 'Deployment and Best Practices', 'order' => 10],
                    ];
                    break;

                case 'advanced-react-redux-masterclass':
                    $sections = [
                        ['title' => 'Advanced React Patterns', 'order' => 1],
                        ['title' => 'Redux Deep Dive', 'order' => 2],
                        ['title' => 'Context API and State Management', 'order' => 3],
                        ['title' => 'Custom Hooks', 'order' => 4],
                        ['title' => 'Performance Optimization', 'order' => 5],
                        ['title' => 'Testing React Applications', 'order' => 6],
                    ];
                    break;

                case 'react-native-build-mobile-apps':
                    $sections = [
                        ['title' => 'React Native Introduction', 'order' => 1],
                        ['title' => 'Core Components', 'order' => 2],
                        ['title' => 'Navigation', 'order' => 3],
                        ['title' => 'State Management with Redux', 'order' => 4],
                        ['title' => 'API Integration', 'order' => 5],
                        ['title' => 'Native Modules', 'order' => 6],
                        ['title' => 'Publishing Your App', 'order' => 7],
                    ];
                    break;

                case 'python-data-science-machine-learning':
                    $sections = [
                        ['title' => 'Python Basics', 'order' => 1],
                        ['title' => 'NumPy and Arrays', 'order' => 2],
                        ['title' => 'Pandas for Data Analysis', 'order' => 3],
                        ['title' => 'Data Visualization', 'order' => 4],
                        ['title' => 'Machine Learning Fundamentals', 'order' => 5],
                        ['title' => 'Supervised Learning', 'order' => 6],
                        ['title' => 'Unsupervised Learning', 'order' => 7],
                        ['title' => 'Deep Learning Basics', 'order' => 8],
                    ];
                    break;

                case 'java-programming-masterclass':
                    $sections = [
                        ['title' => 'Java Basics', 'order' => 1],
                        ['title' => 'Object Oriented Programming', 'order' => 2],
                        ['title' => 'Java Collections', 'order' => 3],
                        ['title' => 'Exception Handling', 'order' => 4],
                        ['title' => 'Java Streams', 'order' => 5],
                        ['title' => 'Multithreading', 'order' => 6],
                        ['title' => 'Spring Boot Introduction', 'order' => 7],
                    ];
                    break;

                case 'complete-sql-database-bootcamp':
                    $sections = [
                        ['title' => 'Database Fundamentals', 'order' => 1],
                        ['title' => 'SQL Basics', 'order' => 2],
                        ['title' => 'Advanced SQL Queries', 'order' => 3],
                        ['title' => 'Database Design', 'order' => 4],
                        ['title' => 'Normalization', 'order' => 5],
                        ['title' => 'Indexes and Performance', 'order' => 6],
                        ['title' => 'NoSQL with MongoDB', 'order' => 7],
                    ];
                    break;

                case 'aws-certified-solutions-architect':
                    $sections = [
                        ['title' => 'AWS Fundamentals', 'order' => 1],
                        ['title' => 'EC2 and Compute Services', 'order' => 2],
                        ['title' => 'Storage Services', 'order' => 3],
                        ['title' => 'Databases on AWS', 'order' => 4],
                        ['title' => 'Networking and VPC', 'order' => 5],
                        ['title' => 'Security and IAM', 'order' => 6],
                        ['title' => 'High Availability and Scaling', 'order' => 7],
                    ];
                    break;

                case 'docker-kubernetes-masterclass':
                    $sections = [
                        ['title' => 'Docker Fundamentals', 'order' => 1],
                        ['title' => 'Docker Images and Containers', 'order' => 2],
                        ['title' => 'Docker Compose', 'order' => 3],
                        ['title' => 'Kubernetes Basics', 'order' => 4],
                        ['title' => 'Kubernetes Objects', 'order' => 5],
                        ['title' => 'Helm and Package Management', 'order' => 6],
                        ['title' => 'CI/CD with Docker and Kubernetes', 'order' => 7],
                    ];
                    break;

                case 'ethical-hacking-cybersecurity':
                    $sections = [
                        ['title' => 'Introduction to Ethical Hacking', 'order' => 1],
                        ['title' => 'Network Security', 'order' => 2],
                        ['title' => 'Vulnerability Assessment', 'order' => 3],
                        ['title' => 'Penetration Testing', 'order' => 4],
                        ['title' => 'Web Application Security', 'order' => 5],
                    ];
                    break;

                case 'unity-game-development-course':
                    $sections = [
                        ['title' => 'Unity Introduction', 'order' => 1],
                        ['title' => 'C# for Unity', 'order' => 2],
                        ['title' => '2D Game Development', 'order' => 3],
                        ['title' => '3D Game Development', 'order' => 4],
                        ['title' => 'Game Physics', 'order' => 5],
                    ];
                    break;

                case 'complete-ui-ux-design-bootcamp':
                    $sections = [
                        ['title' => 'Introduction to UI/UX', 'order' => 1],
                        ['title' => 'User Research', 'order' => 2],
                        ['title' => 'Wireframing', 'order' => 3],
                        ['title' => 'Prototyping with Figma', 'order' => 4],
                        ['title' => 'Design Systems', 'order' => 5],
                        ['title' => 'Usability Testing', 'order' => 6],
                    ];
                    break;

                default:
                    $sections = [
                        ['title' => 'Getting Started', 'order' => 1],
                        ['title' => 'Core Concepts', 'order' => 2],
                        ['title' => 'Advanced Topics', 'order' => 3],
                        ['title' => 'Final Project', 'order' => 4],
                    ];
            }

            foreach ($sections as $sectionData) {
                Section::create([
                    'course_id' => $course->id,
                    'title' => $sectionData['title'],
                    'order' => $sectionData['order'],
                ]);
            }
        }
    }
}
