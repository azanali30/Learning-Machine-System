<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>EduManage Pro - Modern Learning Management System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Enhanced Modern Styles -->
        <style>
            :root {
                --primary-50: #f0f9ff;
                --primary-100: #e0f2fe;
                --primary-200: #bae6fd;
                --primary-300: #7dd3fc;
                --primary-400: #38bdf8;
                --primary-500: #0ea5e9;
                --primary-600: #0284c7;
                --primary-700: #0369a1;
                --primary-800: #075985;
                --primary-900: #0c4a6e;

                --success-500: #10b981;
                --warning-500: #f59e0b;
                --error-500: #ef4444;
                --danger-500: #ef4444;

                --glass-bg: rgba(255, 255, 255, 0.25);
                --glass-border: rgba(255, 255, 255, 0.18);
                --shadow-glass: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            }

            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                position: relative;
            }

            body::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background:
                    radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                    radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
                z-index: -1;
                animation: backgroundShift 20s ease-in-out infinite;
            }

            @keyframes backgroundShift {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.8; }
            }

            .glass-effect {
                background: var(--glass-bg);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid var(--glass-border);
                box-shadow: var(--shadow-glass);
            }
            
            .card-modern {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 20px;
                box-shadow:
                    0 20px 25px -5px rgba(0, 0, 0, 0.1),
                    0 10px 10px -5px rgba(0, 0, 0, 0.04),
                    inset 0 1px 0 rgba(255, 255, 255, 0.1);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .card-modern:hover {
                transform: translateY(-5px);
                box-shadow:
                    0 25px 50px -12px rgba(0, 0, 0, 0.25),
                    0 20px 25px -5px rgba(0, 0, 0, 0.1),
                    inset 0 1px 0 rgba(255, 255, 255, 0.1);
            }

            .btn-modern {
                background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%);
                border: none;
                border-radius: 12px;
                color: white;
                font-weight: 600;
                padding: 12px 24px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
            }

            .btn-modern::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s;
            }

            .btn-modern:hover::before {
                left: 100%;
            }

            .btn-modern:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            }

            .animate-fade-in {
                animation: fadeIn 0.8s ease-out;
            }

            .animate-slide-up {
                animation: slideUp 0.8s ease-out;
            }

            .animate-slide-in {
                animation: slideIn 0.8s ease-out;
            }

            .animate-float {
                animation: float 6s ease-in-out infinite;
            }

            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }

            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(50px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateX(50px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }

            .text-gradient {
                background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-800) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .hero-gradient {
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            }
        </style>
    </head>
<body class="font-sans antialiased">
    <!-- Navigation -->
    <nav class="glass-effect sticky top-0 z-50 border-b border-white/20">
        <div class="max-w-full mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <div class="flex items-center space-x-4 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <i class="fas fa-graduation-cap text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">EduManage Pro</span>
                    </div>
                </div>
                
            @if (Route::has('login'))
                    <div class="flex items-center space-x-4">
                    @auth
                            <a href="{{ url('/dashboard') }}" class="btn-modern text-lg px-6 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-tachometer-alt mr-3"></i>
                                Dashboard
                            </a>
                    @else
                            <a href="{{ route('login') }}" class="px-6 py-3 text-lg text-white/90 hover:text-white hover:bg-white/10 rounded-2xl border-2 border-white/30 hover:border-white/50 transition-all duration-300">
                                <i class="fas fa-sign-in-alt mr-3"></i>
                                Log in
                            </a>
                        @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-modern text-lg px-6 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                    <i class="fas fa-user-plus mr-3"></i>
                                    Get Started
                                </a>
                        @endif
                    @endauth
                </div>
            @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative py-20 lg:py-32 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 to-purple-50/50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="animate-fade-in">
                    <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full border border-white/30 mb-8">
                        <i class="fas fa-star text-yellow-400 mr-2"></i>
                        <span class="text-sm font-medium text-gray-700">Trusted by 10,000+ Institutions</span>
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-bold text-white leading-tight mb-8">
                        Modern Learning
                        <span class="text-gradient bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text text-transparent">Management</span>
                        System
                    </h1>
                    <p class="mt-6 text-xl text-white/90 leading-relaxed">
                        Transform your educational institution with our cutting-edge platform.
                        Streamline administration, enhance learning experiences, and unlock powerful insights.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row gap-6">
                        @guest
                            <a href="{{ route('register') }}" class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white bg-gradient-to-r from-orange-500 to-pink-500 rounded-2xl shadow-2xl hover:shadow-orange-500/25 transition-all duration-300 transform hover:scale-105 hover:-translate-y-1">
                                <i class="fas fa-rocket mr-3 group-hover:animate-bounce"></i>
                                Start Free Trial
                                <div class="absolute inset-0 bg-gradient-to-r from-orange-600 to-pink-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            <a href="#features" class="group inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white bg-white/10 backdrop-blur-sm border-2 border-white/30 rounded-2xl hover:bg-white/20 hover:border-white/50 transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-play mr-3 group-hover:text-orange-400 transition-colors duration-300"></i>
                                Watch Demo
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-2xl hover:shadow-blue-500/25 transition-all duration-300 transform hover:scale-105 hover:-translate-y-1">
                                <i class="fas fa-tachometer-alt mr-3 group-hover:animate-pulse"></i>
                                Go to Dashboard
                                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-700 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </a>
                        @endguest
                    </div>
                </div>

                <div class="animate-slide-in lg:animate-float">
                    <div class="relative">
                        <div class="card-modern p-8 shadow-2xl">
                            <div class="flex items-center space-x-3 mb-6">
                                <div class="w-4 h-4 bg-red-500 rounded-full animate-pulse"></div>
                                <div class="w-4 h-4 bg-yellow-500 rounded-full animate-pulse" style="animation-delay: 0.2s;"></div>
                                <div class="w-4 h-4 bg-green-500 rounded-full animate-pulse" style="animation-delay: 0.4s;"></div>
                                <div class="ml-auto text-xs text-gray-500 font-medium">EduManage Pro Dashboard</div>
                            </div>
                            <div class="space-y-6">
                                <div class="h-6 bg-gradient-to-r from-blue-200 to-purple-200 rounded-xl w-3/4 animate-pulse"></div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-4 text-center border border-blue-200 hover:shadow-lg transition-all duration-300">
                                        <div class="text-3xl font-bold text-blue-600 mb-1">1,234</div>
                                        <div class="text-sm text-blue-500 font-medium">Students</div>
                                    </div>
                                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-4 text-center border border-green-200 hover:shadow-lg transition-all duration-300">
                                        <div class="text-3xl font-bold text-green-600 mb-1">94.2%</div>
                                        <div class="text-sm text-green-500 font-medium">Attendance</div>
                                    </div>
                                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-4 text-center border border-orange-200 hover:shadow-lg transition-all duration-300">
                                        <div class="text-3xl font-bold text-orange-600 mb-1">56</div>
                                        <div class="text-sm text-orange-500 font-medium">Teachers</div>
                                    </div>
                                </div>
                                <div class="h-40 bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100 rounded-2xl flex items-center justify-center border border-indigo-200 relative overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-purple-500/10"></div>
                                    <div class="relative z-10 text-center">
                                        <i class="fas fa-chart-line text-indigo-600 text-5xl mb-2"></i>
                                        <div class="text-sm text-indigo-600 font-medium">Analytics Dashboard</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-green-400 to-green-600 rounded-3xl flex items-center justify-center shadow-2xl animate-bounce">
                            <i class="fas fa-check text-white text-3xl"></i>
                        </div>
                        <div class="absolute -bottom-6 -left-6 w-20 h-20 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-3xl flex items-center justify-center shadow-2xl animate-pulse">
                            <i class="fas fa-star text-white text-2xl"></i>
                        </div>
                        <div class="absolute top-1/2 -left-4 w-16 h-16 bg-gradient-to-br from-purple-400 to-pink-500 rounded-2xl flex items-center justify-center shadow-xl animate-bounce" style="animation-delay: 1s;">
                            <i class="fas fa-graduation-cap text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-white via-blue-50/30 to-purple-50/30"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16 animate-fade-in">
                <div class="inline-flex items-center px-4 py-2 bg-blue-100 rounded-full mb-6">
                    <i class="fas fa-sparkles text-blue-600 mr-2"></i>
                    <span class="text-sm font-medium text-blue-800">Powerful Features</span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    Everything You Need to
                    <span class="text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Manage Education</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Our comprehensive platform provides all the tools administrators, teachers, and students need for success in the digital age.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 animate-slide-up">
                <!-- Student Management -->
                <div class="card-modern p-8 text-center group hover:scale-105 transition-all duration-300">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:shadow-2xl group-hover:shadow-blue-500/25 transition-all duration-300">
                        <i class="fas fa-users text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Student Management</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Comprehensive student profiles, enrollment tracking, and academic progress monitoring with real-time insights.
                    </p>
                    <div class="mt-6 flex items-center justify-center space-x-2 text-blue-600">
                        <span class="text-sm font-medium">Learn More</span>
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                    </div>
                </div>

                <!-- Attendance Tracking -->
                <div class="card group hover:shadow-medium transition-all duration-300">
                    <div class="card-body text-center">
                        <div class="w-16 h-16 bg-gradient-success rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-calendar-check text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Smart Attendance</h3>
                        <p class="text-gray-600">
                            Real-time attendance tracking with automated reports and parent notifications.
                        </p>
                    </div>
                            </div>

                <!-- Analytics -->
                <div class="card group hover:shadow-medium transition-all duration-300">
                    <div class="card-body text-center">
                        <div class="w-16 h-16 bg-gradient-warning rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Advanced Analytics</h3>
                        <p class="text-gray-600">
                            Detailed insights and reports to make data-driven educational decisions.
                        </p>
                                </div>
                            </div>

                <!-- Teacher Tools -->
                <div class="card group hover:shadow-medium transition-all duration-300">
                    <div class="card-body text-center">
                        <div class="w-16 h-16 bg-gradient-danger rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Teacher Dashboard</h3>
                        <p class="text-gray-600">
                            Intuitive tools for lesson planning, grade management, and student communication.
                        </p>
                    </div>
                </div>

                <!-- Mobile Access -->
                <div class="card group hover:shadow-medium transition-all duration-300">
                    <div class="card-body text-center">
                        <div class="w-16 h-16 bg-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-mobile-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Mobile Responsive</h3>
                        <p class="text-gray-600">
                            Access all features on any device with our fully responsive design.
                        </p>
                        </div>
                    </div>

                <!-- Security -->
                <div class="card group hover:shadow-medium transition-all duration-300">
                    <div class="card-body text-center">
                        <div class="w-16 h-16 bg-indigo-500 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-shield-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Enterprise Security</h3>
                        <p class="text-gray-600">
                            Bank-level security with role-based access and data encryption.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-800"></div>
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="animate-fade-in">
                <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full border border-white/30 mb-8">
                    <i class="fas fa-rocket text-white mr-2"></i>
                    <span class="text-sm font-medium text-white">Ready to Get Started?</span>
                </div>
                <h2 class="text-4xl lg:text-6xl font-bold text-white mb-6 leading-tight">
                    Transform Your
                    <span class="text-gradient bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text text-transparent">Institution</span>
                    Today
                </h2>
                <p class="text-xl text-white/90 mb-10 max-w-3xl mx-auto leading-relaxed">
                    Join thousands of educators who trust EduManage Pro to streamline their administrative tasks and enhance learning experiences.
                </p>
            </div>
            @guest
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="btn bg-white text-primary-600 hover:bg-gray-100 text-lg px-8 py-4">
                        <i class="fas fa-rocket mr-2"></i>
                        Get Started Free
                    </a>
                    <a href="{{ route('login') }}" class="btn border-2 border-white text-white hover:bg-white hover:text-primary-600 text-lg px-8 py-4">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Sign In
                    </a>
                </div>
            @else
                <a href="{{ route('dashboard') }}" class="btn bg-white text-primary-600 hover:bg-gray-100 text-lg px-8 py-4">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Go to Dashboard
                </a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-secondary-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 bg-gradient-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold">EduManage Pro</span>
                    </div>
                    <p class="text-gray-400 mb-6 max-w-md">
                        Revolutionizing education management with modern technology and intuitive design.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-github text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Product</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Demo</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Support</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Company</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">About</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    © 2024 EduManage Pro. All rights reserved.
                </p>
                <p class="text-gray-400 text-sm mt-4 md:mt-0">
                    Built with Laravel v{{ Illuminate\Foundation\Application::VERSION }}
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
    </body>
</html>
