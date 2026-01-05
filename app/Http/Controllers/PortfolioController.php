<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $locale = app()->getLocale();
        
        $data = [
            'profile' => $this->getProfileData($locale),
            'skills' => $this->getSkills(),
            'projects' => $this->getProjects($locale),
        ];

        return view('portfolio.index', $data);
    }

    public function showProject($id): View
    {
        $locale = app()->getLocale();
        $projects = $this->getProjects($locale);
        $project = collect($projects)->firstWhere('id', (int)$id);
        
        if (!$project) {
            abort(404);
        }

        return view('portfolio.project', ['project' => $project]);
    }

    private function getProfileData(string $locale): array
    {
        $data = [
            'ar' => [
                'name' => 'صالح عارف التوي',
                'title' => 'Full Stack Developer',
                'subtitle' => 'Flutter • Laravel • API Development',
                'bio' => 'مطور Full Stack متخصص في Flutter و Laravel. خبرة في بناء تطبيقات حديثة مع واجهات Responsive وAnimations سلسة. أطور RESTful APIs آمنة باستخدام Laravel و MySQL، وأدير الحالة بكفاءة باستخدام Cubit و Provider. ملتزم بكتابة Clean Code وفق مبادئ Clean Architecture و MVVM.',
                'location' => 'عدن، اليمن',
                'education' => 'بكالوريوس في نظم المعلومات - السنة الثالثة، جامعة عدن',
                'languages' => 'العربية (اللغة الأم)، الإنجليزية (جيد)',
                'goal' => 'السعي لتطوير تطبيقات احترافية وحديثة تجمع بين واجهات Flutter الجذابة وقوة Laravel في تطوير الـ Backend، مع الالتزام بتقديم كود نظيف وسهل الصيانة.',
            ],
            'en' => [
                'name' => 'Saleh Aref Al-Tawai',
                'title' => 'Full Stack Developer',
                'subtitle' => 'Flutter • Laravel • API Development',
                'bio' => 'Full Stack Developer specialized in Flutter and Laravel. Experienced in building modern apps with Responsive interfaces and smooth Animations. I develop secure RESTful APIs using Laravel and MySQL, and manage state efficiently using Cubit and Provider. Committed to writing Clean Code following Clean Architecture and MVVM principles.',
                'location' => 'Aden, Yemen',
                'education' => 'Bachelor in Information Systems - Third Year, University of Aden',
                'languages' => 'Arabic (Native), English (Good)',
                'goal' => 'Striving to develop professional and modern applications that combine attractive Flutter interfaces with the power of Laravel for Backend development, while delivering clean and maintainable code.',
            ],
        ];

        return array_merge($data[$locale], [
            'email' => 'saleharif733727@gmail.com',
            'phone' => '+967 781976893',
            'age' => '22',
            'github' => 'github.com/saleh',
            'linkedin' => 'linkedin.com/in/saleh',
            'projectsCompleted' => '6',
            'happyClients' => '5+',
        ]);
    }

    private function getSkills(): array
    {
        return [
            [
                'category' => 'Flutter Development',
                'icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z',
                'color' => 'purple',
                'items' => ['Responsive UI Development', 'Smooth Animations', 'Dio for APIs', 'State Management (Bloc, Cubit, Provider)']
            ],
            [
                'category' => 'Laravel Development',
                'icon' => 'M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z',
                'color' => 'blue',
                'items' => ['Secure RESTful APIs', 'JWT & Sanctum Auth', 'MySQL Database', 'Real-time WebSocket']
            ],
            [
                'category' => 'Local Database',
                'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4',
                'color' => 'green',
                'items' => ['SQLite', 'Hive', 'Shared Preferences', 'Flutter Secure Storage']
            ],
            [
                'category' => 'Code Principles',
                'icon' => 'M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5',
                'color' => 'red',
                'items' => ['Clean Code', 'Clean Architecture', 'MVVM Pattern', 'Scalable & Maintainable']
            ],
        ];
    }

    private function getProjects(string $locale): array
    {
        $projects = [
            [
                'id' => 1,
                'title' => $locale == 'ar' ? 'Book App - تطبيق كتب' : 'Book App',
                'description' => $locale == 'ar' 
                    ? 'تطبيق Flutter يعرض بيانات الكتب من Google Books API باستخدام Dio، مع تخزين محلي عبر Hive'
                    : 'Flutter app displaying book data from Google Books API using Dio, with local storage via Hive',
                'full_description' => $locale == 'ar'
                    ? 'تطبيق Flutter يعرض بيانات الكتب من Google Books API باستخدام Dio، مع تخزين محلي عبر Hive. يتميز بتصميم جذاب، وخيارات بحث وتصفية وAnimations سلسة.'
                    : 'Flutter app displaying book data from Google Books API using Dio, with local storage via Hive. Features attractive design, search and filter options, and smooth animations.',
                'image' => asset('images/projects/google_books.png'),
                'screenshots' => [
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٥-٣٥-٩٢٧_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٥-٤٨-٠٤٣_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٥-٥٥-٥٢١_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٥-٥٨-٦٧٩_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٦-٠٤-٢٠٠_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٦-٠٨-٢٩٨_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٦-١٢-٨٣٨_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٦-٢٤-٢٠٥_com.example.book.jpg'),
                    asset('images/projects/book-app/Screenshot_٢٠٢٦-٠١-٠٥-٠١-٠٦-٣٤-١١٩_com.example.book.jpg'),
                ],
                'tags' => ['Flutter', 'Dio', 'Google Books API', 'Hive', 'Cubit', 'MVVM'],
                'type' => 'Mobile App',
            ],
            [
                'id' => 2,
                'title' => $locale == 'ar' ? 'My Wallet - محفظتي وديوني' : 'My Wallet',
                'description' => $locale == 'ar'
                    ? 'تطبيق لإدارة المحافظ المالية، الديون، والمعاملات مع لوحة تحكم مدمجة'
                    : 'App for managing wallets, debts, and transactions with built-in dashboard',
                'full_description' => $locale == 'ar'
                    ? 'تطبيق لإدارة المحافظ المالية، الديون، والمعاملات مع لوحة تحكم مدمجة توفر رؤية لحظية وسجل كامل للمعاملات. يتيح إضافة وربط محافظ وديون متعددة لتتبع مالي واضح، مع دعم تسجيل المستخدمين والمصادقة الآمنة. تم تطويره باستخدام Flutter مع Cubit لإدارة الحالة وShared Preferences للتخزين المحلي، وLaravel RESTful API وMySQL للخلفية، وفق مبادئ Clean Architecture لضمان الأداء العالي وسهولة الصيانة والتوسع المستقبلي.'
                    : 'App for managing wallets, debts, and transactions with built-in dashboard providing real-time insights and complete transaction history. Allows adding and linking multiple wallets and debts for clear financial tracking, with user registration and secure authentication. Built with Flutter using Cubit for state management and Shared Preferences for local storage, Laravel RESTful API and MySQL for backend, following Clean Architecture principles for high performance, maintainability, and future scalability.',
                'image' => asset('images/projects/my_wallet.png'),
                'screenshots' => [
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٢٩-١٢-٥١٤_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٢٩-١٧-٩١٣_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٢٩-٢١-٩٥٢_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٢٩-٢٩-٧٩٧_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٢٩-٥٨-٦٣٨_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٠-٢٦-٠٩٦_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٠-٣٠-١٨٩_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣١-٥٧-٦٠٦_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٣-٢٠-٥٢٢_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٣-٢٣-٧٤٧_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٣-٢٩-١٦٥_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٣-٣٢-٧٧١_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٣-٣٨-١١٥_com.example.wallets.jpg'),
                    asset('images/projects/my-wallet/Screenshot_٢٠٢٦-٠١-٠٣-١٦-٣٣-٤٥-٧٦١_com.example.wallets.jpg'),
                ],
                'tags' => ['Flutter', 'Cubit (Bloc)', 'Shared Preferences', 'Dio', 'Laravel RESTful API', 'MySQL', 'Sanctum', 'Clean Architecture', 'Responsive Design'],
                'type' => 'Full Stack',
            ],
            [
                'id' => 3,
                'title' => $locale == 'ar' ? 'Tawssela Client - توصيلة العميل' : 'Tawssela Client',
                'description' => $locale == 'ar'
                    ? 'تطبيق توصيلة العميل يتيح تصفح القوائم وإنشاء الطلبات بسهولة مع متابعة حالتها لحظيًا'
                    : 'Tawssela client app allows browsing menus and creating orders easily with real-time status tracking',
                'full_description' => $locale == 'ar'
                    ? 'تطبيق توصيلة العميل يتيح تصفح القوائم وإنشاء الطلبات بسهولة مع متابعة حالتها لحظيًا عبر Pusher. يتميز بواجهة مستخدم عصرية وسهلة الاستخدام ومتجاوبة مع جميع الأجهزة، ويعتمد على Flutter مع Cubit لإدارة الحالة وFlutter Secure Storage لحماية التوكنات. صُمم وفق مبادئ Clean Architecture لضمان الأداء العالي وسهولة الصيانة وقابلية التوسع.'
                    : 'Tawssela client app allows browsing menus and creating orders easily with real-time status tracking via Pusher. Features a modern, user-friendly, and responsive UI. Built with Flutter using Cubit for state management and Flutter Secure Storage for token protection. Designed following Clean Architecture principles for high performance, maintainability, and scalability.',
                'image' => asset('images/projects/tawseela.png'),
                'screenshots' => [
                    asset('images/projects/tawssela-client/1.jpg'),
                    asset('images/projects/tawssela-client/2.jpg'),
                    asset('images/projects/tawssela-client/3.jpg'),
                    asset('images/projects/tawssela-client/4.jpg'),
                    asset('images/projects/tawssela-client/5.jpg'),
                    asset('images/projects/tawssela-client/6.jpg'),
                    asset('images/projects/tawssela-client/7.jpg'),
                    asset('images/projects/tawssela-client/8.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٦-٢٦-٥٩-٧٧٥_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٦-٢٧-٠٧-٥٧٤_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-١٧-٠٠-٩٦٨_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-١٧-٠٩-٧٥٥_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-١٧-٢١-٣٠٥_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢١-١٠-٢٢٢_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢١-١٨-٩٨٧_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢١-٣٠-٨٧٩_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢١-٣٥-٨٢٢_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢١-٣٩-٧٧٢_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢١-٥٤-٤٦٤_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢٨-١٩-٩٢٧_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٢٩-٠٧-٠٢٦_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٣٠-٤٤-٩٣٤_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٣٠-٥٥-٢٧٠_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٤-١٧-٣١-٢١-٥٨٤_com.example.tawseela_client.jpg'),
                    asset('images/projects/tawssela-client/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٦-١٩-٠٠١_com.example.tawseela_client.jpg'),
                ],
                'tags' => ['Flutter', 'Cubit (Bloc)', 'Flutter Secure Storage', 'Dio', 'Pusher', 'Laravel API', 'MySQL', 'Sanctum', 'Clean Architecture', 'Responsive Design'],
                'type' => 'Full Stack',
            ],
            [
                'id' => 4,
                'title' => $locale == 'ar' ? 'Tawssela Dashboard - داشبورد توصيلة' : 'Tawssela Dashboard',
                'description' => $locale == 'ar'
                    ? 'تطبيق لوحة التحكم لإدارة الطلبات، العملاء، السائقين، والمطاعم بشكل لحظي'
                    : 'Dashboard app for managing orders, customers, drivers, and restaurants in real-time',
                'full_description' => $locale == 'ar'
                    ? 'تطبيق لوحة التحكم يتيح إدارة الطلبات، العملاء، السائقين، والمطاعم بشكل فوري ولحظي عبر Pusher، مع عرض حالة الطلبات مباشرة دون الحاجة لإعادة تحميل الصفحة. توفر اللوحة واجهة واضحة ومنظمة لمتابعة الطلبات، تحليل الأداء، إدارة الحسابات، والمطاعم بسهولة. كما يدعم التطبيق إدارة المسؤولين والصلاحيات (Role-based Access Control) لضمان التحكم الكامل بالعمليات والصلاحيات داخل النظام. تم تطوير اللوحة باستخدام Flutter مع Cubit لإدارة الحالة، وFlutter Secure Storage لتخزين التوكنات، مع Laravel API وMySQL في الخلفية. صُمم التطبيق وفق مبادئ Clean Architecture لضمان الأداء العالي، سهولة الصيانة، وقابلية التوسع مستقبلاً.'
                    : 'Dashboard app for managing orders, customers, drivers, and restaurants in real-time via Pusher, with live order status display without page reload. Provides a clear and organized interface for tracking orders, analyzing performance, managing accounts, and restaurants easily. Supports admin management and Role-based Access Control (RBAC) for full control over operations and permissions. Built with Flutter using Cubit for state management and Flutter Secure Storage for tokens, with Laravel API and MySQL backend. Designed following Clean Architecture principles for high performance, maintainability, and future scalability.',
                'image' => asset('images/projects/dashboard.jpg'),
                'screenshots' => [
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢١-١٣-١٠-٣١٣_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٥-٥١-٢٧٩_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٥-٥٦-٣٧٠_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٦-٠٢-٥٣١_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٦-٠٦-٣٤٤_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٦-١٢-٤٠١_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٦-٢٥-٢٣٠_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٦-٣٢-٣٩٠_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٤-٢٢-٣٦-٥٠-٠٧٣_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٢٨-٤٢-٢١٨_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٢٨-٥٠-٢٨١_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٢٩-٠٠-٦٨١_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٢٩-٠٣-٩٦٢_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٠-٣١-٦٦٢_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٠-٤٦-٨٤٢_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٠-٥٤-٣٦٥_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٠-٥٨-٥٨٣_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣١-٠٥-٨٨١_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣١-١٧-١٧٦_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣١-٣٥-٣٥٣_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣١-٤٧-٨٩٨_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٦-٥٦-٧٢٧_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٧-٣٤-٠٢٢_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٨-٠٨-٦٩٧_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٣٨-١٤-٠٧١_com.example.dashboard_tawseela.jpg'),
                    asset('images/projects/tawssela-dashboard/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٤٠-١٣-٢٦٤_com.example.dashboard_tawseela.jpg'),
                ],
                'tags' => ['Flutter', 'Cubit (Bloc)', 'Flutter Secure Storage', 'Dio', 'Pusher', 'Laravel API', 'MySQL', 'Sanctum', 'Clean Architecture', 'Responsive Design', 'RBAC'],
                'type' => 'Mobile App',
            ],
            [
                'id' => 5,
                'title' => $locale == 'ar' ? 'Tawssela Driver - توصيلة السائق' : 'Tawssela Driver',
                'description' => $locale == 'ar'
                    ? 'تطبيق السائق لإدارة واستلام الطلبات مع تحديثات لحظية باستخدام Pusher'
                    : 'Driver app for managing and receiving orders with real-time updates using Pusher',
                'full_description' => $locale == 'ar'
                    ? 'تطبيق السائق لإدارة واستلام الطلبات مع تحديثات لحظية باستخدام Pusher. يدعم متابعة حالة الطلبات فورًا ويخزن البيانات محليًا باستخدام SQLite لضمان الأداء السريع حتى عند ضعف الإنترنت. تم تطوير التطبيق باستخدام Flutter مع Cubit لإدارة الحالة وFlutter Secure Storage للتوكنات، وفق مبادئ Clean Architecture لضمان سهولة الصيانة والأداء العالي.'
                    : 'Driver app for managing and receiving orders with real-time updates using Pusher. Supports instant order status tracking and stores data locally using SQLite for fast performance even with weak internet. Built with Flutter using Cubit for state management and Flutter Secure Storage for tokens, following Clean Architecture principles for maintainability and high performance.',
                'image' => asset('images/projects/tawseela_driver.jpg'),
                'screenshots' => [
                    asset('images/projects/tawssela-driver/1.jpg'),
                    asset('images/projects/tawssela-driver/2.jpg'),
                    asset('images/projects/tawssela-driver/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٤٤-٠٥-٨٢٨_com.example.tawseela_driver.jpg'),
                    asset('images/projects/tawssela-driver/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٤٤-١٢-٧٦٧_com.example.tawseela_driver.jpg'),
                    asset('images/projects/tawssela-driver/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٤٤-٢١-٢٣٧_com.example.tawseela_driver.jpg'),
                    asset('images/projects/tawssela-driver/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٤٤-٣٩-٧٢٩_com.example.tawseela_driver.jpg'),
                    asset('images/projects/tawssela-driver/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٤٤-٤٨-٦٦٤_com.example.tawseela_driver.jpg'),
                    asset('images/projects/tawssela-driver/Screenshot_٢٠٢٦-٠١-٠٥-٠٠-٤٤-٥٨-٢٨٠_com.example.tawseela_driver.jpg'),
                ],
                'tags' => ['Flutter', 'Cubit (Bloc)', 'Flutter Secure Storage', 'Dio', 'SQLite', 'Pusher', 'Laravel API', 'MySQL', 'Sanctum', 'Clean Architecture', 'Responsive Design'],
                'type' => 'Mobile App',
            ],
            [
                'id' => 6,
                'title' => $locale == 'ar' ? 'My Store - متجري' : 'My Store',
                'description' => $locale == 'ar'
                    ? 'تطبيق Flutter لإدارة المتجر والمنتجات مع تتبع المخزون وتقارير متقدمة'
                    : 'Flutter app for store and product management with stock tracking and advanced reports',
                'full_description' => $locale == 'ar'
                    ? 'تم تطوير تطبيق متكامل لإدارة المنتجات والمخزون والفواتير، بواجهة حديثة وسهلة الاستخدام. تم بناؤه باستخدام Flutter وCubit لإدارة الحالة، وClean Architecture لتنظيم الكود، وDio للتواصل مع الـAPI. يعتمد الـBackend على Laravel + MySQL + JWT، ويتيح التطبيق إنشاء تقارير PDF لتتبع المبيعات والمخزون. صُمم المشروع بشكل احترافي لضمان أداء عالٍ، سهولة صيانة، وقابلية للتوسع مستقبلًا.'
                    : 'A complete app for managing products, inventory, and invoices with a modern and user-friendly interface. Built with Flutter and Cubit for state management, Clean Architecture for code organization, and Dio for API communication. Backend powered by Laravel + MySQL + JWT. The app supports PDF report generation for tracking sales and inventory. Professionally designed for high performance, maintainability, and future scalability.',
                'image' => asset('images/projects/invairo.jpg'),
                'screenshots' => [
                    asset('images/projects/invairo/1.jpg'),
                    asset('images/projects/invairo/2.jpg'),
                    asset('images/projects/invairo/3.jpg'),
                    asset('images/projects/invairo/4.jpg'),
                    asset('images/projects/invairo/5.jpg'),
                    asset('images/projects/invairo/6.jpg'),
                    asset('images/projects/invairo/7.jpg'),
                    asset('images/projects/invairo/8.jpg'),
                    asset('images/projects/invairo/9.jpg'),
                    asset('images/projects/invairo/10.jpg'),
                    asset('images/projects/invairo/11.jpg'),
                    asset('images/projects/invairo/12.jpg'),
                    asset('images/projects/invairo/13.jpg'),
                    asset('images/projects/invairo/14.jpg'),
                    asset('images/projects/invairo/15.jpg'),
                    asset('images/projects/invairo/16.jpg'),
                    asset('images/projects/invairo/17.jpg'),
                    asset('images/projects/invairo/18.jpg'),
                    asset('images/projects/invairo/19.jpg'),
                    asset('images/projects/invairo/20.jpg'),
                    asset('images/projects/invairo/21.jpg'),
                    asset('images/projects/invairo/22.jpg'),
                    asset('images/projects/invairo/23.jpg'),
                    asset('images/projects/invairo/24.jpg'),
                    asset('images/projects/invairo/25.jpg'),
                    asset('images/projects/invairo/26.jpg'),
                    asset('images/projects/invairo/27.jpg'),
                    asset('images/projects/invairo/28.jpg'),
                    asset('images/projects/invairo/29.jpg'),
                    asset('images/projects/invairo/30.jpg'),
                    asset('images/projects/invairo/31.jpg'),
                    asset('images/projects/invairo/32.jpg'),
                    asset('images/projects/invairo/33.jpg'),
                    asset('images/projects/invairo/34.jpg'),
                    asset('images/projects/invairo/35.jpg'),
                    asset('images/projects/invairo/36.jpg'),
                    asset('images/projects/invairo/37.jpg'),
                ],
                'tags' => ['Flutter', 'Cubit (Bloc)', 'Clean Architecture', 'Dio', 'Laravel API', 'MySQL', 'JWT', 'PDF Generation', 'Flutter Secure Storage', 'Responsive Design'],
                'type' => 'Full Stack',
            ],
        ];

        return $projects;
    }
}
