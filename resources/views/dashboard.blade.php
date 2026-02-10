<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l4-4m0 0l4 4m-4-4v4m0-11l-4 4m4-4l4-4" />
            </svg>
            <h2 class="font-semibold text-2xl leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Card -->
        <div class="mb-8">
            <div class="relative overflow-hidden rounded-xl shadow-lg card-elevated bg-white">
                <div class="absolute inset-0 bg-gradient-primary opacity-10"></div>
                <div class="relative p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">
                                {{ __("Welcome back!") }}
                            </h3>
                            <p class="text-gray-600 text-lg">
                                {{ __("You're logged in successfully. Ready to explore your classrooms?") }}
                            </p>
                        </div>
                        <div class="hidden md:block">
                            <svg class="w-24 h-24 text-primary-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card-elevated bg-white rounded-xl p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('Active Classrooms') }}</p>
                        <p class="text-3xl font-bold text-primary-600 mt-2">0</p>
                    </div>
                    <div class="bg-primary-100 rounded-full p-4">
                        <svg class="w-6 h-6 text-primary-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 13H4c-.55 0-1 .45-1 1v6c0 .55.45 1 1 1h16c.55 0 1-.45 1-1v-6c0-.55-.45-1-1-1zm0-8H4c-.55 0-1 .45-1 1v6h18V6c0-.55-.45-1-1-1z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-elevated bg-white rounded-xl p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('Pending Tasks') }}</p>
                        <p class="text-3xl font-bold text-accent-600 mt-2">0</p>
                    </div>
                    <div class="bg-accent-100 rounded-full p-4">
                        <svg class="w-6 h-6 text-accent-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-elevated bg-white rounded-xl p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('Messages') }}</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2">0</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-4">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm13 6H6v-2h13v2zm0-4H6V7h13v4z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-card p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-6">{{ __('Quick Actions') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="#" class="group relative overflow-hidden rounded-lg p-6 bg-gradient-to-br from-primary-50 to-primary-100 hover:shadow-lg transition-all duration-300">
                    <div class="relative z-10">
                        <svg class="w-8 h-8 text-primary-600 mb-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                        </svg>
                        <p class="font-semibold text-gray-900">{{ __('Create Classroom') }}</p>
                    </div>
                </a>

                <a href="#" class="group relative overflow-hidden rounded-lg p-6 bg-gradient-to-br from-accent-50 to-accent-100 hover:shadow-lg transition-all duration-300">
                    <div class="relative z-10">
                        <svg class="w-8 h-8 text-accent-600 mb-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 13h-5v5h-2v-5H6v-2h5V6h2v5h5v2z"/>
                        </svg>
                        <p class="font-semibold text-gray-900">{{ __('New Classwork') }}</p>
                    </div>
                </a>

                <a href="#" class="group relative overflow-hidden rounded-lg p-6 bg-gradient-to-br from-blue-50 to-blue-100 hover:shadow-lg transition-all duration-300">
                    <div class="relative z-10">
                        <svg class="w-8 h-8 text-blue-600 mb-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-5.04-6.71l-2.75 3.54 2.63 3.63c.2.27.6.35.9.15.25-.2.3-.6.1-.9l-2.36-3.23 2.38-3.06c.2-.27.15-.67-.1-.87-.28-.2-.67-.15-.87.12z"/>
                        </svg>
                        <p class="font-semibold text-gray-900">{{ __('View Submissions') }}</p>
                    </div>
                </a>

                <a href="#" class="group relative overflow-hidden rounded-lg p-6 bg-gradient-to-br from-green-50 to-green-100 hover:shadow-lg transition-all duration-300">
                    <div class="relative z-10">
                        <svg class="w-8 h-8 text-green-600 mb-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                        </svg>
                        <p class="font-semibold text-gray-900">{{ __('More Options') }}</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
