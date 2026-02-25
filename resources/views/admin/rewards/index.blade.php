@extends('layouts.app1')

@section('title', 'Reward Management - Admin Panel')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Reward Management</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Manage reward items and monitor the reward system</p>
                </div>
                
                <!-- Quick Navigation -->
                <div class="flex space-x-3">
                    <a href="{{ route('admin.rewards.claims') }}" 
                       class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                        <i class="fas fa-clipboard-check mr-2"></i>
                        Process Claims
                        @php
                            $pendingCount = \App\Models\RewardClaims::where('status', 'pending')->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.rewards.analytics') }}" 
                       class="inline-flex items-center px-4 py-2 text-white rounded-lg hover:opacity-90 transition-all transform hover:scale-105"
                       style="background: var(--admin-primary);">
                        <i class="fas fa-chart-bar mr-2"></i>
                        View Analytics
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="rounded-lg shadow-sm p-6 transition-all hover:shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Total Reward Items</p>
                        <p class="text-3xl font-bold" style="color: var(--text-primary);">{{ $rewardItems->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: color-mix(in srgb, var(--admin-primary) 20%, transparent);">
                        <i class="fas fa-gift text-xl" style="color: var(--admin-primary);"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm p-6 transition-all hover:shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Total Claims</p>
                        <p class="text-3xl font-bold" style="color: var(--text-primary);">{{ number_format($totalClaims) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-hand-holding text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm p-6 transition-all hover:shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Points in Circulation</p>
                        <p class="text-3xl font-bold" style="color: var(--text-primary);">{{ number_format($totalPointsDistributed) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-coins text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add New Reward Item -->
        <div class="rounded-lg shadow-sm mb-8" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Add New Reward Item</h2>
            </div>
            <div class="p-6">
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            <h3 class="text-red-800 font-medium">Please correct the following errors:</h3>
                        </div>
                        <ul class="list-disc list-inside text-red-700 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            <span class="text-red-800">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.rewards.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6" id="addRewardForm">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Reward Name</label>
                        <input type="text" id="name" name="name" required maxlength="100"
                               value="{{ old('name') }}"
                               class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2 transition-colors"
                               style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);"
                               placeholder="e.g., Coffee Shop Voucher">
                    </div>

                    <div>
                        <label for="pointcost" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Point Cost</label>
                        <input type="number" id="pointcost" name="pointcost" required min="1"
                               value="{{ old('pointcost') }}"
                               class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2 transition-colors"
                               style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);"
                               placeholder="50">
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Description</label>
                        <textarea id="description" name="description" required rows="3" maxlength="500"
                                  class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2 transition-colors"
                                  style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);"
                                  placeholder="Describe the reward item...">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="imageUrl" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Image URL (Optional)</label>
                        <input type="url" id="imageUrl" name="imageUrl" maxlength="500"
                               value="{{ old('imageUrl') }}"
                               class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2 transition-colors"
                               style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);"
                               placeholder="https://example.com/image.jpg">
                        <div class="mt-1 flex justify-between">
                            <div class="text-xs" style="color: var(--text-secondary);">Maximum 500 characters</div>
                            <div class="text-xs" style="color: var(--text-secondary);">
                                <span id="urlCharCount">0</span>/500
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" id="addRewardBtn"
                                class="text-white px-6 py-2 rounded-md font-medium transition-all transform hover:scale-105"
                                style="background: var(--admin-primary);">
                            <i class="fas fa-plus mr-2"></i>Add Reward Item
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Existing Reward Items -->
        <div class="rounded-lg shadow-sm" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Current Reward Items</h2>
            </div>
            <div class="p-6">
                @if($rewardItems->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y" style="divide-color: var(--border-color);">
                            <thead style="background: var(--bg-primary);">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Description</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Point Cost</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Times Claimed</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y" style="background: var(--bg-secondary); divide-color: var(--border-color);">
                                @foreach($rewardItems as $item)
                                <tr class="hover:opacity-80 transition-opacity">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            @if($item->imageUrl)
                                                <img src="{{ $item->imageUrl }}" alt="{{ $item->name }}" 
                                                     class="w-10 h-10 rounded-lg object-cover mr-3">
                                            @else
                                                <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3" style="background: var(--bg-primary);">
                                                    <i class="fas fa-gift" style="color: var(--text-secondary);"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $item->name }}</div>
                                                <div class="text-sm" style="color: var(--text-secondary);">ID: {{ $item->rewarditemID }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm max-w-xs truncate" style="color: var(--text-primary);">{{ $item->description }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-coins mr-1"></i>{{ number_format($item->pointcost) }} pts
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-primary);">
                                        {{ $item->rewardClaims->count() }} times
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editReward({{ $item->rewarditemID }})" 
                                                class="hover:opacity-75 transition-opacity mr-3" style="color: var(--admin-primary);">Edit</button>
                                        <button onclick="deleteReward({{ $item->rewarditemID }}, '{{ $item->name }}')" 
                                                class="text-red-600 hover:text-red-900 transition-colors">Delete</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-gift text-6xl mb-4" style="color: var(--border-color);"></i>
                        <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No Reward Items</h3>
                        <p style="color: var(--text-secondary);">Add your first reward item using the form above.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Edit Reward Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-md" style="background: var(--bg-secondary);">
            <div class="text-center mb-6">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: color-mix(in srgb, var(--admin-primary) 20%, transparent);">
                    <i class="fas fa-edit text-2xl" style="color: var(--admin-primary);"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" style="color: var(--text-primary);">Edit Reward Item</h3>
            </div>

            <form id="editForm">
                <input type="hidden" id="editRewardId">
                
                <div class="mb-4">
                    <label for="editName" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Reward Name</label>
                    <input type="text" id="editName" name="name" required maxlength="100"
                           class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                           style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);">
                </div>

                <div class="mb-4">
                    <label for="editPointcost" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Point Cost</label>
                    <input type="number" id="editPointcost" name="pointcost" required min="1"
                           class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                           style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);">
                </div>

                <div class="mb-4">
                    <label for="editDescription" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Description</label>
                    <textarea id="editDescription" name="description" required rows="3" maxlength="500"
                              class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                              style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);"></textarea>
                </div>

                <div class="mb-6">
                    <label for="editImageUrl" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Image URL (Optional)</label>
                    <input type="url" id="editImageUrl" name="imageUrl" maxlength="500"
                           class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                           style="border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);">
                    <div class="mt-1 flex justify-between">
                        <div class="text-xs" style="color: var(--text-secondary);">Maximum 500 characters</div>
                        <div class="text-xs" style="color: var(--text-secondary);">
                            <span id="editUrlCharCount">0</span>/500
                        </div>
                    </div>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeEditModal()" 
                            class="flex-1 font-medium py-2 px-4 rounded-lg transition-colors hover:opacity-80"
                            style="background: var(--border-color); color: var(--text-primary);">
                        Cancel
                    </button>
                    <button type="submit" id="editSubmitBtn"
                            class="flex-1 text-white font-medium py-2 px-4 rounded-lg transition-colors hover:opacity-90"
                            style="background: var(--admin-primary);">
                        Update Reward
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-md" style="background: var(--bg-secondary);">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-trash text-red-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" style="color: var(--text-primary);">Delete Reward Item</h3>
                <p id="deleteModalContent" style="color: var(--text-secondary);"></p>
            </div>

            <div class="flex space-x-3">
                <button type="button" onclick="closeDeleteModal()" 
                        class="flex-1 font-medium py-2 px-4 rounded-lg transition-colors hover:opacity-80"
                        style="background: var(--border-color); color: var(--text-primary);">
                    Cancel
                </button>
                <button type="button" id="confirmDeleteBtn" onclick="confirmDelete()"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentDeleteId = null;

