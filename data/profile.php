<?php
declare(strict_types=1);

/**
 * Profile, Education, Achievements, and Activities Data
 */

$profile = [
    'name' => 'MD. Jakaria Naim',
    'headline' => 'CSE Student | Junior Full-Stack Developer | AI/ML',
    'hero_statement' => 'Building full-stack web applications, database systems, and applied ML tools.',
    'hero_summary' => 'Computer Science & Engineering student at AIUB with hands-on experience in PHP, Python, SQL, and machine learning. Seeking Software, Web, or AI/ML internships.',
    'status' => 'Open to Internship Opportunities',
    'about_paragraphs' => [
        'I am a Computer Science & Engineering undergraduate at American International University-Bangladesh (AIUB), focused on full-stack web development, relational databases, and applied machine learning.',
        'I build practical applications with PHP, Python, FastAPI, PostgreSQL, and MySQL—combining responsive UI, REST APIs, and structured backend logic. Currently seeking an internship in Web, Software, or AI/ML development.'
    ],
    'quick_info' => [
        ['label' => 'University', 'value' => 'AIUB', 'sub' => 'Dhaka, Bangladesh'],
        ['label' => 'Degree', 'value' => 'B.Sc. in CSE', 'sub' => '2023 – Present'],
        ['label' => 'Availability', 'value' => 'Open to Internship', 'sub' => 'Web · Software · AI/ML'],
        ['label' => 'Location', 'value' => 'Dhaka, Bangladesh', 'sub' => 'Remote / On-site'],
    ],
];

$education = [
    [
        'institution' => 'American International University-Bangladesh (AIUB)',
        'degree' => 'B.Sc. in Computer Science and Engineering',
        'period' => '2023 – Present',
        'grade' => 'CGPA: 3.82 / 4.00',
        'is_primary' => true,
        'highlights' => [
            'Coursework in Data Structures, Algorithms, Object-Oriented Programming, Database Management Systems, and Web Technologies.',
            'Recognized on the Dean\'s List Honors across multiple semesters.'
        ],
    ],
    [
        'institution' => 'New Govt. Degree College, Rajshahi',
        'degree' => 'Higher Secondary Certificate (HSC) — Science',
        'period' => 'Completed',
        'grade' => 'GPA: 5.00 / 5.00',
        'is_primary' => false,
        'highlights' => [],
    ],
    [
        'institution' => 'Amena Baki Residential Model School & College',
        'degree' => 'Secondary School Certificate (SSC) — Science',
        'period' => 'Completed',
        'grade' => 'GPA: 5.00 / 5.00',
        'is_primary' => false,
        'highlights' => [],
    ],
];

$achievements = [
    [
        'title' => "Dean's List Honors",
        'organization' => 'American International University-Bangladesh',
        'period' => 'Spring 2023–2024',
        'detail' => 'CGPA: 3.81',
        'type' => 'Academic Honor',
    ],
    [
        'title' => "Dean's List Honors",
        'organization' => 'American International University-Bangladesh',
        'period' => 'Fall 2024–2025',
        'detail' => 'CGPA: 3.90',
        'type' => 'Academic Honor',
    ],
];

$activities = [
    [
        'title' => 'Poster Competition Certificate',
        'organization' => 'American International University-Bangladesh',
        'detail' => '"Discovering Bangladesh Through the Lens of Posters"',
        'type' => 'Campus Activity',
    ],
];

