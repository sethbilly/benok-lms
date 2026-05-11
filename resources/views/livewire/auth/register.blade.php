<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-xl font-bold text-white shadow-lg">B</div>
            <h2 class="mt-4 text-2xl font-bold text-gray-900">Student Registration</h2>
            <p class="mt-1 text-sm text-gray-500">Register to join Benok LMS</p>
        </div>

        @if($submitted)
            <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-gray-900/5 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Registration Submitted</h3>
                <p class="text-sm text-gray-600 mb-4">Your registration is pending administrator approval. You will receive your login credentials once approved.</p>
                <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Go to Login</a>
            </div>
        @else
            <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-gray-900/5">
                <div class="mb-5 rounded-lg bg-amber-50 border border-amber-200 p-3 text-sm text-amber-800">
                    <strong>Note:</strong> Your registration will be reviewed by an administrator. Login credentials will be provided upon approval.
                </div>
                <form wire:submit="register" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                            <input wire:model="first_name" id="first_name" type="text"
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                            @error('first_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                            <input wire:model="last_name" id="last_name" type="text"
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                            @error('last_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input wire:model="email" id="email" type="email"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone <span class="text-gray-400 font-normal">(optional)</span></label>
                        <input wire:model="phone" id="phone" type="tel"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <span wire:loading.remove wire:target="register">Submit Registration</span>
                        <span wire:loading wire:target="register">Submitting...</span>
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Sign in</a>
                </p>
            </div>
        @endif

        <p class="mt-6 text-center text-xs text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-gray-600">&larr; Back to home</a>
        </p>
    </div>
</div>
