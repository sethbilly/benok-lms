<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-xl font-bold text-white shadow-lg">B</div>
            <h2 class="mt-4 text-2xl font-bold text-gray-900">
                {{ $step === 'otp' ? 'Verify your identity' : 'Welcome back' }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                {{ $step === 'otp' ? 'Enter the 6-digit code sent to your email' : 'Sign in to your Benok LMS account' }}
            </p>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-gray-900/5">
            @if($step === 'credentials')
                <form wire:submit="authenticate" class="space-y-5">
                    <div>
                        <label for="login" class="block text-sm font-medium text-gray-700">Email, Student Number, or Phone</label>
                        <input wire:model="login" id="login" type="text" placeholder="Enter your credentials"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('login') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input wire:model="password" id="password" type="password" placeholder="Enter your password"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2">
                            <input wire:model="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                            <span class="text-sm text-gray-600">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <span wire:loading.remove wire:target="authenticate">Continue</span>
                        <span wire:loading wire:target="authenticate">Sending code...</span>
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-500">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Register here</a>
                </p>
            @else
                <form wire:submit="verifyOtp" class="space-y-5">
                    <div class="rounded-lg bg-indigo-50 border border-indigo-200 p-3 text-xs text-indigo-800">
                        We've sent a 6-digit verification code to your registered email. Check your inbox (and spam folder).
                    </div>

                    <div>
                        <label for="otp" class="block text-sm font-medium text-gray-700">Verification Code</label>
                        <input wire:model="otp" id="otp" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus
                            placeholder="000000"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-3 text-center text-lg tracking-[0.5em] font-mono shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('otp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <span wire:loading.remove wire:target="verifyOtp">Verify &amp; Sign in</span>
                        <span wire:loading wire:target="verifyOtp">Verifying...</span>
                    </button>

                    <div class="flex items-center justify-between text-xs">
                        <button type="button" wire:click="backToCredentials" class="text-gray-600 hover:text-gray-900 font-medium">
                            &larr; Use different credentials
                        </button>
                        <button type="button" wire:click="resendOtp" class="text-indigo-600 hover:text-indigo-800 font-medium">
                            <span wire:loading.remove wire:target="resendOtp">Resend code</span>
                            <span wire:loading wire:target="resendOtp">Sending...</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <p class="mt-6 text-center text-xs text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-gray-600">&larr; Back to home</a>
        </p>
    </div>
</div>
