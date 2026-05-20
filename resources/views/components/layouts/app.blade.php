<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'CIMG LMS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-50 font-sans antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    @auth
        <div class="flex min-h-screen">
            {{-- Mobile backdrop --}}
            <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden" style="display: none;"></div>
            {{-- Sidebar --}}
            <aside id="sidebar"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-30 w-64 transform overflow-y-auto bg-brand-900 text-white transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto">
                <div class="flex h-16 items-center justify-between px-6 border-b border-brand-700">
                    <a href="/" class="flex items-center gap-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-500 text-brand-900 text-sm font-bold">C</div>
                        <span class="text-lg font-bold">CIMG LMS</span>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-brand-300 hover:text-white" aria-label="Close sidebar">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="mt-4 space-y-1 px-3">
                    @if(auth()->user()->isAdmin())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-brand-300">Administration</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.users') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.users*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Users
                        </a>
                        <a href="{{ route('admin.pathways') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.pathways*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Pathways
                        </a>
                        <a href="{{ route('admin.courses') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.courses*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Courses
                        </a>
                        <a href="{{ route('admin.enrollments') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.enrollments*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Enrollments
                        </a>
                        <a href="{{ route('admin.materials') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.materials*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Materials
                        </a>
                        <a href="{{ route('admin.roles') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.roles*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Roles
                        </a>
<a href="{{ route('admin.student-approvals') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.student-approvals*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            Student Approvals
                        </a>
                        <a href="{{ route('admin.students') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.students*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Students
                        </a>
                    @endif

                    @if(auth()->user()->isInstructor())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-brand-300">Instructor</div>
                        <a href="{{ route('instructor.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('instructor.dashboard') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('instructor.courses') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('instructor.courses*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            My Courses
                        </a>
                        <a href="{{ route('instructor.assignments') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('instructor.assignments*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Assignments
                        </a>
                    @endif

                    @if(auth()->user()->isStudent())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-brand-300">Student</div>
                        <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('student.dashboard') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('student.courses') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('student.courses*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Browse Courses
                        </a>
                        <a href="{{ route('student.my-courses') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('student.my-courses*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            My Courses
                        </a>
                        <a href="{{ route('student.assignments') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('student.assignments*') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Assignments
                        </a>
                    @endif

                    <div class="px-3 py-2 mt-4 text-xs font-semibold uppercase tracking-wider text-brand-300">Support</div>
                    <a href="{{ route('help') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('help') ? 'bg-brand-800 text-white' : 'text-brand-100 hover:bg-brand-800 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093M12 17h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Help
                    </a>
                </nav>
            </aside>

            {{-- Main Content --}}
            <div class="flex-1 flex flex-col min-w-0">
                {{-- Top Header --}}
                <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b bg-white px-4 sm:px-6 shadow-sm">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700" aria-label="Open sidebar">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <h1 class="text-base sm:text-lg font-semibold text-gray-800 truncate">{{ $header ?? '' }}</h1>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-4">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-full bg-brand-600 flex items-center justify-center text-white text-sm font-medium flex-shrink-0">
                                {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name, 0, 1)) }}
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->roles->pluck('name')->join(', ') }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition" aria-label="Logout">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                </header>

                {{-- Page Content --}}
                <main class="flex-1 p-4 sm:p-6">
                    @if (session()->has('success'))
                        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                            {{ session('error') }}
                        </div>
                    @endif
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        {{ $slot }}
    @endauth
    @livewireScripts
</body>
</html>
