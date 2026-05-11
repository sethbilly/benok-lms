<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-xl font-bold text-white shadow-lg">B</div>
            <h2 class="mt-4 text-2xl font-bold text-gray-900">Set Your Password</h2>
            <p class="mt-1 text-sm text-gray-500">You must set a new password before continuing</p>
        </div>

        <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-gray-900/5">
            <div class="mb-5 rounded-lg bg-amber-50 border border-amber-200 p-3 text-sm text-amber-800">
                <strong>Action Required:</strong> For security, please create a new password to replace the temporary one provided.
            </div>
            <form wire:submit="resetPassword" class="space-y-5">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                    <input wire:model="password" id="password" type="password"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                    <ul class="mt-2 space-y-1 text-xs text-gray-500">
                        <li>At least 8 characters long</li>
                        <li>At least one uppercase letter (A-Z)</li>
                        <li>At least one lowercase letter (a-z)</li>
                        <li>At least one number (0-9)</li>
                    </ul>
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                    <input wire:model="password_confirmation" id="password_confirmation" type="password"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                </div>

                <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <span wire:loading.remove wire:target="resetPassword">Set Password</span>
                    <span wire:loading wire:target="resetPassword">Saving...</span>
                </button>
            </form>
        </div>
    </div>
</div>
