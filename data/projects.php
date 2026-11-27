<?php
declare(strict_types=1);

/**
 * Structured Projects & Selected Repositories Data
 *
 * Adding a new project only requires adding an entry to $projects.
 * Featured projects ($project['featured'] === true) appear in the Featured Projects section.
 */

$projects = [
    [
        'id' => 'nityobazar',
        'featured' => true,
        'title' => 'NityoBazar',
        'subtitle' => 'E-commerce Web Application',
        'category' => 'Full-Stack Web',
        'description' => 'Database-driven e-commerce web app built with PHP, PostgreSQL, and Supabase featuring product catalog, promotional deals, session auth, order tracking, and invoices.',
        'technologies' => ['PHP', 'PostgreSQL', 'Supabase', 'HTML', 'CSS', 'JavaScript'],
        'features' => [
            'Product browsing, category management, and promotional deals',
            'Customer authentication, session management, and profile updates',
            'PostgreSQL-backed order tracking and invoice generation',
        ],
        'image' => '/assets/images/projects/nityobazar.jpg',
        'image_alt' => 'NityoBazar organic food e-commerce web application storefront',
        'github' => 'https://github.com/md-jakaria-naim', // Replace with exact repo URL if separate
        'demo' => '',
        'case_study' => [
            'overview' => 'Full-stack e-commerce web application handling product discovery, customer accounts, checkout, and order invoicing.',
            'problem' => 'Needed a structured storefront with category management, promotional pricing, session auth, and persistent order records.',
            'solution' => 'Built a modular PHP application backed by PostgreSQL on Supabase for catalog, authentication, and invoice workflows.',
            'architecture' => 'Server-side PHP handles routing, session state, validation, and parameterized PostgreSQL queries with an HTML5/CSS3/JS frontend.',
            'challenges' => 'Designing normalized relational tables for products, promotions, orders, and invoices while keeping session cart state consistent.',
        ],
    ],
    [
        'id' => 'cricketiq',
        'featured' => true,
        'title' => 'CricketIQ',
        'subtitle' => 'Batter Runs Predictor & Matchup Analyzer',
        'category' => 'AI / ML + Full-Stack',
        'description' => 'ML cricket analytics app predicting expected batter runs (Random Forest) and half-century probability (XGBoost) via a FastAPI service and PHP/MySQL web interface.',
        'technologies' => ['Python', 'Scikit-learn', 'XGBoost', 'FastAPI', 'PHP', 'MySQL'],
        'features' => [
            'Expected runs (Random Forest) and 50+ probability (XGBoost)',
            'Feature engineering: player form, venue, opponent, batter-bowler matchups',
            'FastAPI REST inference backend integrated with PHP and MySQL',
        ],
        'image' => '/assets/images/projects/cricketIQ.png',
        'image_alt' => 'CricketIQ machine learning pipeline and dashboard preview',
        'github' => 'https://github.com/md-jakaria-naim',
        'demo' => '',
        'case_study' => [
            'overview' => 'End-to-end ML and web application combining historical cricket data, FastAPI inference, and a PHP/MySQL interface.',
            'problem' => 'Standard scorecards do not quantify batter performance across specific bowling matchups, venues, and recent form.',
            'solution' => 'Trained Random Forest and XGBoost models on historical match data, exposed via FastAPI REST endpoints to a web UI.',
            'architecture' => 'Scikit-learn/XGBoost model pipeline served by FastAPI over REST, consumed by a PHP and MySQL web frontend.',
            'challenges' => 'Preventing data leakage during matchup feature engineering and keeping inference latency low.',
        ],
    ],
    [
        'id' => 'vitaguard-lite',
        'featured' => true,
        'title' => 'VitaGuard Lite',
        'subtitle' => 'Healthcare Management System',
        'category' => 'Database-Driven Web',
        'description' => 'Role-based healthcare management web app built with PHP, MySQL, and AJAX/JSON featuring session authentication and server-side validation.',
        'technologies' => ['PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript', 'AJAX', 'JSON'],
        'features' => [
            'Role-specific dashboards with session-based access control',
            'Server-side validation and MySQL persistence',
            'Asynchronous AJAX & JSON endpoints for dynamic UI updates',
        ],
        'image' => '/assets/images/projects/vitaguard.png',
        'image_alt' => 'VitaGuard Lite healthcare management system preview',
        'github' => 'https://github.com/md-jakaria-naim',
        'demo' => '',
        'case_study' => [
            'overview' => 'Web-based healthcare portal with role-gated dashboards and MySQL data persistence.',
            'problem' => 'Clinic workflows require strict role separation, server-side input validation, and responsive record updates.',
            'solution' => 'Implemented session-authenticated PHP dashboards with MySQL and AJAX/JSON endpoints.',
            'architecture' => 'PHP handles auth, role authorization, and MySQL queries; JavaScript handles async AJAX/JSON requests.',
            'challenges' => 'Enforcing consistent session and role authorization across both page routes and AJAX endpoints.',
        ],
    ],
    [
        'id' => 'ai-chatbot',
        'featured' => false,
        'title' => 'AI Chatbot',
        'subtitle' => 'Conversational Web Assistant',
        'category' => 'AI / Web API',
        'description' => 'Web-based chatbot connecting a Python Flask REST API backend to an asynchronous HTML/CSS/JavaScript chat UI.',
        'technologies' => ['Python', 'Flask', 'REST APIs', 'HTML', 'CSS', 'JavaScript'],
        'features' => [
            'Flask REST API for prompt handling',
            'Async JavaScript chat interface',
        ],
        'image' => '',
        'image_alt' => 'AI Chatbot application',
        'github' => 'https://github.com/md-jakaria-naim',
        'demo' => '',
        'case_study' => [
            'overview' => 'Lightweight conversational web app built with Python Flask and vanilla JavaScript.',
            'problem' => 'Needed a responsive browser chat client backed by a clean REST API.',
            'solution' => 'Built a Flask JSON endpoint paired with an async JavaScript chat UI.',
            'architecture' => 'Python Flask REST API serving JSON to an HTML/CSS/JS frontend.',
            'challenges' => 'Managing async request states and error handling in the browser.',
        ],
    ],
    [
        'id' => 'restaurant-management-system',
        'featured' => false,
        'title' => 'Restaurant Management System',
        'subtitle' => 'Desktop Management Application',
        'category' => 'Desktop / OOP',
        'description' => 'C# Windows Forms desktop app using OOP principles for menu, order, and billing management.',
        'technologies' => ['C#', 'Windows Forms', 'OOP'],
        'features' => [
            'OOP domain models for menu items and orders',
            'Windows Forms UI for billing and order tracking',
        ],
        'image' => '',
        'image_alt' => 'Restaurant Management System',
        'github' => 'https://github.com/md-jakaria-naim',
        'demo' => '',
        'case_study' => [
            'overview' => 'C# Windows Forms desktop app for restaurant order and billing workflows.',
            'problem' => 'Handling menu items, customer orders, and bill calculation in a desktop interface.',
            'solution' => 'Structured modular C# OOP classes integrated with Windows Forms.',
            'architecture' => 'Event-driven Windows Forms UI backed by object-oriented C# logic.',
            'challenges' => 'Separating UI event handlers from order calculation logic.',
        ],
    ],
    [
        'id' => 'pharmacy-management-system',
        'featured' => false,
        'title' => 'Pharmacy Management System',
        'subtitle' => 'Object-Oriented Software Project',
        'category' => 'Software / OOP',
        'description' => 'Java OOP application for medicine inventory tracking, stock updates, and sales management.',
        'technologies' => ['Java', 'OOP'],
        'features' => [
            'Encapsulated Java models for medicines and transactions',
            'Inventory and sales workflow management',
        ],
        'image' => '',
        'image_alt' => 'Pharmacy Management System',
        'github' => 'https://github.com/md-jakaria-naim',
        'demo' => '',
        'case_study' => [
            'overview' => 'Java application applying OOP principles to pharmacy inventory and sales.',
            'problem' => 'Tracking medicine stock and sales records with clean object-oriented structure.',
            'solution' => 'Built modular Java classes using encapsulation and inheritance.',
            'architecture' => 'Object-oriented Java application.',
            'challenges' => 'Designing clean class responsibilities for stock and transaction updates.',
        ],
    ],
];

