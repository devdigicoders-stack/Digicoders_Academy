<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Admin;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with exact website courses, home settings and data.
     */
    public function run(): void
    {
        // 1. Admin User in admins table
        Admin::firstOrCreate(
            ['email' => 'admin@digicoders.in'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
            ]
        );

        // 2. All 6 CMS Pages Dynamic Settings Seed
        $cmsSettings = [
            // Home Page
            'home_hero_badge' => 'Admissions Open 2027',
            'home_hero_title' => 'Build Skills That Build Careers.',
            'home_hero_subtitle' => 'Join DigiCoders Academy for industry-focused diploma programmes with practical learning, experienced trainers and recognised certification.',
            'home_stat_students' => '10,000+',
            'home_stat_placement' => '100%',
            'home_stat_trainers' => '50+',
            'home_stat_projects' => '100+',
            'home_about_title' => 'Empowering Next-Gen Tech Leaders & Software Engineers',
            'home_about_desc' => "DigiCoders Academy, a unit of DigiCoders Technologies Pvt Ltd, is Lucknow's premier IT training institute offering job-oriented diploma programs.",
            'home_phone' => '+91 9198483820',
            'home_whatsapp' => '+91 9198483820',

            // About Us Page
            'about_hero_title' => "Lucknow's Premier IT Training Institute",
            'about_hero_subtitle' => 'Pioneering practical computer, web design, Excel &amp; digital marketing education with live project exposure.',
            'about_vision' => 'To bridge the gap between academic education and practical IT &amp; digital industry demands.',
            'about_mission' => 'Empower students from all backgrounds with real-world computer, web, and digital skills.',
            'about_gopal_bio' => 'Director & Founder with 8+ years of company & IT training mentoring experience.',
            'about_himanshu_bio' => 'Co-Founder & Lead Tech Architect driving student skill-building and digital innovations.',
            'about_founded_year' => '2019',

            // Admissions Page
            'admissions_hero_title' => 'Begin Your IT & Digital Career Journey Today',
            'admissions_hero_subtitle' => 'Simple 3-step admission process with scholarship options and zero-cost EMI fee facilities.',
            'admissions_next_batch' => '15th August 2026',
            'admissions_guidelines' => 'Open for B.Tech, BCA, MCA, Diploma, B.Sc, B.Com, and 12th pass students.',
            'admissions_seat_fee' => '₹1,000 (Refundable / Adjustable in Tuition Fee)',

            // Placements Page
            'placements_hero_title' => '100% Guaranteed Job Placement Record',
            'placements_highest_package' => '₹12.5 LPA',
            'placements_avg_package' => '₹4.2 LPA',
            'placements_hiring_partners_count' => '250+ IT Companies',
            'placements_notice' => 'Our dedicated placement cell conducts weekly mock interviews and direct HR recruitment drives.',

            // Contact Us Page
            'contact_office_address' => 'DigiCoders Technologies, Near PolyTechnic Crossing, Indira Nagar, Lucknow, Uttar Pradesh 226016',
            'contact_phone_primary' => '+91 9198483820',
            'contact_phone_secondary' => '+91 6394296293',
            'contact_whatsapp' => '+91 9198483820',
            'contact_email' => 'info@digicoders.in',
            'contact_office_timing' => 'Mon - Sat: 9:00 AM - 7:00 PM',
            'contact_map_url' => 'https://maps.google.com/maps?q=DigiCoders+Lucknow&t=&z=13&ie=UTF8&iwloc=&output=embed',

            // Student Life Page
            'student_life_hero_title' => 'State-of-the-Art Learning Environment',
            'student_life_hero_subtitle' => 'Experience high-tech AC labs, ultra-fast fiber internet, coding hackathons, and collaborative tech community.',
            'student_life_labs_info' => '100+ High-Performance i5/i7 Workstations with Dual Monitor Setup.',
            'student_life_hackathons_info' => 'Monthly Codeathons with Trophy Awards and Cash Prizes.',

            // Topbar Configuration
            'topbar_announcement' => 'Admission for 2027',
            'topbar_announcement_link' => '',
            'topbar_show_lucknow' => '1',
            'topbar_lucknow_label' => 'Lucknow',
            'topbar_show_kanpur' => '1',
            'topbar_kanpur_label' => 'Kanpur',
            'topbar_show_gorakhpur' => '1',
            'topbar_gorakhpur_label' => 'Gorakhpur',
            'topbar_show_online' => '1',
            'topbar_online_label' => 'Online',
            'topbar_online_link' => '',

            // Campus Google Map Links
            'office_lucknow_map_link' => 'https://www.google.com/maps/search/?api=1&query=DigiCoders+Technologies+B-36+Sector+O+Aliganj+Lucknow+226021',
            'office_kanpur_map_link' => 'https://www.google.com/maps/search/?api=1&query=DigiCoders+Technologies+340+S-Block+Yashoda+Nagar+Kanpur+208011',
            'office_gorakhpur_map_link' => 'https://www.google.com/maps/search/?api=1&query=DigiCoders+Technologies+Buddha+Institute+of+Technology+GIDA+Gorakhpur+273209',
        ];

        foreach ($cmsSettings as $key => $value) {
            Setting::setKey($key, $value);
        }

        // 3. Exact Website Courses Seed
        $courses = [
            [
                'title' => 'CCC (Course on Computer Concepts)',
                'slug' => 'ccc',
                'code' => 'CCC-3M',
                'category' => '3 Month Certificate',
                'duration' => '3 Months',
                'fee' => 4500,
                'badge' => 'Govt. Exam Ready',
                'students_count' => 110,
                'rating' => 4.9,
                'is_featured' => true,
            ],
            [
                'title' => 'DCA (Diploma in Computer Applications)',
                'slug' => 'dca',
                'code' => 'DCA-6M',
                'category' => '6 Month Diploma',
                'duration' => '6 Months',
                'fee' => 12500,
                'badge' => 'Short-Term',
                'students_count' => 85,
                'rating' => 4.9,
                'is_featured' => true,
            ],
            [
                'title' => 'Advanced Excel & MIS (Data Analytics)',
                'slug' => 'excel-mis',
                'code' => 'MIS-6M',
                'category' => '6 Month Diploma',
                'duration' => '6 Months',
                'fee' => 15000,
                'badge' => 'High Demand',
                'students_count' => 62,
                'rating' => 4.8,
                'is_featured' => true,
            ],
            [
                'title' => 'Web Designing (Frontend UI/UX)',
                'slug' => 'web-designing',
                'code' => 'WD-6M',
                'category' => '6 Month Diploma',
                'duration' => '6 Months',
                'fee' => 18000,
                'badge' => 'Trending',
                'students_count' => 74,
                'rating' => 4.9,
                'is_featured' => true,
            ],
            [
                'title' => 'ADCA (Advanced Diploma in Computer Applications)',
                'slug' => 'adca',
                'code' => 'ADCA-1Y',
                'category' => '1 Year Diploma',
                'duration' => '12 Months',
                'fee' => 25000,
                'badge' => 'Master Diploma',
                'students_count' => 120,
                'rating' => 5.0,
                'is_featured' => true,
            ],
            [
                'title' => 'ADWD (Advanced Diploma in Web Development Full Stack)',
                'slug' => 'adwd',
                'code' => 'ADWD-1Y',
                'category' => '1 Year Diploma',
                'duration' => '12 Months',
                'fee' => 35000,
                'badge' => '100% Placement',
                'students_count' => 140,
                'rating' => 5.0,
                'is_featured' => true,
            ],
            [
                'title' => 'ADDM (Advanced Diploma in Digital Marketing Specialist)',
                'slug' => 'addm',
                'code' => 'ADDM-1Y',
                'category' => '1 Year Diploma',
                'duration' => '12 Months',
                'fee' => 30000,
                'badge' => 'Career Track',
                'students_count' => 96,
                'rating' => 4.9,
                'is_featured' => true,
            ],
        ];

        foreach ($courses as $c) {
            Course::updateOrCreate(['slug' => $c['slug']], $c);
        }

        // 3.5 Blog Categories & Tags Seed
        $blogCategories = [
            ['name' => 'Web Development', 'slug' => 'web-development', 'description' => 'Frontend, Backend, Laravel, React, Node.js, and Full-Stack technology guides.'],
            ['name' => 'DCA & Computer Basics', 'slug' => 'dca-computer-basics', 'description' => 'Fundamentals of computer applications, OS, office tools, and networking.'],
            ['name' => 'Advanced Excel & MIS', 'slug' => 'advanced-excel-mis', 'description' => 'Corporate Excel formulas, Power Query, dashboards, and data analytics.'],
            ['name' => 'Digital Marketing', 'slug' => 'digital-marketing', 'description' => 'SEO, PPC ads, social media strategies, and content marketing tips.'],
            ['name' => 'Artificial Intelligence', 'slug' => 'artificial-intelligence', 'description' => 'AI tools, Machine Learning, ChatGPT prompts, and future tech trends.'],
            ['name' => 'Mobile App Dev', 'slug' => 'mobile-app-dev', 'description' => 'Android, iOS, Flutter, and React Native mobile application development.'],
            ['name' => 'Career Guidance', 'slug' => 'career-guidance', 'description' => 'Resume building, IT interview preparation, and placement roadmaps.'],
        ];

        foreach ($blogCategories as $cat) {
            BlogCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $blogTags = [
            ['name' => 'WebDev', 'slug' => 'webdev'],
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'Python', 'slug' => 'python'],
            ['name' => 'ExcelFormula', 'slug' => 'excelformula'],
            ['name' => 'SEO2026', 'slug' => 'seo2026'],
            ['name' => 'ResumeTips', 'slug' => 'resumetips'],
            ['name' => 'Flutter', 'slug' => 'flutter'],
            ['name' => 'AI', 'slug' => 'ai'],
        ];

        foreach ($blogTags as $tag) {
            BlogTag::updateOrCreate(['slug' => $tag['slug']], $tag);
        }

        // 4. Blogs Seed (Dummy blogs removed)

        // 5. Enquiries Seed
        $enquiries = [
            ['name' => 'Rahul Sharma', 'email' => 'rahul.sharma@example.com', 'phone' => '+91 98765 43210', 'course_name' => 'ADWD (Full Stack Web Dev)', 'source' => 'Website Form', 'status' => 'new'],
            ['name' => 'Priya Verma', 'email' => 'priya.v@example.com', 'phone' => '+91 91234 56789', 'course_name' => 'ADCA (Advanced Computer App)', 'source' => 'WhatsApp', 'status' => 'contacted'],
            ['name' => 'Aman Kumar', 'email' => 'aman.k@example.com', 'phone' => '+91 99887 76655', 'course_name' => 'ADDM (Digital Marketing)', 'source' => 'Admissions Page', 'status' => 'follow_up'],
            ['name' => 'Sneha Patel', 'email' => 'sneha.p@example.com', 'phone' => '+91 94567 12345', 'course_name' => 'Web Designing', 'source' => 'Brochure Download', 'status' => 'new'],
            ['name' => 'Vikash Singh', 'email' => 'vikash.s@example.com', 'phone' => '+91 97766 55443', 'course_name' => 'Advanced Excel & MIS', 'source' => 'Course Page', 'status' => 'enrolled'],
        ];

        foreach ($enquiries as $e) {
            Admission::updateOrCreate(['email' => $e['email']], $e);
        }

        // 6. Testimonials Seed
        $testimonials = [
            [
                'student_name' => 'Vikram Singh',
                'company' => 'TCS',
                'role' => 'Software Engineer',
                'course_name' => 'ADWD (Full Stack Web Dev)',
                'rating' => 5.0,
                'review' => 'DigiCoders Academy gave me hands-on project experience that helped me crack my TCS interview on the first attempt!',
                'avatar' => 'images/gopal-singh-director.png',
                'is_placed' => true,
                'is_featured' => true,
                'status' => true,
            ],
            [
                'student_name' => 'Ananya Roy',
                'company' => 'Wipro',
                'role' => 'MIS Analyst',
                'course_name' => 'Advanced Excel & MIS',
                'rating' => 5.0,
                'review' => 'The Advanced Excel & MIS diploma covered real corporate data sets, Power Query automation, and executive dashboards.',
                'avatar' => 'images/himanshu-kashyap-co-founder.png',
                'is_placed' => true,
                'is_featured' => true,
                'status' => true,
            ],
            [
                'student_name' => 'Rohan Gupta',
                'company' => 'Tech Mahindra',
                'role' => 'UI/UX Designer',
                'course_name' => 'Web Designing UI/UX',
                'rating' => 4.9,
                'review' => 'Best institute in Lucknow for practical computer, web & digital marketing training.',
                'avatar' => 'images/gopal-singh-director1.jpg',
                'is_placed' => true,
                'is_featured' => true,
                'status' => true,
            ],
            [
                'student_name' => 'Kavita Rastogi',
                'company' => 'HCL Technologies',
                'role' => 'Software Tester',
                'course_name' => 'ADCA (Advanced Computer App)',
                'rating' => 5.0,
                'review' => 'I loved the industrial visits and mock interviews. The mentors guided me step-by-step through technical round preparation.',
                'avatar' => 'images/himanshu-kashyap-co-founder1.png',
                'is_placed' => true,
                'is_featured' => false,
                'status' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['student_name' => $t['student_name']], $t);
        }

        // 7. Gallery Seed
        $galleries = [
            [
                'title' => 'ADWD Full Stack Batch Placement Drive',
                'album' => 'Placement',
                'description' => 'Celebrating high package selection of ADWD full stack web developers in reputed IT MNCs.',
                'alt_text' => 'DigiCoders ADWD Full Stack Batch Placement Celebration in Lucknow',
                'image_path' => 'images/students.png',
                'status' => true,
            ],
            [
                'title' => 'ADCA Live Practical Lab Session',
                'album' => 'Computer Labs',
                'description' => 'Students working on live desktop and office automation software projects with 1-on-1 mentor assistance.',
                'alt_text' => 'High-tech computer lab with students learning ADCA course',
                'image_path' => 'images/cta-student.png',
                'status' => true,
            ],
            [
                'title' => 'DigiCoders Annual 24-Hour Hackathon',
                'album' => 'Events',
                'description' => 'Annual coding sprint where tech students built real-world software products and won cash trophies.',
                'alt_text' => 'DigiCoders Academy 24-Hour Code Hackathon event in Indiranagar Lucknow',
                'image_path' => 'images/hero-bg.png',
                'status' => true,
            ],
            [
                'title' => 'Director Keynote on Software Industry Trends',
                'album' => 'Workshops',
                'description' => 'Inspiring address by Gopal Singh (Director) on modern web frameworks, AI tools, and career roadmaps.',
                'alt_text' => 'Gopal Singh Director Keynote Speech on IT Trends',
                'image_path' => 'images/himanshu-kashyap-co-founder1.png',
                'status' => true,
            ],
            [
                'title' => 'React & Node.js Masterclass Bootcamp',
                'album' => 'Workshops',
                'description' => 'Hands-on weekend bootcamp focused on building scalable REST APIs and modern JavaScript frontend applications.',
                'alt_text' => 'Full stack web development React bootcamp workshop at DigiCoders Academy',
                'image_path' => 'images/gopal-singh-director.png',
                'status' => true,
            ],
            [
                'title' => 'Industrial Visit to TCS Lucknow IT Park',
                'album' => 'Industrial Visits',
                'description' => 'Students visited Tata Consultancy Services campus to learn about corporate IT operations & Agile workflows.',
                'alt_text' => 'DigiCoders Academy students industrial visit to TCS Lucknow',
                'image_path' => 'images/himanshu-kashyap-co-founder.png',
                'status' => true,
            ],
        ];

        foreach ($galleries as $g) {
            Gallery::updateOrCreate(['title' => $g['title']], $g);
        }

        // 8. FAQ Seed
        $faqs = [
            [
                'question' => 'What are the eligibility criteria for joining diploma courses at DigiCoders Academy?',
                'answer' => 'Students from 10th pass, 12th pass, B.Tech, BCA, MCA, BA, B.Com, B.Sc or diploma backgrounds can join our computer & IT diploma programs.',
                'category' => 'Admissions',
                'page_slug' => 'all',
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'question' => 'Is job placement 100% guaranteed for diploma students?',
                'answer' => 'Yes! We provide 100% placement support including weekly mock technical interviews, resume building sessions, and direct recruitment drives with IT companies.',
                'category' => 'Placements',
                'page_slug' => 'all',
                'sort_order' => 2,
                'status' => true,
            ],
            [
                'question' => 'Can I pay course tuition fees in easy monthly installments?',
                'answer' => 'Yes, DigiCoders Academy offers zero-cost flexible monthly fee installment facilities for all 6-month and 1-year diploma programs.',
                'category' => 'Fees & Installments',
                'page_slug' => 'all',
                'sort_order' => 3,
                'status' => true,
            ],
            [
                'question' => 'What is the daily batch timing structure at Lucknow campus?',
                'answer' => 'Multiple flexible batches are conducted between 8:00 AM to 7:00 PM (Morning, Afternoon & Evening sessions available).',
                'category' => 'Courses & Syllabus',
                'page_slug' => 'faq',
                'sort_order' => 4,
                'status' => true,
            ],
            [
                'question' => 'Are DigiCoders certificates recognized for government & corporate jobs?',
                'answer' => 'Yes, DigiCoders Academy certificates are ISO 9001:2015 certified and valid across private MNCs and government job applications.',
                'category' => 'Certificates',
                'page_slug' => 'faq',
                'sort_order' => 5,
                'status' => true,
            ],
            [
                'question' => 'What happens if I miss a live practical lab session?',
                'answer' => '1-on-1 backup classes and mentor assistance are provided so that you never fall behind in any topic.',
                'category' => 'Courses & Syllabus',
                'page_slug' => 'faq',
                'sort_order' => 6,
                'status' => true,
            ],
        ];

        foreach ($faqs as $f) {
            Faq::updateOrCreate(['question' => $f['question']], $f);
        }
    }
}
