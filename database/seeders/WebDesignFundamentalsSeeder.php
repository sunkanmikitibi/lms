<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Str;

class WebDesignFundamentalsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure Instructor & Category
        $instructor = User::firstOrCreate(
            ['email' => 'design_instructor@example.com'],
            [
                'name' => 'Sarah Design',
                'password' => bcrypt('password'),
                'role' => 'instructor'
            ]
        );

        $category = Category::firstOrCreate(
            ['slug' => 'design'],
            ['name' => 'Design']
        );

        // 2. Create/Update the Course
        $course = Course::updateOrCreate(
            ['slug' => 'web-design-fundamentals'],
            [
                'user_id' => $instructor->id,
                'category_id' => $category->id,
                'title' => 'Web Design Fundamentals: Build Beautiful Websites from Scratch',
                'description' => 'Learn how to design and build modern, responsive websites—even with zero experience. This 8-week course covers everything from visual principles to a live capstone project.',
                'price' => 30000.00,
                'level' => 'beginner',
                'status' => 'published',
            ]
        );

        // 3. Curriculum Data Structure
        $curriculum = [
            'MODULE 1: Welcome & Web Design Basics' => [
                'Welcome to the Course',
                'How the Internet Works',
                'What is Web Design vs Web Development',
                'Websites Breakdown: Real Examples',
                'Tools You Need (Setup Guide)',
                '🎁 Bonus: Course roadmap + tools checklist'
            ],
            'MODULE 2: Visual Design Principles' => [
                'Principles of Good Design',
                'Color Theory for the Web',
                'Typography Basics',
                'Layout & Visual Hierarchy',
                'Common Design Mistakes',
                '🎁 Bonus: Color palettes + font pairings'
            ],
            'MODULE 3: HTML for Beginners' => [
                'What is HTML?',
                'HTML Document Structure',
                'Text Elements & Images',
                'Links & Navigation',
                'Lists, Tables & Forms',
                'HTML Best Practices',
                '🛠 Project 1: Build a personal profile page'
            ],
            'MODULE 4: CSS for Styling Websites' => [
                'What is CSS?',
                'CSS Selectors & Properties',
                'Colors, Fonts & Backgrounds',
                'Box Model Explained',
                'Flexbox Basics',
                'CSS Best Practices',
                '🛠 Project 2: Style the profile page'
            ],
            'MODULE 5: Responsive Web Design' => [
                'What is Responsive Design?',
                'Mobile-First Design',
                'Media Queries',
                'Responsive Layout Techniques',
                'Testing on Different Screens',
                '🛠 Project 3: Make the website responsive'
            ],
            'MODULE 6: UI/UX Fundamentals' => [
                'UI vs UX Explained',
                'User-Centered Design',
                'Navigation & Usability',
                'Accessibility Basics',
                'Improving Conversion'
            ],
            'MODULE 7: Web Design Tools' => [
                'Code Editors (VS Code)',
                'Browser Dev Tools',
                'Designing with Figma',
                'Fonts & Icons Resources',
                'Stock Images & Assets'
            ],
            'MODULE 8: Capstone Project' => [
                'Project Planning',
                'Wireframing',
                'Design Implementation',
                'Testing & Optimization',
                'Publishing Your Website',
                '🛠 Final Project: Business or Portfolio Website'
            ],
            'BONUS 1: Freelancing & Monetization' => [
                'How to get web design clients',
                'Pricing your services',
                'Portfolio tips',
                'Platforms to find jobs'
            ],
            'BONUS 2: Website Hosting & Deployment' => [
                'Domain & hosting basics',
                'GitHub Pages & Netlify',
                'Basic SEO tips'
            ]
        ];

        $sectionOrder = 1;
        $lessonOrderOverall = 1;

        foreach ($curriculum as $sectionTitle => $lessons) {
            $section = CourseSection::updateOrCreate(
                ['course_id' => $course->id, 'title' => $sectionTitle],
                ['sort_order' => $sectionOrder++]
            );

            // Clear existing lessons for this section to recreate them cleanly
            $section->lessons()->delete();

            foreach ($lessons as $lessonTitle) {
                $section->lessons()->create([
                    'title' => $lessonTitle,
                    'slug' => Str::slug($lessonTitle) . '-' . $lessonOrderOverall,
                    'type' => 'text',
                    'content' => "Welcome to '{$lessonTitle}'. In this lesson, we will cover the essential concepts of " . strtolower($lessonTitle) . ". Stay focused and follow along with the exercises.",
                    'sort_order' => $lessonOrderOverall++,
                    'is_preview' => $lessonOrderOverall < 5, // First few lessons are previews
                ]);
            }
        }

        // 4. Create Subscription Plans
        $plans = [
            [
                'name' => 'Basic Plan',
                'price' => 30000.00,
                'features' => ['Full course access', 'Projects & certificate'],
                'description' => 'Essential learning for beginners.'
            ],
            [
                'name' => 'Standard Plan',
                'price' => 50000.00,
                'features' => ['Everything in Basic', 'Bonus modules', 'Downloadable resources'],
                'description' => 'Our most popular plan for students.'
            ],
            [
                'name' => 'Premium Plan',
                'price' => 80000.00,
                'features' => ['Everything in Standard', 'Live Q&A sessions', 'Portfolio review', 'Private community access'],
                'description' => 'The ultimate web design mentorship.'
            ],
        ];

        foreach ($plans as $planData) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => Str::slug($planData['name'])],
                [
                    'name' => $planData['name'],
                    'price' => $planData['price'],
                    'interval' => 'monthly',
                    'features' => $planData['features'],
                    'description' => $planData['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
