<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>GSG Classroom - Learning Made Easy</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
        @vite(['resources/css/app.css'])
        <style>
            * {
                scroll-behavior: smooth;
            }
            
            html {
                scroll-behavior: smooth;
            }
            
            .hero-gradient {
                background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 50%, #ef4444 100%);
            }
            
            .floating {
                animation: floating 3s ease-in-out infinite;
            }
            
            @keyframes floating {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            
            .card-hover {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            .card-hover:hover {
                transform: translateY(-8px);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            }
            
            .pulse-text {
                background: linear-gradient(90deg, #0ea5e9, #ef4444, #0ea5e9);
                background-size: 200% auto;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: shine 3s linear infinite;
            }
            
            @keyframes shine {
                to {
                    background-position: 200% center;
                }
            }
        </style>
    </head>
    <body class="antialiased">
        <!-- Navigation -->
        <nav class="fixed w-full top-0 z-50 bg-white bg-opacity-95 backdrop-blur-md shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-sky-500 to-red-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-book-open text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900">GSG Classroom</span>
                    </div>
                    
                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 transition">
                                    {{ __('Log in') }}
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-sky-500 to-blue-600 text-white rounded-lg hover:shadow-lg transition">
                                        {{ __('Register') }}
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative min-h-screen hero-gradient text-white flex items-center justify-center overflow-hidden pt-16">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-20 left-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-3xl floating"></div>
                <div class="absolute top-40 right-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-3xl floating" style="animation-delay: 2s;"></div>
            </div>
            
            <div class="relative z-10 max-w-5xl mx-auto px-4 text-center">
                <h1 class="text-6xl md:text-7xl font-bold mb-6 leading-tight">
                    {{ __('Learn Together,') }}<br/>
                    <span class="pulse-text">{{ __('Grow Together') }}</span>
                </h1>
                
                <p class="text-xl md:text-2xl text-white text-opacity-90 mb-8 max-w-2xl mx-auto">
                    {{ __('An innovative learning management system designed for modern classrooms. Connect, collaborate, and succeed together.') }}
                </p>
                
                <div class="flex flex-col md:flex-row gap-4 justify-center mb-12">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-blue-600 font-bold rounded-lg hover:shadow-2xl transition transform hover:scale-105">
                        {{ __('Get Started') }}
                    </a>
                    <a href="#features" class="px-8 py-4 bg-white bg-opacity-20 text-white font-bold rounded-lg border border-white hover:bg-opacity-30 transition">
                        {{ __('Learn More') }}
                    </a>
                </div>

                <!-- Floating Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-16">
                    <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-2xl p-6 border border-white border-opacity-20">
                        <div class="text-4xl mb-2">📚</div>
                        <p class="font-semibold">{{ __('Easy Access') }}</p>
                    </div>
                    <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-2xl p-6 border border-white border-opacity-20">
                        <div class="text-4xl mb-2">🤝</div>
                        <p class="font-semibold">{{ __('Collaboration') }}</p>
                    </div>
                    <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-2xl p-6 border border-white border-opacity-20">
                        <div class="text-4xl mb-2">📊</div>
                        <p class="font-semibold">{{ __('Analytics') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-20 bg-gray-50">
            <div class="max-w-6xl mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center text-gray-900 mb-16">
                    {{ __('Powerful Features') }}
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature Card 1 -->
                    <div class="card-hover bg-white rounded-xl p-8 shadow-card">
                        <div class="w-16 h-16 bg-gradient-to-br from-sky-100 to-sky-200 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-chalkboard-user text-2xl text-sky-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('Virtual Classrooms') }}</h3>
                        <p class="text-gray-600">{{ __('Create and manage multiple classrooms with ease. Organize your courses and content efficiently.') }}</p>
                    </div>

                    <!-- Feature Card 2 -->
                    <div class="card-hover bg-white rounded-xl p-8 shadow-card">
                        <div class="w-16 h-16 bg-gradient-to-br from-red-100 to-red-200 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-tasks text-2xl text-red-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('Assignments & Tasks') }}</h3>
                        <p class="text-gray-600">{{ __('Create assignments, set deadlines, and track submissions easily. Keep students engaged and organized.') }}</p>
                    </div>

                    <!-- Feature Card 3 -->
                    <div class="card-hover bg-white rounded-xl p-8 shadow-card">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-purple-200 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-users text-2xl text-purple-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('Collaboration Tools') }}</h3>
                        <p class="text-gray-600">{{ __('Comment, discuss, and collaborate in real-time. Foster a community of active learners.') }}</p>
                    </div>

                    <!-- Feature Card 4 -->
                    <div class="card-hover bg-white rounded-xl p-8 shadow-card">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-100 to-green-200 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-chart-line text-2xl text-green-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('Progress Tracking') }}</h3>
                        <p class="text-gray-600">{{ __('Monitor student progress with detailed analytics and insights. Identify areas for improvement.') }}</p>
                    </div>

                    <!-- Feature Card 5 -->
                    <div class="card-hover bg-white rounded-xl p-8 shadow-card">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-bell text-2xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('Smart Notifications') }}</h3>
                        <p class="text-gray-600">{{ __('Stay updated with intelligent notifications. Never miss important announcements or deadlines.') }}</p>
                    </div>

                    <!-- Feature Card 6 -->
                    <div class="card-hover bg-white rounded-xl p-8 shadow-card">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-100 to-orange-200 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-lock text-2xl text-orange-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('Secure & Reliable') }}</h3>
                        <p class="text-gray-600">{{ __('Your data is safe and secure. Enterprise-grade security with automatic backups.') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-primary text-white">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">{{ __('Ready to Transform Education?') }}</h2>
                <p class="text-xl text-white text-opacity-90 mb-8">{{ __('Join thousands of educators and students using GSG Classroom to enhance learning.') }}</p>
                <a href="{{ route('register') }}" class="inline-block px-10 py-4 bg-white text-blue-600 font-bold rounded-lg hover:shadow-2xl transition transform hover:scale-105">
                    {{ __('Start Your Journey Now') }}
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-400 py-12">
            <div class="max-w-6xl mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <h3 class="text-white font-bold mb-4">{{ __('About') }}</h3>
                        <p class="text-sm">{{ __('GSG Classroom is dedicated to revolutionizing education through technology.') }}</p>
                    </div>
                    <div>
                        <h3 class="text-white font-bold mb-4">{{ __('Product') }}</h3>
                        <ul class="text-sm space-y-2">
                            <li><a href="#" class="hover:text-white transition">{{ __('Features') }}</a></li>
                            <li><a href="#" class="hover:text-white transition">{{ __('Pricing') }}</a></li>
                            <li><a href="#" class="hover:text-white transition">{{ __('Security') }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-white font-bold mb-4">{{ __('Company') }}</h3>
                        <ul class="text-sm space-y-2">
                            <li><a href="#" class="hover:text-white transition">{{ __('About Us') }}</a></li>
                            <li><a href="#" class="hover:text-white transition">{{ __('Blog') }}</a></li>
                            <li><a href="#" class="hover:text-white transition">{{ __('Contact') }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-white font-bold mb-4">{{ __('Connect') }}</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="hover:text-white transition"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="hover:text-white transition"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="hover:text-white transition"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-800 pt-8 text-center text-sm">
                    <p>&copy; 2024 GSG Classroom. {{ __('All rights reserved.') }}</p>
                </div>
            </div>
        </footer>
    </body>
</html>
