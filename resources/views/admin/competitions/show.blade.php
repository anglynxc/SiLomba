@extends('admin.layouts.app')

@section('title', $competition->title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">{{ $competition->title }}</h1>
            <p class="text-gray-600">by {{ $competition->mitra->name }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.competitions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Back</a>
            
          @if($competition->status == 'pending')
            <form method="POST" action="{{ route('admin.competitions.approve', $competition->id) }}">
                @csrf
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Approve</button>
            </form>
            <button onclick="showRejectForm()" class="bg-red-500 text-white px-4 py-2 rounded">Reject</button>
            @endif
        </div>
    </div>

    <!-- Main Info -->
    <div class="grid md:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="md:col-span-2 space-y-4">
            <!-- Poster -->
            <div class="bg-white p-4 rounded-lg shadow">
                <img src="{{ $competition->poster ?: 'https://via.placeholder.com/400x200' }}" 
                     alt="{{ $competition->title }}" class="w-full rounded">
            </div>

            <!-- Details -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold mb-3">Details</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><strong>Category:</strong> {{ $competition->category->name }}</div>
                    <div><strong>Type:</strong> {{ ucfirst($competition->type) }}</div>
                    <div><strong>Fee:</strong> Rp {{ number_format($competition->fee) }}</div>
                    <div><strong>Max Participants:</strong> {{ $competition->max_participants ?: 'Unlimited' }}</div>
                    <div><strong>Registration:</strong> 
                        {{ $competition->registration_start->format('M d, Y') }} - 
                        {{ $competition->registration_end->format('M d, Y') }}
                    </div>
                    <div><strong>Competition:</strong> 
                        @if($competition->competition_start)
                        {{ $competition->competition_start->format('M d, Y') }} - 
                        {{ $competition->competition_end->format('M d, Y') }}
                        @else
                        TBA
                        @endif
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold mb-3">Description</h3>
                <p class="text-gray-700">{{ $competition->description }}</p>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-4">
            <!-- Status Card -->
<!-- Status Card -->
<div class="bg-white p-4 rounded-lg shadow">
    <h3 class="font-bold mb-3">Status</h3>
    <div class="space-y-2 text-sm">
<div><strong>Current:</strong> 
    <span class="px-2 py-1 rounded-full 
        @if($competition->status == 'pending') bg-yellow-100 text-yellow-800
        @elseif($competition->status == 'approved') bg-green-100 text-green-800
        @elseif($competition->status == 'rejected') bg-red-100 text-red-800
        @endif">
        {{ ucfirst($competition->status) }}
    </span>
</div>
        
        @if($competition->approved_at)
        <div><strong>Approved:</strong> {{ $competition->approved_at->format('M d, Y H:i') }}</div>
        <div><strong>By:</strong> Admin</div> <!-- DISIMPLEKAN -->
        @endif
        
        @if($competition->rejected_at)
        <div><strong>Rejected:</strong> {{ $competition->rejected_at->format('M d, Y H:i') }}</div>
        <div><strong>By:</strong> Admin</div> <!-- DISIMPLEKAN -->
        @if($competition->rejection_reason)
        <div><strong>Reason:</strong> {{ $competition->rejection_reason }}</div>
        @endif
        @endif
    </div>
</div>

            <!-- Participants Card -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold mb-3">Participants</h3>
                <div class="space-y-2 text-sm">
                    <div><strong>Total:</strong> {{ $participantStats['total'] }}</div>
                    <div><strong>Approved:</strong> {{ $participantStats['approved'] }}</div>
                    <div><strong>Pending:</strong> {{ $participantStats['pending'] }}</div>
                    <div><strong>Rejected:</strong> {{ $participantStats['rejected'] }}</div>
                    
                    @if($participantStats['available_slots'] !== null)
                    <div><strong>Available Slots:</strong> {{ $participantStats['available_slots'] }}</div>
                    @endif
                    
                    @if($participantStats['is_full'])
                    <div class="text-red-600 font-bold">Competition is Full</div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold mb-3">Quick Actions</h3>
                <div class="space-y-2">
                    @if($competition->isApproved() && $competition->registrationStatus === 'open')
                    <form method="POST" action="{{ route('admin.competitions.update-status', $competition->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded text-sm">
                            Mark as Active
                        </button>
                    </form>
                    @endif

                    @if($competition->isActive())
                    <form method="POST" action="{{ route('admin.competitions.update-status', $competition->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="w-full bg-purple-500 text-white py-2 rounded text-sm">
                            Mark as Completed
                        </button>
                    </form>
                    @endif

                    @if($competition->can_be_deleted_by_admin)
                    <form method="POST" action="{{ route('admin.competitions.destroy', $competition->id) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 text-white py-2 rounded text-sm"
                                onclick="return confirm('Delete this competition?')">
                            Delete Competition
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-96">
        <h3 class="text-lg font-bold mb-4">Reject Competition</h3>
        <form method="POST" action="{{ route('admin.competitions.reject', $competition->id) }}">
            @csrf
            <textarea name="rejection_reason" placeholder="Reason for rejection (optional)" 
                      class="w-full border rounded p-2 mb-4" rows="3"></textarea>
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="hideRejectForm()" class="px-4 py-2 text-gray-600">Cancel</button>
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Reject</button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectForm() {
    document.getElementById('rejectModal').classList.remove('hidden');
}

function hideRejectForm() {
    document.getElementById('rejectModal').classList.add('hidden');
}
</script>
@endsection