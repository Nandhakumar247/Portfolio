<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    /**
     * Render the developer portfolio page populated from resume data.
     */
    public function __invoke(): View
    {
        return view('portfolio', [
            'profile' => $this->profile(),
            'stats' => $this->stats(),
            'pillars' => $this->pillars(),
            'skillGroups' => $this->skillGroups(),
            'experiences' => $this->experiences(),
            'projects' => $this->projects(),
            'education' => $this->education(),
            'languages' => $this->languages(),
        ]);
    }

    /**
     * @return array{
     *     name: string,
     *     initials: string,
     *     role: string,
     *     tagline: string,
     *     summary: string,
     *     email: string,
     *     phone: string,
     *     phoneHref: string,
     *     linkedin: string,
     *     linkedinLabel: string,
     *     github: ?string,
     *     location: string,
     *     locationShort: string,
     *     availability: string
     * }
     */
    private function profile(): array
    {
        return [
            'name' => 'Nandhakumar Ganapathy',
            'initials' => 'NG',
            'role' => 'Laravel Developer',
            'tagline' => 'Building scalable Laravel backends, RESTful APIs, React interfaces, and reliable AWS email systems.',
            'summary' => 'Laravel Developer with 3+ years of experience developing scalable web applications using Laravel, PHP, MySQL, JavaScript, and React.js. Experienced in designing RESTful APIs, optimizing databases, integrating AWS SES & SNS email services, and building modern web applications. Hands-on experience with AI-powered development tools including ChatGPT, Claude, DeepSeek, GitHub Copilot, and Antigravity AI for code generation, debugging, documentation, and productivity enhancement. Worked on HRMS, PAN Services, FASTag, AI-integrated applications, and cloud-based email notification systems.',
            'email' => 'nandy.g0306@gmail.com',
            'phone' => '+91 6379733386',
            'phoneHref' => '+916379733386',
            'linkedin' => 'https://www.linkedin.com/in/nandyg03',
            'linkedinLabel' => 'linkedin.com/in/nandyg03',
            // Add your GitHub profile URL here (e.g. 'https://github.com/your-username') to display it across the site.
            'github' => null,
            'location' => 'Salem, Tamil Nadu - 636501',
            'locationShort' => 'Salem, Tamil Nadu',
            'availability' => 'Open to Laravel & Full-Stack Opportunities',
        ];
    }

    /**
     * @return list<array{value: string, label: string, detail: string}>
     */
    private function stats(): array
    {
        return [
            [
                'value' => '3+ Yrs',
                'label' => 'Experience',
                'detail' => 'Since May 2023 (incl. internship)',
            ],
            [
                'value' => 'v8 – v13',
                'label' => 'Laravel Stack',
                'detail' => 'Legacy migration to modern apps',
            ],
            [
                'value' => '5',
                'label' => 'Key Systems',
                'detail' => 'HRMS, FASTag, PAN, SES/SNS & Flutter',
            ],
            [
                'value' => '2',
                'label' => 'Languages',
                'detail' => 'Tamil & English',
            ],
        ];
    }

    /**
     * @return list<array{icon: string, title: string, description: string}>
     */
    private function pillars(): array
    {
        return [
            [
                'icon' => 'api',
                'title' => 'Backend & API Engineering',
                'description' => 'Clean Laravel MVC architecture, secure RESTful APIs, RBAC, audit logging, and tuned MySQL schemas built for scale.',
            ],
            [
                'icon' => 'cloud',
                'title' => 'Cloud Messaging & Reliability',
                'description' => 'Production AWS SES & SNS pipelines handling transactional mail, webhook event tracking, suppression lists, and deliverability.',
            ],
            [
                'icon' => 'spark',
                'title' => 'Modern & AI-Assisted Delivery',
                'description' => 'React.js, Tailwind CSS, Flutter, and Python/Streamlit integrations accelerated by modern AI coding workflows.',
            ],
        ];
    }

    /**
     * @return list<array{id: string, title: string, category: string, description: string, items: list<string>}>
     */
    private function skillGroups(): array
    {
        return [
            [
                'id' => 'backend',
                'title' => 'Backend & Frameworks',
                'category' => 'backend',
                'description' => 'Server-side engineering, API design, and application architecture.',
                'items' => ['PHP', 'Laravel (v8–12)', 'RESTful APIs', 'Python', 'C (Basic)'],
            ],
            [
                'id' => 'database',
                'title' => 'Database',
                'category' => 'backend',
                'description' => 'Relational modeling and performance tuning for high-volume workflows.',
                'items' => ['MySQL', 'Database Design', 'Query Optimization'],
            ],
            [
                'id' => 'frontend',
                'title' => 'Frontend & Mobile',
                'category' => 'frontend',
                'description' => 'Responsive web interfaces and cross-platform mobile apps.',
                'items' => ['HTML', 'CSS', 'JavaScript', 'React.js', 'Tailwind CSS', 'Flutter'],
            ],
            [
                'id' => 'cloud',
                'title' => 'Cloud & Messaging',
                'category' => 'cloud',
                'description' => 'Transactional email delivery, webhooks, and event observability.',
                'items' => ['AWS SES', 'AWS SNS'],
            ],
            [
                'id' => 'tools',
                'title' => 'Tools & Environment',
                'category' => 'cloud',
                'description' => 'API verification, version control, and daily development environment.',
                'items' => ['Postman', 'Git', 'GitHub', 'Linux (Ubuntu)'],
            ],
            [
                'id' => 'ai',
                'title' => 'AI Development Tools',
                'category' => 'ai',
                'description' => 'Leveraged for code generation, debugging, docs, and faster delivery.',
                'items' => ['ChatGPT', 'GitHub Copilot', 'Claude', 'DeepSeek', 'Antigravity AI', 'Codex'],
            ],
        ];
    }

    /**
     * @return list<array{
     *     role: string,
     *     company: string,
     *     location: string,
     *     period: string,
     *     current: bool,
     *     type: string,
     *     highlights: list<string>,
     *     tags: list<string>
     * }>
     */
    private function experiences(): array
    {
        return [
            [
                'role' => 'Developer',
                'company' => 'Fairlands Technology Services Private Limited',
                'location' => 'Salem',
                'period' => 'Aug 2023 – Present',
                'current' => true,
                'type' => 'Full-time',
                'highlights' => [
                    'Developed and maintained Laravel-based web applications with responsive user interfaces using Tailwind CSS.',
                    'Designed and implemented RESTful APIs for seamless front-end and back-end integration.',
                    'Optimized MySQL database structures and queries to improve application performance and scalability.',
                    'Migrated legacy systems to Laravel, reducing technical debt and improving maintainability.',
                    'Integrated Python and Streamlit with Laravel to build real-time, AI-powered dashboards and applications.',
                    'Developed HRMS modules including Employee Management, Leave Management, Attendance, Payroll, and Role-Based Access Control.',
                    'Developed and deployed PAN Service Management and FASTag applications with secure APIs and optimized backend workflows.',
                    'Developed a cross-platform Flutter application integrated with RESTful APIs using reusable UI components and state management.',
                    'Built dynamic frontend modules using JavaScript and React.js, integrating reusable components with Laravel REST APIs.',
                    'Developed an email communication system using AWS Simple Email Service (SES) for transactional and bulk email delivery.',
                    'Integrated AWS Simple Notification Service (SNS) webhooks to process email Delivery, Bounce, Complaint, Open, Click, and Reject events.',
                    'Implemented suppression handling, email event logging, and monitoring to improve email deliverability and system reliability.',
                    'Designed backend workflows and REST APIs for email notification processing and audit logging using Laravel.',
                    'Utilized AI-assisted development tools such as ChatGPT, Claude, DeepSeek, GitHub Copilot, Antigravity AI, and Codex to accelerate development, debugging, and documentation.',
                ],
                'tags' => ['Laravel', 'MySQL', 'React.js', 'Tailwind CSS', 'AWS SES & SNS', 'Flutter', 'Python / Streamlit'],
            ],
            [
                'role' => 'Internship',
                'company' => 'Fairlands Technology Services Private Limited',
                'location' => 'Salem',
                'period' => 'May 2023 – Aug 2023',
                'current' => false,
                'type' => 'Internship',
                'highlights' => [
                    'Gained hands-on experience with Laravel 8, focusing on MVC architecture development.',
                    'Learned and implemented Tailwind CSS for building responsive user interfaces.',
                    'Worked in a LAMP stack environment, understanding full-stack application flow.',
                    'Collaborated with senior developers to understand real-time development workflows and best practices.',
                ],
                'tags' => ['Laravel 8', 'MVC', 'Tailwind CSS', 'LAMP Stack'],
            ],
        ];
    }

    /**
     * @return list<array{
     *     id: string,
     *     number: string,
     *     title: string,
     *     subtitle: string,
     *     category: string,
     *     filters: list<string>,
     *     summary: string,
     *     stack: list<string>,
     *     highlights: list<string>,
     *     accent: string,
     *     hasFlowDiagram?: bool
     * }>
     */
    private function projects(): array
    {
        return [
            [
                'id' => 'hrms',
                'number' => '01',
                'title' => 'HR Management Application',
                'subtitle' => 'Laravel + React Full-Stack Platform',
                'category' => 'Enterprise Web App',
                'filters' => ['laravel', 'react', 'apis'],
                'summary' => 'End-to-end HRMS suite covering Employee, Leave, Attendance, and Payroll modules with RBAC, audit logging, and tuned MySQL queries for large-scale records.',
                'stack' => ['Laravel', 'React.js', 'MySQL', 'REST APIs', 'RBAC'],
                'highlights' => [
                    'Developed modules for Employee Management, Leave Management, Attendance Management, and Payroll.',
                    'Built RESTful APIs using Laravel for secure backend processing.',
                    'Developed responsive React.js user interfaces and integrated them with backend services.',
                    'Implemented CRUD operations, validation, role-based access control, and audit logging.',
                    'Optimized database queries and API performance for large-scale employee records.',
                    'Participated in system design, testing, deployment, and maintenance activities.',
                ],
                'accent' => 'rose',
            ],
            [
                'id' => 'ses-sns',
                'number' => '02',
                'title' => 'AWS SES & SNS Email Notification System',
                'subtitle' => 'Event-Driven Cloud Messaging Pipeline',
                'category' => 'Cloud & Backend',
                'filters' => ['laravel', 'aws', 'apis'],
                'summary' => 'Transactional and bulk email platform processing Delivery, Bounce, Complaint, Open, Click, and Reject webhooks with suppression handling and analytics.',
                'stack' => ['Laravel', 'AWS SES', 'AWS SNS', 'Webhooks', 'MySQL'],
                'highlights' => [
                    'Designed and implemented an email notification system using AWS SES and SNS with Laravel.',
                    'Integrated AWS SNS webhooks to process email Delivery, Bounce, Complaint, Open, Click, and Reject events.',
                    'Developed APIs for email subscription, unsubscribe, suppression handling, and email verification workflows.',
                    'Configured SES Configuration Sets and Message Tags for email tracking and analytics.',
                    'Improved application usability through interactive dashboards and AI-assisted features.',
                ],
                'accent' => 'amber',
                'hasFlowDiagram' => true,
            ],
            [
                'id' => 'fastag',
                'number' => '03',
                'title' => 'FASTag Management Applications & APIs',
                'subtitle' => 'Vehicle & Real-Time Transaction Processing',
                'category' => 'FinTech API Integration',
                'filters' => ['laravel', 'apis'],
                'summary' => 'Integrated FASTag service APIs for vehicle onboarding and real-time transaction tracking with secure auth, strict validation, and Postman-verified performance.',
                'stack' => ['Laravel', 'REST APIs', 'MySQL', 'Postman'],
                'highlights' => [
                    'Integrated FASTag service APIs using Laravel for vehicle and transaction management.',
                    'Implemented secure API authentication, request validation, and error handling mechanisms.',
                    'Developed backend modules for real-time FASTag transaction processing and status tracking.',
                    'Conducted API testing and performance optimization using Postman.',
                    'Collaborated with cross-functional teams to ensure reliable API integration and deployment.',
                ],
                'accent' => 'sky',
            ],
            [
                'id' => 'pan',
                'number' => '04',
                'title' => 'PAN Management Application',
                'subtitle' => 'Customer Registration & Document Workflows',
                'category' => 'Service Workflow Platform',
                'filters' => ['laravel', 'apis'],
                'summary' => 'Secure Laravel REST APIs powering PAN application processing, status tracking, customer registration, and document management.',
                'stack' => ['Laravel', 'REST APIs', 'MySQL', 'Postman'],
                'highlights' => [
                    'Developed Laravel-based REST APIs for PAN application processing and status tracking.',
                    'Designed and implemented secure workflows for customer registration and document management.',
                    'Performed API testing, validation, and debugging using Postman.',
                    'Optimized database queries and backend processes to improve system performance and reliability.',
                ],
                'accent' => 'emerald',
            ],
            [
                'id' => 'flutter',
                'number' => '05',
                'title' => 'Flutter Mobile Application',
                'subtitle' => 'Cross-Platform API-Connected App',
                'category' => 'Mobile App',
                'filters' => ['flutter', 'apis'],
                'summary' => 'Cross-platform mobile application built with reusable Flutter UI components, structured state management, and optimized REST API synchronization.',
                'stack' => ['Flutter', 'REST APIs', 'State Management'],
                'highlights' => [
                    'Developed a cross-platform mobile application using Flutter and REST APIs.',
                    'Integrated backend services for real-time data retrieval and submission.',
                    'Implemented reusable UI components and state management for scalable development.',
                    'Enhanced application performance through optimized API calls and efficient data handling.',
                    'Collaborated with backend teams to ensure seamless frontend-backend integration.',
                ],
                'accent' => 'indigo',
            ],
        ];
    }

    /**
     * @return list<array{degree: string, institution: string, location: string, year: string, score: string}>
     */
    private function education(): array
    {
        return [
            [
                'degree' => 'Bachelor of Engineering (Computer Science and Engineering)',
                'institution' => 'Knowledge Institute of Technology',
                'location' => 'Salem',
                'year' => '2023',
                'score' => 'CGPA: 7.95',
            ],
            [
                'degree' => '12th Grade (Higher Secondary)',
                'institution' => 'Mahendra Matriculation Higher Secondary School',
                'location' => 'Namakkal',
                'year' => '2019',
                'score' => '68%',
            ],
            [
                'degree' => '10th Grade (SSLC)',
                'institution' => 'Govt. Boys Higher Secondary School',
                'location' => 'Namakkal',
                'year' => '2017',
                'score' => '86%',
            ],
        ];
    }

    /**
     * @return list<array{name: string, note: string}>
     */
    private function languages(): array
    {
        return [
            ['name' => 'Tamil', 'note' => 'Native'],
            ['name' => 'English', 'note' => 'Professional'],
        ];
    }
}