// Character count for URL fields
document.getElementById('imageUrl').addEventListener('input', function() {
    document.getElementById('urlCharCount').textContent = this.value.length;
});

document.getElementById('editImageUrl').addEventListener('input', function() {
    document.getElementById('editUrlCharCount').textContent = this.value.length;
});

// Edit reward functions
function editReward(rewardId) {
    fetch(`/admin/rewards/${rewardId}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('editRewardId').value = data.reward.id;
                document.getElementById('editName').value = data.reward.name;
                document.getElementById('editPointcost').value = data.reward.pointcost;
                document.getElementById('editDescription').value = data.reward.description;
                document.getElementById('editImageUrl').value = data.reward.imageUrl || '';
                document.getElementById('editUrlCharCount').textContent = (data.reward.imageUrl || '').length;
                
                document.getElementById('editModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                alert('Error loading reward details: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while loading reward details.');
        });
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('editForm').reset();
}

// Handle edit form submission
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const rewardId = document.getElementById('editRewardId').value;
    const formData = new FormData(e.target);
    
    const submitBtn = document.getElementById('editSubmitBtn');
    submitBtn.textContent = 'Updating...';
    submitBtn.disabled = true;
    
    fetch(`/admin/rewards/${rewardId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            name: formData.get('name'),
            description: formData.get('description'),
            pointcost: formData.get('pointcost'),
            imageUrl: formData.get('imageUrl')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Reward updated successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the reward.');
    })
    .finally(() => {
        submitBtn.textContent = 'Update Reward';
        submitBtn.disabled = false;
    });
});

// Delete reward functions
function deleteReward(rewardId, rewardName) {
    currentDeleteId = rewardId;
    document.getElementById('deleteModalContent').textContent = `Are you sure you want to delete "${rewardName}"? This action cannot be undone.`;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentDeleteId = null;
}

function confirmDelete() {
    if (!currentDeleteId) return;
    
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    confirmBtn.textContent = 'Deleting...';
    confirmBtn.disabled = true;
    
    fetch(`/admin/rewards/${currentDeleteId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Reward deleted successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while deleting the reward.');
    })
    .finally(() => {
        confirmBtn.textContent = 'Delete';
        confirmBtn.disabled = false;
    });
}

// Close modals when clicking outside
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
        closeDeleteModal();
    }
});
</script>

@if(session('success'))
<div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-300">
    {{ session('success') }}
</div>
<script>
    setTimeout(() => {
        const successMsg = document.querySelector('.fixed.top-4.right-4');
        if (successMsg) {
            successMsg.style.opacity = '0';
            setTimeout(() => successMsg.remove(), 300);
        }
    }, 5000);
</script>
@endif

@endsection