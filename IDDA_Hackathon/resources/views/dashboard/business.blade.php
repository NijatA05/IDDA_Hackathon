@extends('layouts.dashboard')

@section('title', 'Business Account')

@php
    $userEmail = session('user_email', 'user@example.com');
    $username = explode('@', $userEmail)[0];
    $userInitials = strtoupper(substr($username, 0, 2));

    // Overview Tab Data
    $topProducts = [
        ['id' => '01', 'name' => 'Home Decor Range', 'popularity' => 85, 'sales' => '45%', 'color' => 'bg-cyan-400'],
        [
            'id' => '02',
            'name' => 'Disney Princess Pink Ring 18',
            'popularity' => 70,
            'sales' => '29%',
            'color' => 'bg-green-400',
        ],
        [
            'id' => '03',
            'name' => 'Bathroom Essentials',
            'popularity' => 55,
            'sales' => '18%',
            'color' => 'bg-purple-400',
        ],
        [
            'id' => '04',
            'name' => 'Apple Smartwatches',
            'popularity' => 40,
            'sales' => '25%',
            'color' => 'bg-orange-400',
        ],
    ];

    // Function to calculate company success rating
    function calculateSuccessRating($company)
    {
        $score = 0;
        $maxScore = 100;

        // Amount score (40 points max)
        $amountStr = preg_replace('/[^0-9.]/', '', $company['amount'] ?? '0');
        $amount = floatval($amountStr);
        if ($amount >= 500000) {
            $score += 40; // Excellent
        } elseif ($amount >= 350000) {
            $score += 30; // Very Good
        } elseif ($amount >= 200000) {
            $score += 20; // Good
        } elseif ($amount >= 100000) {
            $score += 10; // Average
        }

        // Projects score (25 points max)
        $projectsStr = preg_replace('/[^0-9]/', '', $company['projects'] ?? '0');
        $projects = intval($projectsStr);
        if ($projects >= 15) {
            $score += 25; // Excellent
        } elseif ($projects >= 10) {
            $score += 20; // Very Good
        } elseif ($projects >= 7) {
            $score += 15; // Good
        } elseif ($projects >= 5) {
            $score += 10; // Average
        } else {
            $score += 5; // Below Average
        }

        // Employee count score (15 points max)
        $employees = $company['employees'] ?? '';
        if (strpos($employees, '1000') !== false || strpos($employees, '5000') !== false) {
            $score += 15; // Large company
        } elseif (strpos($employees, '500') !== false || strpos($employees, '300') !== false) {
            $score += 12; // Medium-Large
        } elseif (strpos($employees, '200') !== false || strpos($employees, '100') !== false) {
            $score += 8; // Medium
        } elseif (strpos($employees, '50') !== false || strpos($employees, '80') !== false) {
            $score += 5; // Small-Medium
        }

        // Founded/Age score (10 points max)
        $founded = intval($company['founded'] ?? date('Y'));
        $yearsActive = date('Y') - $founded;
        if ($yearsActive >= 8) {
            $score += 10; // Very Established
        } elseif ($yearsActive >= 5) {
            $score += 8; // Established
        } elseif ($yearsActive >= 3) {
            $score += 5; // Growing
        } else {
            $score += 2; // New
        }

        // Status score (10 points max)
        if (($company['status'] ?? '') === 'Active') {
            $score += 10;
        }

        // Determine rating
        if ($score >= 85) {
            return [
                'rating' => 'Excellent',
                'level' => 'high',
                'color' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                'icon' => '⭐⭐⭐',
            ];
        } elseif ($score >= 70) {
            return [
                'rating' => 'Very Good',
                'level' => 'high',
                'color' => 'bg-green-500/20 text-green-400 border-green-500/30',
                'icon' => '⭐⭐',
            ];
        } elseif ($score >= 55) {
            return [
                'rating' => 'Good',
                'level' => 'medium',
                'color' => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                'icon' => '⭐',
            ];
        } elseif ($score >= 40) {
            return [
                'rating' => 'Average',
                'level' => 'medium',
                'color' => 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
                'icon' => '○',
            ];
        } else {
            return [
                'rating' => 'Growing',
                'level' => 'low',
                'color' => 'bg-orange-500/20 text-orange-400 border-orange-500/30',
                'icon' => '○',
            ];
        }
    }

    // B2B Tab Data - Now loaded from JSON storage via controller
    // $b2bCompanies is passed from DashboardController
    if (!isset($b2bCompanies)) {
        $b2bCompanies = [];
    }



    // Order Tab Data - Now loaded from JSON storage via controller
    if (!isset($orders)) {
        $orders = [];
    }



    // Products Tab Data - Now loaded from JSON storage via controller
    if (!isset($products)) {
        $products = [];
    }

    /*
    $products = [
        [
            'name' => 'Enterprise Software License',
            'category' => 'Software',
            'price' => '$12,500',
            'stock' => 45,
            'status' => 'Active',
            'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
            'sales' => 128,
        ],
        [
            'name' => 'Cloud Infrastructure Package',
            'category' => 'Cloud Services',
            'price' => '$8,900',
            'stock' => 23,
            'status' => 'Active',
            'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
            'sales' => 89,
        ],
        [
            'name' => 'API Integration Service',
            'category' => 'Services',
            'price' => '$3,200',
            'stock' => 12,
            'status' => 'Low Stock',
            'statusColor' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
            'sales' => 156,
        ],
        [
            'name' => 'Business Analytics Tool',
            'category' => 'Software',
            'price' => '$5,750',
            'stock' => 0,
            'status' => 'Out of Stock',
            'statusColor' => 'bg-red-500/20 text-red-400 border border-red-500/30',
            'sales' => 203,
        ],
        [
            'name' => 'Marketing Automation Suite',
            'category' => 'Software',
            'price' => '$9,300',
            'stock' => 67,
            'status' => 'Active',
            'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
            'sales' => 94,
        ],
        [
            'name' => 'Security Compliance Package',
            'category' => 'Services',
            'price' => '$6,500',
            'stock' => 8,
            'status' => 'Low Stock',
            'statusColor' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
            'sales' => 72,
        ],
    ];
    */

    // Sales Report Tab Data
    $topPerforming = [
        [
            'product' => 'Enterprise Software License',
            'category' => 'Software',
            'sales' => 128,
            'revenue' => '$1,600,000',
            'growth' => '+24.5%',
            'growthColor' => 'text-green-500',
        ],
        [
            'product' => 'Cloud Infrastructure Package',
            'category' => 'Cloud Services',
            'sales' => 89,
            'revenue' => '$792,100',
            'growth' => '+18.2%',
            'growthColor' => 'text-green-500',
        ],
        [
            'product' => 'Business Analytics Tool',
            'category' => 'Software',
            'sales' => 203,
            'revenue' => '$1,167,250',
            'growth' => '+15.8%',
            'growthColor' => 'text-green-500',
        ],
        [
            'product' => 'Marketing Automation Suite',
            'category' => 'Software',
            'sales' => 94,
            'revenue' => '$874,200',
            'growth' => '+12.3%',
            'growthColor' => 'text-green-500',
        ],
    ];

    // Messages Tab Data
    $conversations = [
        [
            'id' => 1,
            'name' => 'TechCorp Solutions',
            'message' => 'Looking forward to our next meeting.',
            'time' => '10:32 AM',
            'unread' => 3,
            'status' => 'Client',
            'statusColor' => 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
        ],
        [
            'id' => 2,
            'name' => 'Global Industries',
            'message' => 'Thanks for the update on the project.',
            'time' => 'Yesterday',
            'unread' => 1,
            'status' => 'Partner',
            'statusColor' => 'bg-purple-500/20 text-purple-400 border border-purple-500/30',
        ],
        [
            'id' => 3,
            'name' => 'Innovation Labs',
            'message' => 'We have completed a ready for next round.',
            'time' => 'Nov 17',
            'unread' => 0,
            'status' => 'Vendor',
            'statusColor' => 'bg-orange-500/20 text-orange-400 border border-orange-500/30',
        ],
        [
            'id' => 4,
            'name' => 'Metro Supplies Co.',
            'message' => 'Can you send the RFP for your finisher.',
            'time' => 'Nov 15',
            'unread' => 0,
            'status' => 'Supplier',
            'statusColor' => 'bg-teal-500/20 text-teal-400 border border-teal-500/30',
        ],
        [
            'id' => 5,
            'name' => 'Digital Dynamics',
            'message' => 'We just got in discuss a partnership.',
            'time' => 'Nov 11',
            'unread' => 1,
            'status' => 'Client',
            'statusColor' => 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
        ],
    ];

    // Messages for each conversation
    $allChatMessages = [
        1 => [
            // TechCorp Solutions
            [
                'id' => 1,
                'sender' => 'TechCorp Solutions',
                'message' => 'Hi there! We would like discuss the AI digital finisher.',
                'time' => '10:28 AM',
                'isMe' => false,
            ],
            [
                'id' => 2,
                'sender' => 'Me',
                'message' => 'Hello! Thursday at 2 PM works well with me. Should we do a video call?',
                'time' => '10:30 AM',
                'isMe' => true,
            ],
            [
                'id' => 3,
                'sender' => 'TechCorp Solutions',
                'message' => 'Perfect! I will send the calendar link for team meet to prep.',
                'time' => '10:31 AM',
                'isMe' => false,
            ],
            [
                'id' => 4,
                'sender' => 'Me',
                'message' =>
                    'Great! I will send you relevant docs! I will send you the documents we have from the last time once we test on it later.',
                'time' => '10:32 AM',
                'isMe' => true,
            ],
            [
                'id' => 5,
                'sender' => 'TechCorp Solutions',
                'message' => 'Looking forward to next meeting.',
                'time' => '10:32 AM',
                'isMe' => false,
            ],
        ],
        2 => [
            // Global Industries
            [
                'id' => 1,
                'sender' => 'Global Industries',
                'message' => 'Good morning! Thanks for the update on the project progress.',
                'time' => '09:15 AM',
                'isMe' => false,
            ],
            [
                'id' => 2,
                'sender' => 'Me',
                'message' => 'You\'re welcome! The project is progressing well and we\'re on schedule.',
                'time' => '09:20 AM',
                'isMe' => true,
            ],
            [
                'id' => 3,
                'sender' => 'Global Industries',
                'message' => 'Excellent! Can you send the weekly report by Friday?',
                'time' => '09:22 AM',
                'isMe' => false,
            ],
            [
                'id' => 4,
                'sender' => 'Me',
                'message' => 'Absolutely! I\'ll have it ready and sent by Thursday afternoon.',
                'time' => '09:25 AM',
                'isMe' => true,
            ],
            [
                'id' => 5,
                'sender' => 'Global Industries',
                'message' => 'Perfect, thank you!',
                'time' => '09:26 AM',
                'isMe' => false,
            ],
        ],
        3 => [
            // Innovation Labs
            [
                'id' => 1,
                'sender' => 'Innovation Labs',
                'message' => 'Hello! We have completed the ready for next round of testing.',
                'time' => '11:45 AM',
                'isMe' => false,
            ],
            [
                'id' => 2,
                'sender' => 'Me',
                'message' => 'That\'s great news! When can we schedule the testing session?',
                'time' => '11:50 AM',
                'isMe' => true,
            ],
            [
                'id' => 3,
                'sender' => 'Innovation Labs',
                'message' => 'We\'re available next week. What day works best for you?',
                'time' => '11:52 AM',
                'isMe' => false,
            ],
            [
                'id' => 4,
                'sender' => 'Me',
                'message' => 'Wednesday or Thursday would work best for our team.',
                'time' => '11:55 AM',
                'isMe' => true,
            ],
            [
                'id' => 5,
                'sender' => 'Innovation Labs',
                'message' => 'Wednesday it is! I\'ll send the meeting details shortly.',
                'time' => '11:56 AM',
                'isMe' => false,
            ],
        ],
        4 => [
            // Metro Supplies Co.
            [
                'id' => 1,
                'sender' => 'Metro Supplies Co.',
                'message' => 'Hi! Can you send the RFP for your finisher product?',
                'time' => '02:30 PM',
                'isMe' => false,
            ],
            [
                'id' => 2,
                'sender' => 'Me',
                'message' => 'Of course! I\'ll prepare and send it to you by end of day today.',
                'time' => '02:35 PM',
                'isMe' => true,
            ],
            [
                'id' => 3,
                'sender' => 'Metro Supplies Co.',
                'message' => 'Thank you! Also, do you have any bulk pricing information?',
                'time' => '02:40 PM',
                'isMe' => false,
            ],
            [
                'id' => 4,
                'sender' => 'Me',
                'message' => 'Yes, I\'ll include that in the RFP document as well.',
                'time' => '02:42 PM',
                'isMe' => true,
            ],
            [
                'id' => 5,
                'sender' => 'Metro Supplies Co.',
                'message' => 'Perfect, looking forward to reviewing it!',
                'time' => '02:43 PM',
                'isMe' => false,
            ],
        ],
        5 => [
            // Digital Dynamics
            [
                'id' => 1,
                'sender' => 'Digital Dynamics',
                'message' => 'Hello! We just got in and would like to discuss a potential partnership.',
                'time' => '04:15 PM',
                'isMe' => false,
            ],
            [
                'id' => 2,
                'sender' => 'Me',
                'message' => 'Hi there! I\'d be happy to discuss partnership opportunities. What did you have in mind?',
                'time' => '04:20 PM',
                'isMe' => true,
            ],
            [
                'id' => 3,
                'sender' => 'Digital Dynamics',
                'message' => 'We\'re interested in collaborating on digital transformation projects.',
                'time' => '04:22 PM',
                'isMe' => false,
            ],
            [
                'id' => 4,
                'sender' => 'Me',
                'message' => 'That sounds interesting! Can we schedule a call to discuss this further?',
                'time' => '04:25 PM',
                'isMe' => true,
            ],
            [
                'id' => 5,
                'sender' => 'Digital Dynamics',
                'message' => 'Absolutely! I\'ll send you some available time slots.',
                'time' => '04:26 PM',
                'isMe' => false,
            ],
        ],
    ];

    // Default messages for initial display (conversation 1)
    $chatMessages = $allChatMessages[1] ?? [];

    $recommendations = [
        [
            'id' => 1,
            'name' => 'TechVision Inc',
            'category' => 'Software Development',
            'match' => '87%',
            'matchColor' => 'bg-blue-500',
            'project' => 'Mobile App Development',
            'insight' =>
                'Both companies excel in each other\'s expertise. TechVision\'s strong development capabilities align perfectly with Creative Studios\' design excellence.',
        ],
        [
            'id' => 2,
            'name' => 'DataFlow Systems',
            'category' => 'Data Analytics',
            'match' => '83%',
            'matchColor' => 'bg-purple-500',
            'project' => 'Enterprise Cloud Solution',
            'insight' =>
                'DataFlow\'s analytics expertise combined with CloudTech Partners\' cloud infrastructure capabilities create an ideal partnership for enterprise solutions.',
        ],
    ];

    // Request Tab Data - Now loaded from JSON storage via controller
    if (!isset($requests)) {
        $requests = [];
    }


    // Feedback Data - Now loaded from JSON storage via controller
    if (!isset($feedbacks)) {
        $feedbacks = [];
    }