/**
 * Selected repositories shown in the GitHub section.
 * Maintained in PHP data without fabricated star/commit counts.
 */
$selectedRepositories = [
    [
        'name' => 'NityoBazar',
        'description' => 'Full-stack e-commerce web application with PHP, PostgreSQL, Supabase, auth, order tracking, and invoicing.',
        'technologies' => ['PHP', 'PostgreSQL', 'Supabase', 'JavaScript'],
        'url' => 'https://github.com/md-jakaria-naim',
    ],
    [
        'name' => 'CricketIQ',
        'description' => 'Batter runs & half-century predictor using Random Forest, XGBoost, FastAPI, PHP, and MySQL.',
        'technologies' => ['Python', 'Scikit-learn', 'XGBoost', 'FastAPI'],
        'url' => 'https://github.com/md-jakaria-naim',
    ],
    [
        'name' => 'VitaGuard-Lite',
        'description' => 'Role-based healthcare management system with PHP, MySQL, session auth, and AJAX/JSON workflows.',
        'technologies' => ['PHP', 'MySQL', 'AJAX', 'JSON'],
        'url' => 'https://github.com/md-jakaria-naim',
    ],
    [
        'name' => 'AI-Chatbot',
        'description' => 'Conversational web assistant built with Python, Flask, REST APIs, and JavaScript.',
        'technologies' => ['Python', 'Flask', 'REST APIs', 'JavaScript'],
        'url' => 'https://github.com/md-jakaria-naim',
    ],
];

/**
 * Helper to find a project by ID.
 */
function find_project_by_id(array $projects, string $id): ?array
{
    foreach ($projects as $project) {
        if ($project['id'] === $id) {
            return $project;
        }
    }
    return null;
}

