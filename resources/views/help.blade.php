<x-layouts.app :title="'Help & User Manual'">
    <x-slot name="header">Help & User Manual</x-slot>

    @guest
        {{-- Lightweight top nav for guests --}}
        <nav class="fixed top-0 left-0 right-0 z-40 bg-white/80 backdrop-blur-lg border-b border-gray-100">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-accent-500 text-sm font-bold text-brand-900 shadow-md">C</div>
                        <span class="text-xl font-bold text-gray-900">CIMG LMS</span>
                    </a>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('help') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 bg-brand-50">Help</a>
                        <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 transition">Sign In</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-brand-700 transition">Get Started</a>
                    </div>
                </div>
            </div>
        </nav>
        <div class="pt-24"></div>
    @endguest

    <div class="mx-auto w-full max-w-5xl @guest px-4 sm:px-6 pb-16 @endguest" x-data="{ tab: '{{ auth()->check() ? (auth()->user()->isAdmin() ? 'admin' : (auth()->user()->isInstructor() ? 'instructor' : 'student')) : 'student' }}' }">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">User Manual</h1>
            <p class="mt-1 text-sm text-gray-600">Learn how to navigate CIMG LMS based on your role. Pick a role tab below to view the relevant guide.</p>
        </div>

        {{-- Role Tabs --}}
        <div class="mb-6 flex flex-wrap gap-2 border-b border-gray-200">
            <button @click="tab = 'student'" :class="tab === 'student' ? 'border-brand-600 text-brand-700' : 'border-transparent text-gray-600 hover:text-gray-900'" class="border-b-2 px-4 py-2 text-sm font-medium transition">Student</button>
            <button @click="tab = 'instructor'" :class="tab === 'instructor' ? 'border-brand-600 text-brand-700' : 'border-transparent text-gray-600 hover:text-gray-900'" class="border-b-2 px-4 py-2 text-sm font-medium transition">Instructor</button>
            <button @click="tab = 'admin'" :class="tab === 'admin' ? 'border-brand-600 text-brand-700' : 'border-transparent text-gray-600 hover:text-gray-900'" class="border-b-2 px-4 py-2 text-sm font-medium transition">Administrator</button>
            <button @click="tab = 'getting-started'" :class="tab === 'getting-started' ? 'border-brand-600 text-brand-700' : 'border-transparent text-gray-600 hover:text-gray-900'" class="border-b-2 px-4 py-2 text-sm font-medium transition">Getting Started</button>
        </div>

        {{-- Getting Started --}}
        <section x-show="tab === 'getting-started'" x-cloak class="space-y-6">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                <h2 class="text-lg font-semibold text-gray-900">Getting Started</h2>
                <ol class="mt-4 list-decimal list-inside space-y-3 text-sm text-gray-700">
                    <li><span class="font-medium">Register an account:</span> Visit the <a href="{{ route('register') }}" class="text-brand-600 hover:underline">Register</a> page and fill in your details. New student accounts require administrator approval before login.</li>
                    <li><span class="font-medium">Sign in:</span> Once approved, sign in at the <a href="{{ route('login') }}" class="text-brand-600 hover:underline">Sign In</a> page using your email and password (sent via email/SMS for first-time users).</li>
                    <li><span class="font-medium">Reset your password:</span> First-time users will be required to set a new password before continuing.</li>
                    <li><span class="font-medium">Use the sidebar:</span> After login, the left sidebar shows the navigation items relevant to your role. On mobile, tap the menu icon to open it.</li>
                    <li><span class="font-medium">Get help:</span> Click <span class="font-medium">Help</span> in the sidebar at any time to return to this manual.</li>
                </ol>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                <h2 class="text-lg font-semibold text-gray-900">Account Roles</h2>
                <ul class="mt-4 space-y-3 text-sm text-gray-700">
                    <li><span class="font-medium text-gray-900">Student:</span> Browse and enroll in courses, view materials, submit assignments.</li>
                    <li><span class="font-medium text-gray-900">Instructor:</span> Manage assigned courses, upload materials, create modules, and grade assignments.</li>
                    <li><span class="font-medium text-gray-900">Administrator:</span> Manage users, courses, pathways, enrollments, materials, roles, and approvals.</li>
                </ul>
            </div>
        </section>

        {{-- Student --}}
        <section x-show="tab === 'student'" x-cloak class="space-y-6">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                <h2 class="text-lg font-semibold text-gray-900">Student Guide</h2>
                <p class="mt-2 text-sm text-gray-600">As a student, you can browse the course catalogue, enroll in courses, view learning materials, and submit assignments.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Dashboard</h3>
                    <p class="mt-1 text-sm text-gray-600">Your starting point. Shows enrolled courses, upcoming assignments, and progress at a glance.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Browse Courses</h3>
                    <p class="mt-1 text-sm text-gray-600">Search the catalogue and click <span class="font-medium">Enroll</span> to request enrollment. An admin must approve your request.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">My Courses</h3>
                    <p class="mt-1 text-sm text-gray-600">Lists every course you are approved for. Open a course to access its modules and materials.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Assignments</h3>
                    <p class="mt-1 text-sm text-gray-600">View assignment briefs, due dates, and your grades. Submit work directly through the assignment page.</p>
                </div>
            </div>

            <div class="rounded-xl bg-amber-50 border border-amber-200 p-6">
                <h3 class="font-semibold text-amber-900">Material Viewing Rules</h3>
                <ul class="mt-2 list-disc list-inside space-y-1 text-sm text-amber-800">
                    <li>All course materials are <span class="font-medium">view-only</span>.</li>
                    <li>Downloading, printing, copying, and screen capture are not permitted.</li>
                    <li>Each viewer is watermarked with your name and email.</li>
                </ul>
            </div>
        </section>

        {{-- Instructor --}}
        <section x-show="tab === 'instructor'" x-cloak class="space-y-6">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                <h2 class="text-lg font-semibold text-gray-900">Instructor Guide</h2>
                <p class="mt-2 text-sm text-gray-600">Instructors manage assigned courses, upload materials, organise modules, and grade student work.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Dashboard</h3>
                    <p class="mt-1 text-sm text-gray-600">Snapshot of your courses, students, and pending submissions.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">My Courses</h3>
                    <p class="mt-1 text-sm text-gray-600">Select a course to manage modules and upload materials. Use <span class="font-medium">Add Module</span> to create chapters and <span class="font-medium">Upload Material</span> to attach files.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Assignments</h3>
                    <p class="mt-1 text-sm text-gray-600">Create assignments, set due dates, review submissions, and provide grades and feedback.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Material Uploads</h3>
                    <p class="mt-1 text-sm text-gray-600">Supported types: PDF, DOCX, PPTX, XLSX, MP4, MP3, WAV, AVI, MOV. Max 100&nbsp;MB per file. Materials are always view-only.</p>
                </div>
            </div>
        </section>

        {{-- Admin --}}
        <section x-show="tab === 'admin'" x-cloak class="space-y-6">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                <h2 class="text-lg font-semibold text-gray-900">Administrator Guide</h2>
                <p class="mt-2 text-sm text-gray-600">Administrators have full access to manage the platform: users, courses, pathways, enrollments, materials, roles, and approvals.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Users</h3>
                    <p class="mt-1 text-sm text-gray-600">Create, edit, deactivate users. Assign roles. Default credentials are sent via email/SMS on creation.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Students</h3>
                    <p class="mt-1 text-sm text-gray-600">Manage student records. Bulk-import via CSV using the provided template.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Pathways</h3>
                    <p class="mt-1 text-sm text-gray-600">Group related courses into structured pathways. Pathways with enrolled students cannot be deleted.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Courses</h3>
                    <p class="mt-1 text-sm text-gray-600">Create courses, assign instructors and pathways, publish or unpublish.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Enrollments</h3>
                    <p class="mt-1 text-sm text-gray-600">Approve or reject student enrollment requests. Bulk actions are supported.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Materials</h3>
                    <p class="mt-1 text-sm text-gray-600">Upload and delete course materials. All materials are view-only by design.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Roles</h3>
                    <p class="mt-1 text-sm text-gray-600">Manage roles and the granular permissions assigned to them.</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                    <h3 class="font-semibold text-gray-900">Student Approvals</h3>
                    <p class="mt-1 text-sm text-gray-600">Review pending student registrations. Approve in bulk to send credentials automatically.</p>
                </div>
            </div>
        </section>

        <div class="mt-10 rounded-xl bg-gray-50 border border-gray-200 p-6 text-sm text-gray-700">
            <span class="font-medium text-gray-900">Need more help?</span> Contact your system administrator or the CIMG support team for assistance with account issues, missing courses, or technical problems.
        </div>
    </div>
</x-layouts.app>