@endphp

@section('content')
    <div class="flex gap-6">
        <!-- Sidebar -->
        <aside
            class="w-72 fixed left-0 top-0 h-screen bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 overflow-hidden flex flex-col transition-colors duration-300">
            <!-- Header Section -->
            <div class="p-4 border-b border-gray-200 dark:border-slate-800">
                <div class="flex items-center gap-3 mb-4">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Business Account</h2>
                        <p class="text-gray-600 dark:text-slate-400 text-xs">Welcome back, manage your
                            finances</p>
                    </div>
                    <!-- Theme Toggle Button -->
                    @include('partials.theme-toggle')

                </div>
                <!-- Search Bar -->
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-slate-400"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Search transactions..."
                        class="pl-9 w-full bg-gray-50 dark:bg-slate-800 border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-md px-3 py-2 text-sm border focus:outline-none focus:ring-2 focus:ring-pink-500 transition-colors duration-300" />
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-2">
                    <div class="flex flex-col gap-1">
                        <button onclick="switchTab('overview')" id="tab-overview"
                            class="tab-button active w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm bg-pink-500/10 text-pink-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                            </svg>
                            <span>Overview</span>
                        </button>
                        <button onclick="switchTab('b2b')" id="tab-b2b"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>B2B</span>
                            <span class="ml-auto text-xs text-gray-500 dark:text-gray-500 dark:text-slate-500">828</span>
                        </button>
                        <button onclick="switchTab('order')" id="tab-order"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Order</span>
                        </button>
                        <button onclick="switchTab('products')" id="tab-products"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Products</span>
                        </button>
                        <button onclick="switchTab('sales-report')" id="tab-sales-report"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            <span>Sales Report</span>
                        </button>
                        <button onclick="switchTab('messages')" id="tab-messages"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Messages</span>
                        </button>
                        <button onclick="switchTab('request')" id="tab-request"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            <span>Request</span>
                        </button>
                        <button onclick="switchTab('tendensiya')" id="tab-tendensiya"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            <span>Tendensiya</span>
                        </button>
                        <button onclick="switchTab('feedback')" id="tab-feedback"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            <span>Feedback</span>
                            <span class="ml-auto text-xs text-gray-500 dark:text-slate-500">{{ count($feedbacks) }}</span>
                        </button>
                        <button onclick="switchTab('ai-supporter')" id="tab-ai-supporter"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                            <span>AI Supporter</span>
                            <span
                                class="ml-auto text-xs bg-gradient-to-r from-purple-500 to-pink-500 text-white px-2 py-0.5 rounded-full">AI</span>
                        </button>
                        <button onclick="switchTab('settings')" id="tab-settings"
                            class="tab-button w-full text-left px-4 py-3 rounded-lg flex items-center gap-3 transition-colors text-sm text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Settings</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- User Profile Section -->
            <div class="p-4 border-t border-gray-200 dark:border-slate-800">
                <div class="relative">
                    <button onclick="toggleAccountMenu()"
                        class="w-full flex items-center gap-3 mb-3 hover:bg-gray-100 dark:hover:bg-slate-800 rounded-lg p-2 transition-colors duration-300">
                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-white text-sm font-medium shrink-0">
                            {{ $userInitials }}
                        </div>
                        <div class="flex-1 text-left min-w-0">
                            <p class="text-gray-900 dark:text-white text-sm font-medium truncate">
                                {{ $username }}</p>
                            <p class="text-gray-600 dark:text-slate-400 text-xs truncate">
                                {{ $userEmail }}</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-600 dark:text-slate-400 shrink-0 transition-transform"
                            id="accountMenuArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Account Menu Dropdown -->
                    <div id="accountMenu"
                        class="hidden absolute bottom-full left-0 right-0 mb-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg shadow-lg overflow-hidden z-50 transition-colors duration-300">
                        <a href="{{ route('dashboard.business') }}"
                            class="flex items-center gap-3 px-4 py-3 hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors {{ request()->routeIs('dashboard.business') ? 'bg-gray-200 dark:bg-slate-700' : '' }}">
                            <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="text-gray-900 dark:text-white text-sm">Business Account</span>
                            @if (request()->routeIs('dashboard.business'))
                                <svg class="w-4 h-4 text-pink-500 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            @endif
                        </a>
                        <div class="border-t border-slate-700"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors text-left">
                                <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span class="text-gray-900 dark:text-white text-sm">Çıxış</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-72 px-4 lg:px-0 bg-gray-50 dark:bg-slate-950 transition-colors duration-300">
            <div id="content-container" class="space-y-4 lg:space-y-6">
                <!-- Overview Tab Content -->
                <div id="content-overview" class="content-tab">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Today's Sales</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Sales Summary</p>
                        </div>
                        <button onclick="exportOverviewData()"
                            class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span class="text-sm">Export</span>
                        </button>
                    </div>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <div class="w-10 h-10 bg-pink-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">$1k</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Total Sales</div>
                            <div class="text-gray-500 dark:text-gray-500 dark:text-slate-500 text-xs">+8% from yesterday
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <div class="w-10 h-10 bg-orange-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">300</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Total Order</div>
                            <div class="text-gray-500 dark:text-gray-500 dark:text-slate-500 text-xs">+5% from yesterday
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">5</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Product Sold</div>
                            <div class="text-gray-500 dark:text-gray-500 dark:text-slate-500 text-xs">+1.2% from yesterday
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">8</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">New Customers</div>
                            <div class="text-gray-500 dark:text-gray-500 dark:text-slate-500 text-xs">+0.5% from yesterday
                            </div>
                        </div>
                    </div>

                    <!-- Charts Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <h3 class="text-gray-900 dark:text-gray-900 dark:text-white font-semibold mb-4">Visitor
                                Insights</h3>
                            <div class="chart-container">
                                <canvas id="visitorChart"></canvas>
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <h3 class="text-gray-900 dark:text-gray-900 dark:text-white font-semibold mb-4">Total Revenue
                            </h3>
                            <div class="chart-container">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <h3 class="text-gray-900 dark:text-gray-900 dark:text-white font-semibold mb-4">Customer
                                Satisfaction
                            </h3>
                            <div class="chart-container">
                                <canvas id="satisfactionChart"></canvas>
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 transition-colors duration-300">
                            <h3 class="text-gray-900 dark:text-gray-900 dark:text-white font-semibold mb-4">Target vs
                                Reality</h3>
                            <div class="chart-container">
                                <canvas id="targetChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top Products -->
                    <div
                        class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                        <h3 class="text-gray-900 dark:text-white font-semibold mb-4">Top Products</h3>
                        <div class="space-y-4">
                            <div class="grid grid-cols-3 gap-4 text-xs text-gray-600 dark:text-slate-400 mb-2">
                                <div>#</div>
                                <div>Name</div>
                                <div class="text-right">Sales</div>
                            </div>
                            @foreach ($topProducts as $product)
                                <div class="grid grid-cols-3 gap-4 items-center">
                                    <div class="text-sm text-gray-700 dark:text-slate-300">{{ $product['id'] }}</div>
                                    <div>
                                        <div class="text-sm text-gray-900 dark:text-white mb-2">{{ $product['name'] }}
                                        </div>
                                        <div class="w-full bg-gray-100 dark:bg-slate-800 rounded-full h-2">
                                            <div class="{{ $product['color'] }} h-2 rounded-full"
                                                style="width: {{ $product['popularity'] }}%"></div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="inline-block px-3 py-1 bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 rounded-full text-xs">
                                            {{ $product['sales'] }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- B2B Tab Content -->
                <div id="content-b2b" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">B2B Companies</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Manage your business relationships</p>
                        </div>
                    </div>

                    <!-- B2B Search -->
                    <div class="mb-4">
                        <div class="relative max-w-md">
                            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 dark:text-slate-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" placeholder="Search companies..."
                                oninput="searchB2BCompanies(this.value)"
                                class="w-full pl-10 pr-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                        @foreach ($b2bCompanies as $company)
                            <div
                                class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                                <div class="flex items-start gap-4 mb-4">
                                    <div
                                        class="w-16 h-16 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold text-lg">
                                        {{ substr($company['name'], 0, 2) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="mb-1 font-semibold text-gray-900 dark:text-white">
                                            {{ $company['name'] }}</h3>
                                        <p class="text-sm text-gray-600 dark:text-slate-400">{{ $company['category'] }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 mb-4 flex-wrap">
                                    <span
                                        class="px-3 py-1 rounded-md text-xs bg-blue-500/20 text-blue-400 border border-blue-500/30">{{ $company['type'] }}</span>
                                    <span
                                        class="px-3 py-1 rounded-md text-xs bg-green-500/20 text-green-400 border border-green-500/30">{{ $company['status'] }}</span>
                                    @php
                                        $successRating = calculateSuccessRating($company);
                                    @endphp
                                    <span
                                        class="px-3 py-1 rounded-md text-xs {{ $successRating['color'] }} border flex items-center gap-1"
                                        title="Success Rating: {{ $successRating['rating'] }}">
                                        <span>{{ $successRating['icon'] }}</span>
                                        <span>{{ $successRating['rating'] }}</span>
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-4 text-sm text-gray-700 dark:text-slate-300 mb-4">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>{{ $company['amount'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <span>{{ $company['projects'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>{{ $company['since'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>{{ $company['contact'] }}</span>
                                    </div>
                                </div>
                                <div
                                    class="pt-4 border-t border-gray-200 dark:border-slate-800 flex items-center justify-between">
                                    <p class="text-sm text-gray-600 dark:text-slate-400">{{ $company['email'] }}</p>
                                    <button onclick="viewCompanyDetails({{ $loop->index }})"
                                        class="company-details-btn px-3 py-1.5 bg-pink-500/20 hover:bg-pink-500/30 text-pink-400 rounded-lg text-xs transition-colors flex items-center gap-2"
                                        data-company-index="{{ $loop->index }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Details
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Tab Content -->
                <div id="content-order" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Orders</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Manage and track your orders</p>
                        </div>
                        <button onclick="openNewOrderModal()"
                            class="flex items-center gap-2 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="text-sm">New Order</span>
                        </button>
                    </div>

                    <!-- Order Stats -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">156</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Total Orders</div>
                            <div class="text-green-500 text-xs">+12% from last month</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-yellow-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">23</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Pending</div>
                            <div class="text-yellow-500 text-xs">Awaiting processing</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">128</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Completed</div>
                            <div class="text-green-500 text-xs">82% completion rate</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">5</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Cancelled</div>
                            <div class="text-red-500 text-xs">3.2% cancellation rate</div>
                        </div>
                    </div>

                    <!-- Orders Table -->
                    <div
                        class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-900 dark:text-white font-semibold">Recent Orders</h3>
                            <div class="relative">
                                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 dark:text-slate-400"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input type="text" placeholder="Search orders..." oninput="searchOrders(this.value)"
                                    class="pl-10 pr-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500" />
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-slate-800">
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Order ID</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Customer</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Product</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Amount</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Status</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Date</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr
                                            class="border-b border-gray-200 dark:border-slate-800 hover:bg-gray-100 dark:bg-slate-800/50 transition-colors">
                                            <td class="py-3 px-4 text-gray-900 dark:text-white text-sm">
                                                {{ $order['id'] }}</td>
                                            <td class="py-3 px-4 text-gray-700 dark:text-slate-300 text-sm">
                                                {{ $order['customer'] }}</td>
                                            <td class="py-3 px-4 text-gray-700 dark:text-slate-300 text-sm">
                                                {{ $order['product'] }}</td>
                                            <td class="py-3 px-4 text-gray-900 dark:text-white text-sm font-medium">
                                                {{ $order['amount'] }}
                                            </td>
                                            <td class="py-3 px-4">
                                                <span
                                                    class="inline-block px-3 py-1 rounded-md text-xs {{ $order['statusColor'] }}">
                                                    {{ $order['status'] }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-gray-600 dark:text-slate-400 text-sm">
                                                {{ $order['date'] }}</td>
                                            <td class="py-3 px-4">
                                                <button onclick="viewOrder('{{ $order['id'] }}')"
                                                    class="text-pink-500 hover:text-pink-400 text-sm transition-colors">View</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Products Tab Content -->
                <div id="content-products" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Products</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Manage your product catalog</p>
                        </div>
                        <button onclick="openAddProductModal()"
                            class="flex items-center gap-2 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="text-sm">Add Product</span>
                        </button>
                    </div>

                    <!-- Product Stats -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">245</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Total Products</div>
                            <div class="text-green-500 text-xs">+18 new this month</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">198</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Active</div>
                            <div class="text-green-500 text-xs">80.8% active rate</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-yellow-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">32</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Low Stock</div>
                            <div class="text-yellow-500 text-xs">Needs restocking</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">15</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Out of Stock</div>
                            <div class="text-red-500 text-xs">6.1% out of stock</div>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
                        @foreach ($products as $product)
                            <div
                                class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex-1">
                                        <h3 class="text-gray-900 dark:text-white font-semibold mb-1">
                                            {{ $product['name'] }}</h3>
                                        <p class="text-gray-600 dark:text-slate-400 text-sm">{{ $product['category'] }}
                                        </p>
                                    </div>
                                    <span class="inline-block px-3 py-1 rounded-md text-xs {{ $product['statusColor'] }}">
                                        {{ $product['status'] }}
                                    </span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600 dark:text-slate-400 text-sm">Price</span>
                                        <span
                                            class="text-gray-900 dark:text-white font-semibold">{{ $product['price'] }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600 dark:text-slate-400 text-sm">Stock</span>
                                        <span class="text-gray-900 dark:text-white">{{ $product['stock'] }} units</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600 dark:text-slate-400 text-sm">Total Sales</span>
                                        <span class="text-green-500 font-medium">{{ $product['sales'] }}</span>
                                    </div>
                                </div>
                                <div class="mt-4 flex gap-2">
                                    <button onclick="editProduct('{{ $product['name'] }}')"
                                        class="flex-1 px-3 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg text-sm transition-colors">Edit</button>
                                    <button onclick="deleteProduct('{{ $product['name'] }}')"
                                        class="flex-1 px-3 py-2 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg text-sm transition-colors">Delete</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Sales Report Tab Content -->
                <div id="content-sales-report" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Sales Report</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Comprehensive sales analytics and insights
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="exportSalesReport()"
                                class="flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span class="text-sm">Export</span>
                            </button>
                            <button onclick="filterSalesReport()"
                                class="flex items-center gap-2 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                </svg>
                                <span class="text-sm">Filter</span>
                            </button>
                        </div>
                    </div>

                    <!-- Sales Summary Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Total Revenue</div>
                            <div class="text-gray-900 dark:text-white text-2xl font-semibold mb-1">$245,680</div>
                            <div class="text-green-500 text-xs">+18.5% from last month</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Total Orders</div>
                            <div class="text-gray-900 dark:text-white text-2xl font-semibold mb-1">1,234</div>
                            <div class="text-green-500 text-xs">+12.3% from last month</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Average Order Value</div>
                            <div class="text-gray-900 dark:text-white text-2xl font-semibold mb-1">$199.09</div>
                            <div class="text-green-500 text-xs">+5.2% from last month</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Conversion Rate</div>
                            <div class="text-gray-900 dark:text-white text-2xl font-semibold mb-1">3.24%</div>
                            <div class="text-red-500 text-xs">-0.8% from last month</div>
                        </div>
                    </div>

                    <!-- Sales Chart -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <h3 class="text-gray-900 dark:text-white font-semibold mb-4">Sales Trend</h3>
                            <div class="chart-container">
                                <canvas id="salesTrendChart"></canvas>
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <h3 class="text-gray-900 dark:text-white font-semibold mb-4">Revenue by Category</h3>
                            <div class="chart-container">
                                <canvas id="revenueCategoryChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top Performing Products -->
                    <div
                        class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                        <h3 class="text-gray-900 dark:text-white font-semibold mb-4">Top Performing Products</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-slate-800">
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Product</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Category</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Sales</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Revenue</th>
                                        <th
                                            class="text-left py-3 px-4 text-gray-600 dark:text-slate-400 text-sm font-medium">
                                            Growth</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topPerforming as $item)
                                        <tr
                                            class="border-b border-gray-200 dark:border-slate-800 hover:bg-gray-100 dark:bg-slate-800/50 transition-colors">
                                            <td class="py-3 px-4 text-gray-900 dark:text-white text-sm">
                                                {{ $item['product'] }}</td>
                                            <td class="py-3 px-4 text-gray-600 dark:text-slate-400 text-sm">
                                                {{ $item['category'] }}</td>
                                            <td class="py-3 px-4 text-gray-900 dark:text-white text-sm">
                                                {{ $item['sales'] }}</td>
                                            <td class="py-3 px-4 text-gray-900 dark:text-white text-sm font-medium">
                                                {{ $item['revenue'] }}
                                            </td>
                                            <td class="py-3 px-4">
                                                <span
                                                    class="text-sm {{ $item['growthColor'] }}">{{ $item['growth'] }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Messages Tab Content -->
                <div id="content-messages" class="content-tab hidden">
                    <div class="grid grid-cols-12 gap-2 lg:gap-3 h-[calc(100vh-80px)] min-h-[650px] px-4 lg:px-0">
                        <!-- Conversations List -->
                        <div
                            class="col-span-12 lg:col-span-4 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl flex flex-col">
                            <div class="p-3 border-b border-gray-200 dark:border-slate-800">
                                <h2 class="text-gray-900 dark:text-white font-semibold mb-2">Messages</h2>
                                <div class="relative">
                                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 dark:text-slate-400"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input type="text" placeholder="Search conversations..."
                                        oninput="searchConversations(this.value)"
                                        class="w-full pl-10 pr-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500"
                                        id="conversationSearch" />
                                </div>
                            </div>

                            <div class="flex-1 overflow-y-auto max-h-full"
                                style="scrollbar-width: thin; scrollbar-color: #475569 #1e293b;">
                                @foreach ($conversations as $conversation)
                                    <button onclick="selectConversation({{ $conversation['id'] }})"
                                        class="w-full p-3 flex items-start gap-3 hover:bg-gray-100 dark:bg-slate-800 transition-colors border-b border-gray-200 dark:border-slate-800 conversation-item"
                                        data-conversation-id="{{ $conversation['id'] }}">
                                        <div
                                            class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold flex-shrink-0">
                                            {{ substr($conversation['name'], 0, 2) }}
                                        </div>
                                        <div class="flex-1 text-left min-w-0">
                                            <div class="flex items-center justify-between mb-1">
                                                <span
                                                    class="text-gray-900 dark:text-white text-sm truncate">{{ $conversation['name'] }}</span>
                                                <span
                                                    class="text-xs text-gray-500 dark:text-slate-500 flex-shrink-0 ml-2">{{ $conversation['time'] }}</span>

                                            </div>
                                            <p class="text-xs text-gray-600 dark:text-slate-400 truncate mb-1">
                                                {{ $conversation['message'] }}
                                            </p>
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs {{ $conversation['statusColor'] }}">
                                                {{ $conversation['status'] }}
                                            </span>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Chat Window -->
                        <div
                            class="col-span-12 lg:col-span-8 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl flex flex-col">
                            <div
                                class="p-3 border-b border-gray-200 dark:border-slate-800 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div id="chatInitials"
                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold">
                                        TC
                                    </div>
                                    <div>
                                        <h3 class="text-gray-900 dark:text-white text-sm font-semibold" id="chatName">
                                            TechCorp Solutions
                                        </h3>
                                        <p class="text-xs text-gray-600 dark:text-slate-400">Active now</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-gray-100 dark:bg-slate-800 rounded-lg transition-colors">
                                        <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </button>
                                    <button class="p-2 hover:bg-gray-100 dark:bg-slate-800 rounded-lg transition-colors">
                                        <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                    <button class="p-2 hover:bg-gray-100 dark:bg-slate-800 rounded-lg transition-colors">
                                        <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex-1 overflow-y-auto max-h-full p-3 space-y-4"
                                style="scrollbar-width: thin; scrollbar-color: #475569 #1e293b;" id="chatMessages">
                                @foreach ($chatMessages as $msg)
                                    <div class="flex {{ $msg['isMe'] ? 'justify-end' : 'justify-start' }}">
                                        <div
                                            class="max-w-[85%] {{ $msg['isMe'] ? 'bg-pink-500 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-900 dark:text-white' }} rounded-lg p-3">
                                            <p class="text-sm">{{ $msg['message'] }}</p>
                                            <p
                                                class="text-xs mt-1 {{ $msg['isMe'] ? 'text-pink-200' : 'text-gray-600 dark:text-slate-400' }}">
                                                {{ $msg['time'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-3 border-t border-gray-200 dark:border-slate-800">
                                <div class="flex items-center gap-2">
                                    <input type="text" placeholder="Type a message..."
                                        class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                                        id="messageInput" />
                                    <button onclick="toggleEmojiPicker()" type="button"
                                        class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded-lg transition-colors"
                                        title="Add emoji">
                                        <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                    <button onclick="sendMessage()" type="button"
                                        class="p-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition-colors"
                                        id="sendMessageBtn">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                    </button>
                                </div>
                                <!-- Emoji Picker (hidden by default) -->
                                <div id="emojiPicker"
                                    class="hidden mt-2 p-2 bg-gray-100 dark:bg-slate-800 border border-slate-700 rounded-lg">
                                    <div class="grid grid-cols-8 gap-1 max-h-32 overflow-y-auto"
                                        style="scrollbar-width: thin; scrollbar-color: #475569 #1e293b;">
                                        <button type="button" onclick="insertEmoji('😀')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😀</button>
                                        <button type="button" onclick="insertEmoji('😃')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😃</button>
                                        <button type="button" onclick="insertEmoji('😄')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😄</button>
                                        <button type="button" onclick="insertEmoji('😁')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😁</button>
                                        <button type="button" onclick="insertEmoji('😅')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😅</button>
                                        <button type="button" onclick="insertEmoji('😂')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😂</button>
                                        <button type="button" onclick="insertEmoji('🤣')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤣</button>
                                        <button type="button" onclick="insertEmoji('😊')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😊</button>
                                        <button type="button" onclick="insertEmoji('😇')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😇</button>
                                        <button type="button" onclick="insertEmoji('🙂')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🙂</button>
                                        <button type="button" onclick="insertEmoji('🙃')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🙃</button>
                                        <button type="button" onclick="insertEmoji('😉')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😉</button>
                                        <button type="button" onclick="insertEmoji('😌')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😌</button>
                                        <button type="button" onclick="insertEmoji('😍')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😍</button>
                                        <button type="button" onclick="insertEmoji('🥰')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🥰</button>
                                        <button type="button" onclick="insertEmoji('😘')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😘</button>
                                        <button type="button" onclick="insertEmoji('😗')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😗</button>
                                        <button type="button" onclick="insertEmoji('😙')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😙</button>
                                        <button type="button" onclick="insertEmoji('😚')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😚</button>
                                        <button type="button" onclick="insertEmoji('😋')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😋</button>
                                        <button type="button" onclick="insertEmoji('😛')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😛</button>
                                        <button type="button" onclick="insertEmoji('😝')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😝</button>
                                        <button type="button" onclick="insertEmoji('😜')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😜</button>
                                        <button type="button" onclick="insertEmoji('🤪')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤪</button>
                                        <button type="button" onclick="insertEmoji('🤨')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤨</button>
                                        <button type="button" onclick="insertEmoji('🧐')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🧐</button>
                                        <button type="button" onclick="insertEmoji('🤓')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤓</button>
                                        <button type="button" onclick="insertEmoji('😎')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😎</button>
                                        <button type="button" onclick="insertEmoji('🤩')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤩</button>
                                        <button type="button" onclick="insertEmoji('🥳')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🥳</button>
                                        <button type="button" onclick="insertEmoji('😏')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😏</button>
                                        <button type="button" onclick="insertEmoji('😒')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😒</button>
                                        <button type="button" onclick="insertEmoji('😞')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😞</button>
                                        <button type="button" onclick="insertEmoji('😔')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😔</button>
                                        <button type="button" onclick="insertEmoji('😟')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😟</button>
                                        <button type="button" onclick="insertEmoji('😕')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😕</button>
                                        <button type="button" onclick="insertEmoji('🙁')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🙁</button>
                                        <button type="button" onclick="insertEmoji('😣')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😣</button>
                                        <button type="button" onclick="insertEmoji('😖')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😖</button>
                                        <button type="button" onclick="insertEmoji('😫')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😫</button>
                                        <button type="button" onclick="insertEmoji('😩')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😩</button>
                                        <button type="button" onclick="insertEmoji('🥺')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🥺</button>
                                        <button type="button" onclick="insertEmoji('😢')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😢</button>
                                        <button type="button" onclick="insertEmoji('😭')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😭</button>
                                        <button type="button" onclick="insertEmoji('😤')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😤</button>
                                        <button type="button" onclick="insertEmoji('😠')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😠</button>
                                        <button type="button" onclick="insertEmoji('😡')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😡</button>
                                        <button type="button" onclick="insertEmoji('🤬')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤬</button>
                                        <button type="button" onclick="insertEmoji('🤯')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤯</button>
                                        <button type="button" onclick="insertEmoji('😳')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😳</button>
                                        <button type="button" onclick="insertEmoji('🥵')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🥵</button>
                                        <button type="button" onclick="insertEmoji('🥶')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🥶</button>
                                        <button type="button" onclick="insertEmoji('😱')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😱</button>
                                        <button type="button" onclick="insertEmoji('😨')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😨</button>
                                        <button type="button" onclick="insertEmoji('😰')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😰</button>
                                        <button type="button" onclick="insertEmoji('😥')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😥</button>
                                        <button type="button" onclick="insertEmoji('😓')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😓</button>
                                        <button type="button" onclick="insertEmoji('🤗')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤗</button>
                                        <button type="button" onclick="insertEmoji('🤔')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤔</button>
                                        <button type="button" onclick="insertEmoji('🤭')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤭</button>
                                        <button type="button" onclick="insertEmoji('🤫')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤫</button>
                                        <button type="button" onclick="insertEmoji('🤥')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤥</button>
                                        <button type="button" onclick="insertEmoji('😶')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😶</button>
                                        <button type="button" onclick="insertEmoji('😐')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😐</button>
                                        <button type="button" onclick="insertEmoji('😑')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😑</button>
                                        <button type="button" onclick="insertEmoji('😬')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😬</button>
                                        <button type="button" onclick="insertEmoji('🙄')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🙄</button>
                                        <button type="button" onclick="insertEmoji('😯')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😯</button>
                                        <button type="button" onclick="insertEmoji('😦')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😦</button>
                                        <button type="button" onclick="insertEmoji('😧')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😧</button>
                                        <button type="button" onclick="insertEmoji('😮')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😮</button>
                                        <button type="button" onclick="insertEmoji('😲')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😲</button>
                                        <button type="button" onclick="insertEmoji('🥱')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🥱</button>
                                        <button type="button" onclick="insertEmoji('😴')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😴</button>
                                        <button type="button" onclick="insertEmoji('🤤')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤤</button>
                                        <button type="button" onclick="insertEmoji('😪')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😪</button>
                                        <button type="button" onclick="insertEmoji('😵')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😵</button>
                                        <button type="button" onclick="insertEmoji('🤐')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤐</button>
                                        <button type="button" onclick="insertEmoji('🥴')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🥴</button>
                                        <button type="button" onclick="insertEmoji('🤢')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤢</button>
                                        <button type="button" onclick="insertEmoji('🤮')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤮</button>
                                        <button type="button" onclick="insertEmoji('🤧')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤧</button>
                                        <button type="button" onclick="insertEmoji('😷')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😷</button>
                                        <button type="button" onclick="insertEmoji('🤒')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤒</button>
                                        <button type="button" onclick="insertEmoji('🤕')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤕</button>
                                        <button type="button" onclick="insertEmoji('🤑')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤑</button>
                                        <button type="button" onclick="insertEmoji('🤠')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤠</button>
                                        <button type="button" onclick="insertEmoji('😈')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">😈</button>
                                        <button type="button" onclick="insertEmoji('👿')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">👿</button>
                                        <button type="button" onclick="insertEmoji('👹')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">👹</button>
                                        <button type="button" onclick="insertEmoji('👺')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">👺</button>
                                        <button type="button" onclick="insertEmoji('🤡')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤡</button>
                                        <button type="button" onclick="insertEmoji('💩')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">💩</button>
                                        <button type="button" onclick="insertEmoji('👻')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">👻</button>
                                        <button type="button" onclick="insertEmoji('💀')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">💀</button>
                                        <button type="button" onclick="insertEmoji('☠️')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">☠️</button>
                                        <button type="button" onclick="insertEmoji('👽')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">👽</button>
                                        <button type="button" onclick="insertEmoji('👾')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">👾</button>
                                        <button type="button" onclick="insertEmoji('🤖')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🤖</button>
                                        <button type="button" onclick="insertEmoji('🎃')"
                                            class="p-2 hover:bg-gray-200 dark:hover:bg-slate-700 rounded text-lg">🎃</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings Tab Content -->
                <div id="content-settings" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Settings</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Manage your account settings and
                                preferences</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">
                        <!-- General Settings -->
                        <div class="lg:col-span-2 space-y-4 lg:gap-6">
                            <div
                                class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                                <h3 class="text-gray-900 dark:text-white font-semibold mb-4">General Settings</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Company
                                            Name</label>
                                        <input type="text" id="companyName" value="Techsoft"
                                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Email
                                            Address</label>
                                        <input type="email" id="email" value="{{ $userEmail }}"
                                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Phone
                                            Number</label>
                                        <input type="tel" id="phone" value="+1 (555) 123-4567"
                                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Timezone</label>
                                        <select id="timezone"
                                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                                            <option>UTC-5 (Eastern Time)</option>
                                            <option>UTC-8 (Pacific Time)</option>
                                            <option>UTC+0 (GMT)</option>
                                        </select>
                                    </div>
                                    <div class="pt-4">
                                        <button onclick="saveSettings()"
                                            class="px-6 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                                            Save Settings
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                                <h3 class="text-gray-900 dark:text-white font-semibold mb-4">Notification Preferences</h3>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-gray-900 dark:text-white text-sm">Email Notifications</p>
                                            <p class="text-gray-600 dark:text-slate-400 text-xs">Receive email updates
                                                about your account</p>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" checked onchange="toggleNotification('Email', this)"
                                                class="sr-only peer">
                                            <div
                                                class="w-11 h-6 bg-slate-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-500">
                                            </div>
                                        </label>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-gray-900 dark:text-white text-sm">SMS Notifications</p>
                                            <p class="text-gray-600 dark:text-slate-400 text-xs">Receive SMS alerts for
                                                important updates</p>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" onchange="toggleNotification('SMS', this)"
                                                class="sr-only peer">
                                            <div
                                                class="w-11 h-6 bg-slate-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-500">
                                            </div>
                                        </label>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-gray-900 dark:text-white text-sm">Push Notifications</p>
                                            <p class="text-gray-600 dark:text-slate-400 text-xs">Get real-time push
                                                notifications</p>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" checked onchange="toggleNotification('Push', this)"
                                                class="sr-only peer">
                                            <div
                                                class="w-11 h-6 bg-slate-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-500">
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Security Settings -->
                        <div class="space-y-4 lg:gap-6">
                            <div
                                class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                                <h3 class="text-gray-900 dark:text-white font-semibold mb-4">Security</h3>
                                <div class="space-y-3">
                                    <button onclick="openChangePasswordModal()"
                                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg text-sm transition-colors text-left">
                                        Change Password
                                    </button>
                                    <button
                                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg text-sm transition-colors text-left">
                                        Two-Factor Authentication
                                    </button>
                                    <button
                                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg text-sm transition-colors text-left">
                                        API Keys
                                    </button>
                                </div>
                            </div>

                            <div
                                class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                                <h3 class="text-gray-900 dark:text-white font-semibold mb-4">Quick Actions</h3>
                                <div class="space-y-3">
                                    <button onclick="exportData()"
                                        class="w-full px-4 py-2 bg-pink-500/20 hover:bg-pink-500/30 text-pink-400 rounded-lg text-sm transition-colors text-left">
                                        Export Data
                                    </button>
                                    <button onclick="deleteAccount()"
                                        class="w-full px-4 py-2 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg text-sm transition-colors text-left">
                                        Delete Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AI Supporter Tab Content -->
                <div id="content-ai-supporter" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">AI Supporter</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Get AI-powered analysis and insights for
                                your companies</p>
                        </div>
                    </div>

                    <!-- AI Analysis Card -->
                    <div
                        class="bg-gradient-to-br from-purple-900/50 via-pink-900/50 to-blue-900/50 border border-purple-500/30 rounded-xl p-6 lg:p-8 mb-6">
                        <div class="flex items-start gap-4 mb-6">
                            <div
                                class="w-16 h-16 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-gray-900 dark:text-white text-xl font-bold mb-2">AI Company Analysis</h3>
                                <p class="text-gray-700 dark:text-slate-300 text-sm leading-relaxed">
                                    Select a company from the list below to get AI-powered insights, success analysis, and
                                    recommendations for business improvement.
                                </p>
                            </div>
                        </div>

                        <!-- Company Search -->
                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2 font-medium">Search Company
                                to Analyze</label>
                            <div class="relative">
                                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 dark:text-slate-400 pointer-events-none"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input type="text" id="aiCompanySearch"
                                    placeholder="Type company name to search..."
                                    oninput="searchAISupporterCompanies(this.value)"
                                    class="w-full pl-10 pr-4 py-3 bg-gray-100 dark:bg-slate-800/50 border border-gray-300 dark:border-purple-500/30 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm" />
                            </div>

                            <!-- Search Results Dropdown -->
                            <div id="aiCompanyResults"
                                class="hidden mt-2 bg-gray-100 dark:bg-slate-800 border border-slate-700 rounded-lg max-h-60 overflow-y-auto shadow-xl">
                                <!-- Results will be populated here -->
                            </div>

                            <!-- Selected Company Display -->
                            <div id="selectedCompanyDisplay"
                                class="hidden mt-3 p-3 bg-purple-500/10 border border-purple-500/30 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div id="selectedCompanyInitials"
                                            class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-gray-900 dark:text-white font-semibold text-sm flex-shrink-0">
                                            CO
                                        </div>
                                        <div>
                                            <p id="selectedCompanyName"
                                                class="text-gray-900 dark:text-white text-sm font-medium">Company
                                                Name</p>
                                            <p id="selectedCompanyCategory"
                                                class="text-gray-600 dark:text-slate-400 text-xs">Category</p>
                                        </div>
                                    </div>
                                    <button onclick="clearSelectedCompany()"
                                        class="text-gray-600 dark:text-slate-400 hover:text-white transition-colors p-1 rounded hover:bg-gray-200 dark:hover:bg-slate-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Analyze Button -->
                        <button onclick="analyzeCompanyWithAI()" id="analyzeBtn"
                            class="w-full px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-gray-900 dark:text-white font-semibold rounded-lg transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                id="analyzeIcon">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span id="analyzeBtnText">Analyze with AI</span>
                            <span id="analyzeSpinner" class="hidden">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                            </span>
                        </button>
                    </div>

                    <!-- AI Analysis Results -->
                    <div id="aiAnalysisResults" class="hidden space-y-6">
                        <!-- Analysis Type Notice -->
                        <div id="analysisNotice" class="hidden bg-blue-900/30 border border-blue-500/30 rounded-xl p-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <p class="text-blue-300 text-sm font-medium mb-1">Automated Analysis</p>
                                    <p id="analysisNoticeText" class="text-blue-400 text-xs">This analysis was generated
                                        using algorithmic evaluation based on company metrics.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Overall Analytics Chart Card -->
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6">
                            <h3 class="text-gray-900 dark:text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                Overall Analytics
                            </h3>
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Success Rating Gauge Chart -->
                                <div class="bg-gray-100 dark:bg-slate-800/50 rounded-lg p-4">
                                    <h4 class="text-gray-900 dark:text-white text-sm font-medium mb-3 text-center">Success
                                        Rating</h4>
                                    <div class="relative" style="height: 200px;">
                                        <canvas id="successRatingChart"></canvas>
                                        <div id="successRatingValue"
                                            class="absolute inset-0 flex items-center justify-center">
                                            <div class="text-center">
                                                <div id="ratingNumber"
                                                    class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">
                                                    0</div>
                                                <div class="text-sm text-gray-600 dark:text-slate-400">/ 10</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Analysis Breakdown Doughnut Chart -->
                                <div class="bg-gray-100 dark:bg-slate-800/50 rounded-lg p-4">
                                    <h4 class="text-gray-900 dark:text-white text-sm font-medium mb-3 text-center">
                                        Analysis Breakdown</h4>
                                    <div style="height: 200px;">
                                        <canvas id="analysisBreakdownChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Metrics Bar Chart -->
                            <div class="mt-6 bg-gray-100 dark:bg-slate-800/50 rounded-lg p-4">
                                <h4 class="text-gray-900 dark:text-white text-sm font-medium mb-4 text-center">Detailed
                                    Metrics</h4>
                                <div style="height: 250px;">
                                    <canvas id="metricsBarChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Success Rating Card -->
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6">
                            <h3 class="text-gray-900 dark:text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                AI Success Rating
                            </h3>
                            <div id="aiSuccessRating" class="text-gray-700 dark:text-slate-300 leading-relaxed"></div>
                        </div>

                        <!-- Strengths Card -->
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6">
                            <h3 class="text-gray-900 dark:text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Strengths
                            </h3>
                            <div id="aiStrengths" class="text-gray-700 dark:text-slate-300 leading-relaxed"></div>
                        </div>

                        <!-- Opportunities Card -->
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6">
                            <h3 class="text-gray-900 dark:text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Opportunities for Growth
                            </h3>
                            <div id="aiOpportunities" class="text-gray-700 dark:text-slate-300 leading-relaxed"></div>
                        </div>

                        <!-- Recommendations Card -->
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6">
                            <h3 class="text-gray-900 dark:text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                AI Recommendations
                            </h3>
                            <div id="aiRecommendations" class="text-gray-700 dark:text-slate-300 leading-relaxed"></div>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div id="aiError" class="hidden bg-red-900/50 border border-red-500/30 rounded-xl p-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h4 class="text-red-400 font-semibold mb-1">Error</h4>
                                <p id="aiErrorMessage" class="text-red-300 text-sm"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Request Tab Content -->
                <div id="content-request" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Partnership Requests</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Manage partnership and collaboration
                                requests</p>
                        </div>
                        <button onclick="openNewRequestModal()"
                            class="flex items-center gap-2 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            <span class="text-sm">New Request</span>
                        </button>
                    </div>

                    <!-- Request Stats -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">24</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Total Requests</div>
                            <div class="text-green-500 text-xs">+5 this month</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-yellow-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">8</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Pending</div>
                            <div class="text-yellow-500 text-xs">Awaiting review</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">12</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Approved</div>
                            <div class="text-green-500 text-xs">50% approval rate</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">4</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Rejected</div>
                            <div class="text-red-500 text-xs">16.7% rejection rate</div>
                        </div>
                    </div>

                    <!-- Requests List -->
                    <div class="space-y-4 lg:gap-6">
                        @foreach ($requests as $request)
                            <div
                                class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div
                                                class="w-12 h-12 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold">
                                                {{ substr($request['company'] ?? ($request['requester'] ?? 'CO'), 0, 2) }}
                                            </div>
                                            <div>
                                                <h3 class="text-gray-900 dark:text-white font-semibold">
                                                    {{ $request['company'] ?? ($request['requester'] ?? 'Unknown Company') }}
                                                </h3>
                                                <p class="text-gray-600 dark:text-slate-400 text-sm">
                                                    {{ $request['category'] ?? ($request['type'] ?? 'N/A') }}</p>
                                            </div>
                                        </div>
                                        <p class="text-gray-700 dark:text-slate-300 text-sm mb-3">
                                            {{ $request['message'] ?? ($request['description'] ?? '') }}</p>
                                        <div class="flex items-center gap-4 text-xs text-gray-600 dark:text-slate-400">
                                            <span>Request ID: {{ $request['id'] }}</span>
                                            <span>Type: {{ $request['type'] }}</span>
                                            <span>Date: {{ $request['date'] }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-end gap-2">
                                        <span
                                            class="inline-block px-3 py-1 rounded-md text-xs {{ $request['statusColor'] }}">
                                            {{ $request['status'] }}
                                        </span>
                                        @if ($request['status'] === 'Pending')
                                            <div class="flex gap-2">
                                                <button onclick="approveRequest('{{ $request['id'] }}')"
                                                    class="px-3 py-1 bg-green-500/20 hover:bg-green-500/30 text-green-400 rounded-lg text-xs transition-colors">Approve</button>
                                                <button onclick="rejectRequest('{{ $request['id'] }}')"
                                                    class="px-3 py-1 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg text-xs transition-colors">Reject</button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tendensiya Tab Content -->
                <div id="content-tendensiya" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Tendensiya</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Məhsul elanları və tendensiyalar</p>
                        </div>
                        <button onclick="openNewAnnouncementModal()"
                            class="flex items-center gap-2 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="text-sm">Yeni Elan</span>
                        </button>
                    </div>

                    <!-- Search and Filter -->
                    <div class="mb-6 flex flex-col sm:flex-row gap-4">
                        <div class="relative flex-1">
                            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 dark:text-slate-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" placeholder="Məhsul axtar..."
                                oninput="searchAnnouncements(this.value)"
                                class="w-full pl-10 pr-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500" />
                        </div>
                        <select onchange="filterAnnouncements(this.value)"
                            class="px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                            <option value="all">Bütün Kateqoriyalar</option>
                            <option value="Software">Software</option>
                            <option value="Hardware">Hardware</option>
                            <option value="Services">Services</option>
                        </select>
                    </div>

                    <!-- Product Announcements Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
                        @foreach ($productAnnouncements as $announcement)
                            <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6 hover:shadow-lg transition-shadow announcement-card"
                                data-category="{{ $announcement['category'] }}">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold">
                                            {{ substr($announcement['company'], 0, 2) }}
                                        </div>
                                        <div>
                                            <h3 class="text-gray-900 dark:text-white font-semibold text-sm">
                                                {{ $announcement['company'] }}</h3>
                                            <p class="text-gray-600 dark:text-slate-400 text-xs">
                                                {{ $announcement['date'] }}
                                            </p>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-block px-3 py-1 rounded-md text-xs {{ $announcement['statusColor'] }}">
                                        {{ $announcement['status'] }}
                                    </span>
                                </div>

                                <div class="mb-4">
                                    <h4 class="text-gray-900 dark:text-white font-semibold mb-2">
                                        {{ $announcement['product'] }}</h4>
                                    <p class="text-gray-600 dark:text-slate-400 text-sm mb-3 line-clamp-2">
                                        {{ $announcement['description'] }}</p>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="px-2 py-1 bg-purple-500/20 text-purple-400 rounded text-xs">{{ $announcement['category'] }}</span>
                                        <span class="text-gray-900 dark:text-white font-semibold text-sm">
                                            {{ $announcement['price'] }}</span>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-slate-800">
                                    <div class="flex items-center gap-4 text-xs text-gray-600 dark:text-slate-400">
                                        <div class="flex items-center gap-1"
                                            data-announcement-id="{{ $announcement['id'] }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>{{ $announcement['views'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                            <span class="interest-count">{{ $announcement['interests'] }}</span>
                                        </div>
                                    </div>
                                    <div class="flex gap-2 flex-wrap">
                                        <button onclick="viewAnnouncement('{{ $announcement['id'] }}')"
                                            class="px-3 py-1.5 bg-pink-500/20 hover:bg-pink-500/30 text-pink-400 rounded-lg text-xs transition-colors"
                                            title="Ətraflı məlumat">
                                            Ətraflı
                                        </button>
                                        <button onclick="showInterest('{{ $announcement['id'] }}')"
                                            class="px-3 py-1.5 bg-blue-500/20 hover:bg-blue-500/30 text-blue-400 rounded-lg text-xs transition-colors"
                                            title="Maraq göstər">
                                            Maraqlı
                                        </button>
                                        <button onclick="shareAnnouncement('{{ $announcement['id'] }}')"
                                            class="px-3 py-1.5 bg-green-500/20 hover:bg-green-500/30 text-green-400 rounded-lg text-xs transition-colors"
                                            title="Paylaş">
                                            <svg class="w-3 h-3 inline" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Empty State -->
                    <div id="emptyAnnouncements" class="hidden text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-slate-500 mb-4" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        <p class="text-gray-600 dark:text-slate-400">Heç bir elan tapılmadı</p>
                    </div>
                </div>

                <!-- Feedback Tab Content -->
                <div id="content-feedback" class="content-tab hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-gray-900 dark:text-white text-lg font-semibold">Feedback</h2>
                            <p class="text-gray-600 dark:text-slate-400 text-sm">Məhsul və xidmətlər üzrə rəylər</p>
                        </div>
                        <button onclick="openNewFeedbackModal()"
                            class="flex items-center gap-2 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="text-sm">Yeni Feedback</span>
                        </button>
                    </div>

                    <!-- Feedback Stats -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-yellow-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">
                                {{ count($feedbacks) }}</div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Ümumi Feedback</div>
                            <div class="text-green-500 text-xs">+{{ count($feedbacks) }} bu ay</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">
                                {{ number_format(array_sum(array_column($feedbacks, 'rating')) / count($feedbacks), 1) }}
                            </div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Orta Reytinq</div>
                            <div class="text-green-500 text-xs">5 ulduz sistemində</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">
                                {{ count(array_filter($feedbacks, fn($f) => $f['verified'])) }}
                            </div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">Təsdiqlənmiş</div>
                            <div class="text-blue-500 text-xs">
                                {{ round((count(array_filter($feedbacks, fn($f) => $f['verified'])) / count($feedbacks)) * 100) }}%
                                təsdiq</div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6">
                            <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                </svg>
                            </div>
                            <div class="text-gray-900 dark:text-white text-2xl mb-1 font-semibold">
                                {{ count(array_filter($feedbacks, fn($f) => $f['rating'] == 5)) }}
                            </div>
                            <div class="text-gray-600 dark:text-slate-400 text-sm mb-2">5 Ulduzlu</div>
                            <div class="text-purple-500 text-xs">Mükəmməl rəylər</div>
                        </div>
                    </div>

                    <!-- Search and Filter -->
                    <div class="mb-6 flex flex-col sm:flex-row gap-4">
                        <div class="relative flex-1">
                            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 dark:text-slate-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" placeholder="Feedback axtar..."
                                oninput="searchFeedbacks(this.value)"
                                class="w-full pl-10 pr-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-500 dark:text-slate-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500" />
                        </div>
                        <select onchange="filterFeedbacks(this.value)"
                            class="px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                            <option value="all">Bütün Reytinqlər</option>
                            <option value="5">5 Ulduz</option>
                            <option value="4">4 Ulduz</option>
                            <option value="3">3 Ulduz</option>
                            <option value="2">2 Ulduz</option>
                            <option value="1">1 Ulduz</option>
                        </select>
                        <select onchange="filterFeedbacksByVerified(this.value)"
                            class="px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                            <option value="all">Hamısı</option>
                            <option value="verified">Təsdiqlənmiş</option>
                            <option value="unverified">Təsdiqlənməmiş</option>
                        </select>
                    </div>

                    <!-- Feedbacks List -->
                    <div class="space-y-4 lg:gap-6">
                        @foreach ($feedbacks as $feedback)
                            <div class="feedback-card bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-5 lg:p-6"
                                data-rating="{{ $feedback['rating'] }}"
                                data-verified="{{ $feedback['verified'] ? 'true' : 'false' }}"
                                data-feedback-id="{{ $feedback['id'] }}">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-start gap-4 flex-1">
                                        <div
                                            class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold flex-shrink-0">
                                            {{ substr($feedback['user'], 0, 2) }}
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <h3 class="text-gray-900 dark:text-white font-semibold text-sm">
                                                    {{ $feedback['user'] }}</h3>
                                                @if ($feedback['verified'])
                                                    <svg class="w-4 h-4 text-blue-500" fill="currentColor"
                                                        viewBox="0 0 20 20" title="Təsdiqlənmiş">
                                                        <path fill-rule="evenodd"
                                                            d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <p class="text-gray-600 dark:text-slate-400 text-xs mb-2">
                                                {{ $feedback['user_company'] }}</p>
                                            <div class="flex items-center gap-2">
                                                <div class="flex items-center">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <svg class="w-4 h-4 {{ $i <= $feedback['rating'] ? 'text-yellow-400' : 'text-gray-300 dark:text-slate-600' }}"
                                                            fill="currentColor" viewBox="0 0 20 20">
                                                            <path
                                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                        </svg>
                                                    @endfor
                                                </div>
                                                <span
                                                    class="text-xs text-gray-500 dark:text-slate-500">{{ $feedback['date'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="mb-2">
                                        <span class="text-xs text-gray-500 dark:text-slate-500">Məhsul:</span>
                                        <span class="text-sm text-gray-700 dark:text-slate-300 font-medium ml-1">
                                            {{ $feedback['product'] }}
                                        </span>
                                        <span class="text-xs text-gray-500 dark:text-slate-500 ml-2">by</span>
                                        <span class="text-sm text-gray-700 dark:text-slate-300 ml-1">
                                            {{ $feedback['company'] }}
                                        </span>
                                    </div>
                                    <p class="text-gray-700 dark:text-slate-300 text-sm leading-relaxed">
                                        {{ $feedback['comment'] }}
                                    </p>
                                </div>

                                <div
                                    class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-slate-800">
                                    <span class="text-xs text-gray-500 dark:text-slate-500">Feedback ID:
                                        {{ $feedback['id'] }}</span>
                                    <div class="flex gap-2 flex-wrap">
                                        <button onclick="viewFeedbackDetails('{{ $feedback['id'] }}')"
                                            class="px-3 py-1.5 bg-pink-500/20 hover:bg-pink-500/30 text-pink-400 rounded-lg text-xs transition-colors"
                                            title="Ətraflı məlumat">
                                            Ətraflı
                                        </button>
                                        <button onclick="likeFeedback('{{ $feedback['id'] }}')"
                                            class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 rounded-lg text-xs transition-colors flex items-center gap-1"
                                            title="Faydalı">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                            </svg>
                                            Faydalı
                                        </button>
                                        <button onclick="replyToFeedback('{{ $feedback['id'] }}')"
                                            class="px-3 py-1.5 bg-blue-500/20 hover:bg-blue-500/30 text-blue-400 rounded-lg text-xs transition-colors"
                                            title="Cavab ver">
                                            Cavab
                                        </button>
                                        @if (!$feedback['verified'])
                                            <button onclick="verifyFeedback('{{ $feedback['id'] }}')"
                                                class="px-3 py-1.5 bg-green-500/20 hover:bg-green-500/30 text-green-400 rounded-lg text-xs transition-colors"
                                                title="Təsdiqlə">
                                                Təsdiqlə
                                            </button>
                                        @endif
                                        <button onclick="editFeedback('{{ $feedback['id'] }}')"
                                            class="px-3 py-1.5 bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-400 rounded-lg text-xs transition-colors"
                                            title="Redaktə et">
                                            <svg class="w-3 h-3 inline" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button onclick="deleteFeedback('{{ $feedback['id'] }}')"
                                            class="px-3 py-1.5 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg text-xs transition-colors"
                                            title="Sil">
                                            <svg class="w-3 h-3 inline" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <button onclick="reportFeedback('{{ $feedback['id'] }}')"
                                            class="px-3 py-1.5 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg text-xs transition-colors"
                                            title="Şikayət et">
                                            Şikayət
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Empty State -->
                    <div id="emptyFeedbacks" class="hidden text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-slate-500 mb-4" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                        <p class="text-gray-600 dark:text-slate-400">Heç bir feedback tapılmadı</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modals -->
    @include('dashboard.modals.business-modals')

    @push('head')
        <link rel="stylesheet" href="{{ asset('css/business.css') }}">
    @endpush

    @push('scripts')
        <script src="{{ asset('js/theme.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            // Pass conversation messages to JavaScript
            window.allChatMessages = @json($allChatMessages);
            window.conversations = @json($conversations);
            // Pass B2B companies data to JavaScript
            window.b2bCompanies = @json($b2bCompanies);
            // Pass product announcements data to JavaScript
            window.productAnnouncements = @json($productAnnouncements);
            // Pass feedbacks data to JavaScript
            window.feedbacks = @json($feedbacks);
            // Pass orders data to JavaScript
            window.orders = @json($orders);
            // Pass requests data to JavaScript
            window.requests = @json($requests);
            // Pass products data to JavaScript
            window.products = @json($products);
        </script>
        <script src="{{ asset('js/business.js') }}"></script>
    @endpush
@endsection
