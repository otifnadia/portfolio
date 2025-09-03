<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Portfolio Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains all the configuration settings for your portfolio.
    | You can easily customize your portfolio by changing these values.
    |
    */

    // Personal Information
    'personal' => [
        'name' => 'Rutuja Wangwad',
        'title' => 'Professional Developer',
        'tagline' => 'Passionate PHP Laravel Developer with extensive experience in building robust web applications',
        'birthday' => '13 April 2001',
        'phone' => '1313131313',
        'city' => 'Pune, Maharashtra',
        'email' => 'rutujawangwad1304@gmail.com',
        'address' => 'Pune, Maharashtra',
    ],

    // About Section
    'about' => [
        'description' => 'Hi, I\'m a passionate PHP Laravel Developer with extensive experience in building robust web applications. I specialize in Laravel, Filament, and database management, crafting efficient, scalable, and user-friendly applications. My expertise lies in developing custom functionalities, integrating complex business logic, and optimizing performance to deliver seamless user experiences.',
        'interests' => [
            'Web Development',
            'App Development',
            'WordPress Developer',
            'Content Creation',
            'Shopify Developer',
            'Photography',
            'Canva Designer',
            'SEO & Performance Optimization',
        ],
    ],

    // Education
    'education' => [
        [
            'degree' => 'Master of Computer Applications - MCA',
            'institution' => 'University',
            'period' => 'January 2024 - Present',
            'description' => 'Relevant Coursework',
            'coursework' => [
                'Distributed Database Systems',
                'Cloud Computing',
            ],
        ],
        [
            'degree' => 'BBA(CA) Bachelor of Business Administration - Computer Application',
            'institution' => 'University',
            'period' => 'July 2019 - May 2022',
            'description' => 'Relevant Coursework',
            'coursework' => [
                'Database Management Systems',
                'Web Development',
            ],
        ],
    ],

    // Online Certifications
    'certifications' => [
        'The Fundamentals of Digital Marketing',
        'React Native: Developing Android and iOS Apps',
    ],

    // Experience
    'experience' => [
        [
            'company' => 'Techliphant Technologies Pvt. Ltd.',
            'position' => 'Full Stack Web Developer',
            'period' => 'Jan 2024 - Present',
            'description' => 'Leading development team in building scalable web applications',
            'responsibilities' => [
                'Developed management systems for School, Dairy, HRM, and Hostel using Laravel, Filament, Livewire, and MySQL.',
                'Optimized development workflows by implementing Git, Docker, and message APIs.',
                'Enhanced system performance and scalability with efficient database structuring and caching techniques.',
            ],
            'technologies' => ['Laravel', 'Filament', 'Livewire', 'MySQL', 'Git', 'Docker'],
        ],
        [
            'company' => 'Grement',
            'position' => 'Web Developer',
            'period' => 'Feb 2023 - Nov 2023',
            'description' => 'Built dynamic websites and delivered complete projects',
            'responsibilities' => [
                'Built dynamic websites using PHP, WordPress, and Bootstrap.',
                'Delivered five complete projects with custom themes and plugins.',
                'Integrated SEO-friendly and responsive design techniques.',
            ],
            'technologies' => ['PHP', 'WordPress', 'Bootstrap', 'SEO'],
        ],
        [
            'company' => 'FourthArc DM Pvt. Ltd.',
            'position' => 'Intern Web Developer',
            'period' => 'Dec 2022 - Feb 2023',
            'description' => 'Created WordPress sites and optimized performance',
            'responsibilities' => [
                'Created WordPress sites with Elementor, focusing on UI/UX and SEO.',
                'Optimized website speed and performance for better user experience.',
            ],
            'technologies' => ['WordPress', 'Elementor', 'UI/UX', 'SEO'],
        ],
    ],

    // Projects
    'projects' => [
        [
            'name' => 'Milk Products Association Management System',
            'description' => 'Comprehensive management system for dairy products association',
            'technologies' => ['Laravel', 'PHP', 'MySQL'],
            'image' => 'milk-products.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Web-App',
        ],
        [
            'name' => 'HRM Platform',
            'description' => 'Human Resource Management platform with advanced features',
            'technologies' => ['Laravel', 'Filament', 'Livewire'],
            'image' => 'hrm-platform.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Web-App',
        ],
        [
            'name' => 'Mobile Vehicle Management App',
            'description' => 'Mobile application for vehicle fleet management',
            'technologies' => ['React Native', 'Node.js', 'MongoDB'],
            'image' => 'vehicle-app.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Project',
        ],
        [
            'name' => 'FancyRe Jewelry Store',
            'description' => 'E-commerce platform for jewelry and accessories',
            'technologies' => ['WordPress', 'WooCommerce', 'PHP'],
            'image' => 'jewelry-store.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Project',
        ],
        [
            'name' => 'Surajya Consultancy – MSME Support & Government Schemes',
            'description' => 'Consultancy website for MSME support services',
            'technologies' => ['WordPress', 'Elementor', 'SEO'],
            'image' => 'consultancy.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Project',
        ],
        [
            'name' => 'MindsCrafts – Creative Handmade Store',
            'description' => 'Online store for handmade and creative products',
            'technologies' => ['Shopify', 'Liquid', 'CSS'],
            'image' => 'handmade-store.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Project',
        ],
        [
            'name' => 'NatureSatva – Organic & Natural Products',
            'description' => 'E-commerce platform for organic and natural products',
            'technologies' => ['WordPress', 'WooCommerce', 'PHP'],
            'image' => 'organic-store.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Project',
        ],
        [
            'name' => 'SleekPace Interiors – Interior Design Studio',
            'description' => 'Portfolio website for interior design services',
            'technologies' => ['WordPress', 'Elementor', 'CSS'],
            'image' => 'interior-design.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Project',
        ],
        [
            'name' => 'Jalaram Delight – Food & Snacks Store',
            'description' => 'Online food and snacks delivery platform',
            'technologies' => ['WordPress', 'WooCommerce', 'PHP'],
            'image' => 'food-store.jpg',
            'link' => '#',
            'github' => '#',
            'category' => 'Project',
        ],
    ],

    // Skills
    'skills' => [
        'languages_frameworks_databases' => [
            'PHP/Laravel' => 95,
            'JavaScript/React' => 85,
            'HTML/CSS' => 90,
            'MySQL' => 88,
            'WordPress' => 92,
            'Shopify' => 80,
        ],
        'tools' => [
            'Git' => 90,
            'Docker' => 75,
            'Figma' => 70,
            'Canva' => 85,
            'Elementor' => 88,
        ],
    ],

    // Social Links
    'social' => [
        'linkedin' => 'https://linkedin.com/in/rutuja-wangwad',
        'github' => 'https://github.com/rutuja-wangwad',
        'twitter' => 'https://twitter.com/rutuja_wangwad',
        'instagram' => 'https://instagram.com/rutuja_wangwad',
        'facebook' => 'https://facebook.com/rutuja.wangwad',
    ],

    // Theme Colors
    'theme' => [
        'primary' => '#667eea',
        'secondary' => '#764ba2',
        'accent' => '#f093fb',
        'text' => '#333333',
        'light' => '#f8f9fa',
        'dark' => '#343a40',
    ],

    // Contact Information
    'contact' => [
        'email' => 'rutujawangwad1304@gmail.com',
        'phone' => '1313131313',
        'address' => 'Pune, Maharashtra',
        'availability' => 'Available for freelance work',
        'response_time' => 'Usually responds within 24 hours',
    ],

    // SEO Settings
    'seo' => [
        'title' => 'Rutuja Wangwad - Professional Developer Portfolio',
        'description' => 'Professional developer portfolio showcasing web development projects, skills, and experience in Laravel, PHP, React, and modern web technologies.',
        'keywords' => 'developer, portfolio, web development, Laravel, PHP, React, JavaScript, full-stack, Rutuja Wangwad',
        'author' => 'Rutuja Wangwad',
        'og_image' => 'rutuja-portfolio-og.jpg',
    ],

    // Resume
    'resume' => [
        'download_link' => '#',
        'file_name' => 'Rutuja_Wangwad_Resume.pdf',
        'description' => 'Download my complete resume to learn more about my experience and skills',
    ],
];
