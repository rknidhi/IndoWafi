<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ProfileSeeder extends Seeder
{
    public function run()
    {
        // Create users first
        $users = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'role' => 'user',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'role' => 'user',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'michael.chen@example.com',
                'role' => 'user',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'role' => 'user',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Robert Wilson',
                'email' => 'robert.wilson@example.com',
                'role' => 'user',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        $userIds = [];
        foreach ($users as $user) {
            $userId = DB::table('users')->insertGetId($user);
            $userIds[] = $userId;
        }

        // Get or create a basic plan
        $planId = DB::table('plans')->insertGetId([
            'name' => 'Basic Plan',
            'slug' => 'basic-plan',
            'description' => 'Basic profile plan with essential features',
            'price' => 9.99,
            'duration_days' => 30,
            'features' => json_encode(['Basic Profile', '5 Photos', 'Social Links']),
            'max_signature_photos' => 1,
            'max_shoulder_photos' => 1,
            'max_individual_photos' => 3,
            'max_portfolio_photos' => 5,
            'max_photo_size_mb' => 2,
            'is_active' => true,
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create user plans
        foreach ($userIds as $userId) {
            DB::table('user_plans')->insert([
                'user_id' => $userId,
                'plan_id' => $planId,
                'payment_mode' => 'online',
                'amount_paid' => 9.99,
                'transaction_id' => 'TXN_' . strtoupper(uniqid()),
                'status' => 'active',
                'purchase_date' => now()->subDays(10),
                'activated_at' => now()->subDays(10),
                'expires_at' => now()->addDays(20),
                'payment_details' => json_encode(['payment_method' => 'credit_card', 'status' => 'completed']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Profile data
        $profiles = [
            [
                'user_id' => $userIds[0],
                'current_designation' => 'Senior Software Engineer',
                'organization' => 'Tech Solutions Inc.',
                'brief_introduction' => 'Experienced software engineer with 8+ years in web development.',
                'professional_summary' => 'Full-stack developer specializing in Laravel, Vue.js, and cloud technologies. Passionate about creating scalable and maintainable applications.',
                'work_philosophy' => 'I believe in writing clean, tested code and continuous learning.',
                'hobbies_interests' => 'Hiking, Photography, Open source contributions',
                'future_goals' => 'To lead a development team and contribute to major open-source projects.',
                'contact_info' => json_encode(['phone' => '+1-555-0101', 'website' => 'https://johnsmith.dev']),
                'is_published' => true,
                'profile_slug' => 'john-smith-senior-software-engineer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userIds[1],
                'current_designation' => 'Product Manager',
                'organization' => 'Innovate Labs',
                'brief_introduction' => 'Strategic product manager with background in UX design.',
                'professional_summary' => '5+ years of experience in product management, user research, and agile development. Successfully launched 10+ products.',
                'work_philosophy' => 'User-centered design and data-driven decision making.',
                'hobbies_interests' => 'Yoga, Reading business books, Mentoring',
                'future_goals' => 'To become a Director of Product and mentor aspiring PMs.',
                'contact_info' => json_encode(['phone' => '+1-555-0102', 'linkedin' => 'sarah-johnson-pm']),
                'is_published' => true,
                'profile_slug' => 'sarah-johnson-product-manager',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userIds[2],
                'current_designation' => 'Data Scientist',
                'organization' => 'Data Insights Corp',
                'brief_introduction' => 'Data scientist specializing in machine learning and AI.',
                'professional_summary' => 'Expert in Python, R, TensorFlow, and data visualization. Published research in machine learning applications.',
                'work_philosophy' => 'Making data accessible and actionable for business decisions.',
                'hobbies_interests' => 'Chess, Machine learning competitions, Blogging',
                'future_goals' => 'To develop innovative AI solutions for healthcare.',
                'contact_info' => json_encode(['phone' => '+1-555-0103', 'github' => 'michaelchen-ds']),
                'is_published' => true,
                'profile_slug' => 'michael-chen-data-scientist',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userIds[3],
                'current_designation' => 'UX/UI Designer',
                'organization' => 'Creative Design Studio',
                'brief_introduction' => 'Award-winning designer with focus on user experience.',
                'professional_summary' => '8 years in UX/UI design for web and mobile applications. Strong background in user research and prototyping.',
                'work_philosophy' => 'Design should be both beautiful and functional.',
                'hobbies_interests' => 'Painting, Travel, User research conferences',
                'future_goals' => 'To start my own design agency and teach design thinking.',
                'contact_info' => json_encode(['phone' => '+1-555-0104', 'dribbble' => 'emilydavis-design']),
                'is_published' => true,
                'profile_slug' => 'emily-davis-ux-designer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userIds[4],
                'current_designation' => 'DevOps Engineer',
                'organization' => 'Cloud Systems Ltd',
                'brief_introduction' => 'DevOps professional with expertise in cloud infrastructure.',
                'professional_summary' => 'Specialized in AWS, Kubernetes, CI/CD pipelines, and infrastructure as code. Reduced deployment time by 70% in previous role.',
                'work_philosophy' => 'Automation, monitoring, and continuous improvement.',
                'hobbies_interests' => 'Home lab projects, Running, Tech meetups',
                'future_goals' => 'To architect cloud solutions for enterprise clients.',
                'contact_info' => json_encode(['phone' => '+1-555-0105', 'website' => 'https://robwilson.devops']),
                'is_published' => true,
                'profile_slug' => 'robert-wilson-devops-engineer',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        $profileIds = [];
        foreach ($profiles as $profile) {
            $profileId = DB::table('profiles')->insertGetId($profile);
            $profileIds[] = $profileId;
        }

        // Create profile photos (placeholder data)
        $photoTypes = ['signature', 'shoulder_photo', 'individual', 'portfolio'];
        foreach ($profileIds as $index => $profileId) {
            foreach ($photoTypes as $type) {
                DB::table('profile_photos')->insert([
                    'profile_id' => $profileId,
                    'type' => $type,
                    'category' => 'professional',
                    'file_path' => "profiles/{$profileId}/{$type}_photo.jpg",
                    'file_name' => "{$type}_photo.jpg",
                    'file_size' => 1024 * 1024, // 1MB
                    'mime_type' => 'image/jpeg',
                    'description' => "Professional {$type} photo",
                    'sort_order' => 0,
                    'is_active' => true,
                    'is_primary' => $type === 'signature',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Core Skills
        $skillsData = [
            // John Smith - Software Engineer
            ['profile_id' => $profileIds[0], 'skill_name' => 'Laravel', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 6],
            ['profile_id' => $profileIds[0], 'skill_name' => 'Vue.js', 'skill_type' => 'technical', 'proficiency_level' => 'Advanced', 'years_of_experience' => 4],
            ['profile_id' => $profileIds[0], 'skill_name' => 'MySQL', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 8],
            ['profile_id' => $profileIds[0], 'skill_name' => 'AWS', 'skill_type' => 'technical', 'proficiency_level' => 'Intermediate', 'years_of_experience' => 3],
            ['profile_id' => $profileIds[0], 'skill_name' => 'Team Leadership', 'skill_type' => 'soft', 'proficiency_level' => 'Advanced', 'years_of_experience' => 4],

            // Sarah Johnson - Product Manager
            ['profile_id' => $profileIds[1], 'skill_name' => 'Product Strategy', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[1], 'skill_name' => 'User Research', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[1], 'skill_name' => 'Agile Methodology', 'skill_type' => 'technical', 'proficiency_level' => 'Advanced', 'years_of_experience' => 6],
            ['profile_id' => $profileIds[1], 'skill_name' => 'Stakeholder Management', 'skill_type' => 'soft', 'proficiency_level' => 'Expert', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[1], 'skill_name' => 'Data Analysis', 'skill_type' => 'technical', 'proficiency_level' => 'Intermediate', 'years_of_experience' => 3],

            // Michael Chen - Data Scientist
            ['profile_id' => $profileIds[2], 'skill_name' => 'Python', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 7],
            ['profile_id' => $profileIds[2], 'skill_name' => 'Machine Learning', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[2], 'skill_name' => 'TensorFlow', 'skill_type' => 'technical', 'proficiency_level' => 'Advanced', 'years_of_experience' => 4],
            ['profile_id' => $profileIds[2], 'skill_name' => 'Data Visualization', 'skill_type' => 'technical', 'proficiency_level' => 'Advanced', 'years_of_experience' => 6],
            ['profile_id' => $profileIds[2], 'skill_name' => 'Statistical Analysis', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 7],

            // Emily Davis - UX/UI Designer
            ['profile_id' => $profileIds[3], 'skill_name' => 'Figma', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[3], 'skill_name' => 'User Research', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 6],
            ['profile_id' => $profileIds[3], 'skill_name' => 'Prototyping', 'skill_type' => 'technical', 'proficiency_level' => 'Advanced', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[3], 'skill_name' => 'Design Systems', 'skill_type' => 'technical', 'proficiency_level' => 'Intermediate', 'years_of_experience' => 3],
            ['profile_id' => $profileIds[3], 'skill_name' => 'Client Presentation', 'skill_type' => 'soft', 'proficiency_level' => 'Advanced', 'years_of_experience' => 6],

            // Robert Wilson - DevOps Engineer
            ['profile_id' => $profileIds[4], 'skill_name' => 'AWS', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[4], 'skill_name' => 'Kubernetes', 'skill_type' => 'technical', 'proficiency_level' => 'Advanced', 'years_of_experience' => 4],
            ['profile_id' => $profileIds[4], 'skill_name' => 'Docker', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 5],
            ['profile_id' => $profileIds[4], 'skill_name' => 'Terraform', 'skill_type' => 'technical', 'proficiency_level' => 'Intermediate', 'years_of_experience' => 3],
            ['profile_id' => $profileIds[4], 'skill_name' => 'CI/CD', 'skill_type' => 'technical', 'proficiency_level' => 'Expert', 'years_of_experience' => 6],
        ];

        foreach ($skillsData as $skill) {
            DB::table('core_skills')->insert(array_merge($skill, [
                'is_certified' => rand(0, 1),
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Professional Experiences
        $experiences = [];
        foreach ($profileIds as $index => $profileId) {
            $currentYear = Carbon::now()->year;
            
            $experiences[] = [
                'profile_id' => $profileId,
                'job_title' => ['Senior Software Engineer', 'Product Manager', 'Senior Data Scientist', 'Lead UX Designer', 'DevOps Engineer'][$index],
                'company' => ['Tech Solutions Inc.', 'Innovate Labs', 'Data Insights Corp', 'Creative Design Studio', 'Cloud Systems Ltd'][$index],
                'start_date' => Carbon::create($currentYear - 2, 1, 1),
                'end_date' => null,
                'is_current' => true,
                'responsibilities' => 'Leading development projects, mentoring junior developers, architecting solutions.',
                'achievements' => 'Reduced application load time by 40%, implemented CI/CD pipeline.',
                'team_size' => 8,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $experiences[] = [
                'profile_id' => $profileId,
                'job_title' => ['Software Engineer', 'Associate Product Manager', 'Data Scientist', 'UX Designer', 'System Administrator'][$index],
                'company' => ['Previous Tech Corp', 'Startup Innovations', 'Analytics Pro', 'Design First Co', 'IT Solutions Inc'][$index],
                'start_date' => Carbon::create($currentYear - 5, 1, 1),
                'end_date' => Carbon::create($currentYear - 2, 12, 31),
                'is_current' => false,
                'responsibilities' => 'Developed web applications, collaborated with cross-functional teams.',
                'achievements' => 'Promoted after 2 years, delivered 3 major projects on time.',
                'team_size' => 5,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($experiences as $experience) {
            DB::table('professional_experiences')->insert($experience);
        }

        // Education Qualifications
        $educations = [];
        $degrees = [
            'Master of Computer Science',
            'MBA in Technology Management',
            'PhD in Data Science',
            'Bachelor of Design',
            'Master of Information Systems'
        ];

        $institutions = [
            'Stanford University',
            'Harvard Business School',
            'MIT',
            'Rhode Island School of Design',
            'Carnegie Mellon University'
        ];

        foreach ($profileIds as $index => $profileId) {
            $educations[] = [
                'profile_id' => $profileId,
                'degree' => $degrees[$index],
                'institution' => $institutions[$index],
                'field_of_study' => ['Computer Science', 'Business Administration', 'Data Science', 'User Experience Design', 'Information Systems'][$index],
                'graduation_year' => 2018 + $index,
                'gpa' => 3.6 + ($index * 0.1),
                'description' => 'Graduated with honors. Relevant coursework and projects.',
                'is_certification' => false,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($educations as $education) {
            DB::table('education_qualifications')->insert($education);
        }

        // Achievements
        $achievements = [];
        foreach ($profileIds as $index => $profileId) {
            $achievements[] = [
                'profile_id' => $profileId,
                'title' => ['Best Engineering Project 2023', 'Product Innovation Award', 'Data Science Research Paper Published', 'Design Excellence Award', 'Infrastructure Optimization Achievement'][$index],
                'type' => 'award',
                'issuing_organization' => ['Tech Awards Foundation', 'Product Management Association', 'International Data Science Journal', 'Design Association', 'Cloud Computing Council'][$index],
                'date_received' => Carbon::create(2023, 6, 15 + $index),
                'description' => 'Recognized for outstanding contribution and innovation in the field.',
                'link' => 'https://example.com/award-details',
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $achievements[] = [
                'profile_id' => $profileId,
                'title' => ['AWS Certified Developer', 'Agile Certified Practitioner', 'TensorFlow Developer Certificate', 'UX Certification', 'Kubernetes Administrator Certification'][$index],
                'type' => 'certification',
                'issuing_organization' => ['Amazon Web Services', 'PMI', 'Google', 'Nielsen Norman Group', 'Cloud Native Computing Foundation'][$index],
                'date_received' => Carbon::create(2022, 3, 10 + $index),
                'description' => 'Professional certification demonstrating expertise in the domain.',
                'link' => 'https://example.com/certification',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($achievements as $achievement) {
            DB::table('achievements')->insert($achievement);
        }

        // Addresses
        $addresses = [];
        $cities = ['San Francisco', 'New York', 'Boston', 'Seattle', 'Austin'];

        foreach ($profileIds as $index => $profileId) {
            $addresses[] = [
                'profile_id' => $profileId,
                'type' => 'work',
                'label' => 'Office Address',
                'address_line_1' => '123 Main Street',
                'address_line_2' => 'Suite ' . (100 + $index),
                'city' => $cities[$index],
                'state' => 'CA',
                'postal_code' => '9410' . $index,
                'country' => 'USA',
                'landmark' => 'Near Central Station',
                'latitude' => 37.7749 + ($index * 0.01),
                'longitude' => -122.4194 + ($index * 0.01),
                'is_primary' => true,
                'is_active' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($addresses as $address) {
            DB::table('addresses')->insert($address);
        }

        // Social Links
        $socialPlatforms = ['linkedin', 'github', 'twitter', 'dribbble', 'personal_website'];
        $socialLinks = [];

        foreach ($profileIds as $index => $profileId) {
            foreach ($socialPlatforms as $platformIndex => $platform) {
                $socialLinks[] = [
                    'profile_id' => $profileId,
                    'platform' => $platform,
                    'url' => "https://{$platform}.com/" . ['johnsmith', 'sarahjohnson', 'michaelchen', 'emilydavis', 'robertwilson'][$index],
                    'display_text' => ucfirst($platform),
                    'icon' => "fa-{$platform}",
                    'color' => ['#0077b5', '#333', '#1da1f2', '#ea4c89', '#ff6b6b'][$platformIndex],
                    'click_count' => rand(10, 100),
                    'is_active' => true,
                    'sort_order' => $platformIndex,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach ($socialLinks as $link) {
            DB::table('social_links')->insert($link);
        }

        $this->command->info('Successfully seeded 5 profiles with all related data!');
    }
}