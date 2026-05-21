<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Student Registrations</h2>
        <p class="text-sm text-gray-500">Review and approve self-registered students</p>
    </div>

    {{-- Generated Credentials Modal --}}
    @if(count($approvedCredentials) > 0)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl mx-4">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Generated Credentials</h3>
                        <p class="text-xs text-gray-500">Copy these credentials now — passwords cannot be retrieved later</p>
                    </div>
                </div>
                <div class="max-h-80 overflow-y-auto space-y-3">
                    @foreach($approvedCredentials as $cred)
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-3">
                            <p class="text-sm font-medium text-gray-900">{{ $cred['name'] }}</p>
                            <div class="mt-1 grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <span class="text-gray-500">Email:</span>
                                    <span class="font-mono text-gray-900">{{ $cred['email'] }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Password:</span>
                                    <span class="font-mono font-bold text-brand-700">{{ $cred['password'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 flex justify-end">
                    <button wire:click="dismissCredentials" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700 transition">Done</button>
                </div>
            </div>
        </div>
    @endif

    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by name or email..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none" />
        </div>
        <select wire:model.live="statusFilter" class="rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
            <option value="">All Statuses</option>
            <option value="pending">Pending ({{ $pendingCount }})</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    {{-- Bulk Action Bar --}}
    @if(count($selected) > 0)
        <div class="mb-4 flex items-center justify-between rounded-xl bg-brand-50 border border-brand-200 px-5 py-3">
            <p class="text-sm font-medium text-brand-800">{{ count($selected) }} student(s) selected</p>
            <div class="flex items-center gap-3">
                @if(auth()->user()->hasPermission('student_approvals.bulk_approve'))
                    <button wire:click="bulkApprove" wire:confirm="Approve {{ count($selected) }} selected student(s)? This will generate passwords and activate their accounts." class="rounded-lg bg-green-600 px-4 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-green-700 transition">Approve Selected</button>
                @endif
                @if(auth()->user()->hasPermission('student_approvals.bulk_reject'))
                    <button wire:click="bulkReject" wire:confirm="Reject {{ count($selected) }} selected student(s)?" class="rounded-lg bg-red-600 px-4 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-red-700 transition">Reject Selected</button>
                @endif
                <button wire:click="$set('selected', [])" class="text-xs text-gray-600 hover:text-gray-800 font-medium">Clear</button>
            </div>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="w-12 px-4 py-3">
                        @if($statusFilter === 'pending' || $statusFilter === '')
                            <input wire:model.live="selectAll" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500" title="Select all pending" />
                        @endif
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Registered</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($students as $student)
                    <tr class="hover:bg-gray-50 transition {{ in_array($student->id, $selected) ? 'bg-brand-50/50' : '' }}">
                        <td class="w-12 px-4 py-4">
                            @if($student->registration_status === 'pending')
                                <input wire:model.live="selected" type="checkbox" value="{{ $student->id }}" class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500" />
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $student->name }}</p>
                            @if($student->student_number)
                                <p class="text-xs text-gray-500">{{ $student->student_number }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $student->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $student->phone ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                {{ $student->registration_status === 'approved' ? 'bg-green-100 text-green-700' : ($student->registration_status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                {{ ucfirst($student->registration_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">{{ $student->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4 text-right">
                            @if($student->registration_status === 'pending')
                                @if(auth()->user()->hasPermission('student_approvals.approve'))
                                    <button wire:click="approve({{ $student->id }})" class="text-green-600 hover:text-green-800 mr-2" title="Approve Student">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                @endif
                                @if(auth()->user()->hasPermission('student_approvals.reject'))
                                    <button wire:click="reject({{ $student->id }})" class="text-red-600 hover:text-red-800" title="Reject Student">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                @endif
                            @elseif($student->registration_status === 'approved')
                                <span class="text-xs text-gray-400">Approved</span>
                            @else
                                <span class="text-xs text-gray-400">Rejected</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-400">No student registrations found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="border-t px-6 py-3">{{ $students->links() }}</div>
    </div>
</div>
