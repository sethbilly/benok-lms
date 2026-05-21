<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Enrollment Management</h2>
        <p class="text-sm text-gray-500">Approve or reject student enrollment requests</p>
    </div>

    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by student or course..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none" />
        </div>
        <select wire:model.live="statusFilter" class="rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    {{-- Bulk Action Bar --}}
    @if(count($selected) > 0)
        <div class="mb-4 flex items-center justify-between rounded-xl bg-brand-50 border border-brand-200 px-5 py-3">
            <p class="text-sm font-medium text-brand-800">{{ count($selected) }} enrollment(s) selected</p>
            <div class="flex items-center gap-3">
                @if(auth()->user()->hasPermission('enrollments.bulk_approve'))
                    <button wire:click="bulkApprove" wire:confirm="Approve {{ count($selected) }} selected enrollment(s)?" class="rounded-lg bg-green-600 px-4 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-green-700 transition">Approve Selected</button>
                @endif
                @if(auth()->user()->hasPermission('enrollments.bulk_reject'))
                    <button wire:click="bulkReject" wire:confirm="Reject {{ count($selected) }} selected enrollment(s)?" class="rounded-lg bg-red-600 px-4 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-red-700 transition">Reject Selected</button>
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
                        <input wire:model.live="selectAll" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500" title="Select all pending" />
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Course</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Progress</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($enrollments as $enrollment)
                    <tr class="hover:bg-gray-50 transition {{ in_array($enrollment->id, $selected) ? 'bg-brand-50/50' : '' }}">
                        <td class="w-12 px-4 py-4">
                            @if($enrollment->status === 'pending')
                                <input wire:model.live="selected" type="checkbox" value="{{ $enrollment->id }}" class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500" />
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $enrollment->student->name ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $enrollment->student->student_number ?? $enrollment->student->email ?? '' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">{{ $enrollment->course->title ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $enrollment->course->code ?? '' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                {{ $enrollment->status === 'approved' ? 'bg-green-100 text-green-700' : ($enrollment->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-20 rounded-full bg-gray-200 overflow-hidden">
                                    <div class="h-full rounded-full bg-brand-600" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500">{{ $enrollment->progress_percentage }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">{{ $enrollment->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            @if($enrollment->status === 'pending')
                                @if(auth()->user()->hasPermission('enrollments.approve'))
                                    <button wire:click="approve({{ $enrollment->id }})" class="text-green-600 hover:text-green-800 mr-2" title="Approve Enrollment">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                @endif
                                @if(auth()->user()->hasPermission('enrollments.reject'))
                                    <button wire:click="reject({{ $enrollment->id }})" class="text-red-600 hover:text-red-800" title="Reject Enrollment">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                @endif
                            @elseif($enrollment->status === 'approved')
                                <span class="text-xs text-gray-400">Approved by {{ $enrollment->approver->name ?? 'System' }}</span>
                            @else
                                <span class="text-xs text-gray-400">Rejected</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-400">No enrollments found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="border-t px-6 py-3">{{ $enrollments->links() }}</div>
    </div>
</div>
