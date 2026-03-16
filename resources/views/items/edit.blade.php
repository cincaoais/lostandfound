@extends('layouts.app')

@section('title', 'Edit ' . ucfirst($item->itemType) . ' Item - Secure Lost & Found')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-6">
            <button onclick="history.back()" 
                    class="flex items-center text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-gray-100 transition-colors duration-200 mb-4">
                <i class="fas fa-arrow-left mr-2"></i>
                Back
            </button>
            
            <div class="text-center">
                <div class="mb-4">
                    @if($item->itemType === 'lost')
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-edit text-red-500 text-2xl"></i>
                    </div>
                    @else
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-edit text-green-500 text-2xl"></i>
                    </div>
                    @endif
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                    Edit {{ ucfirst($item->itemType) }} Item
                </h1>
                <p class="text-gray-600 dark:text-gray-300">
                    Update the details of your {{ $item->itemType }} item
                </p>
            </div>
        </div>

        <!-- Current Item Info -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                <div>
                    <h4 class="font-medium text-blue-800">Currently Editing</h4>
                    <p class="text-blue-600 text-sm">{{ $item->description }} - {{ $item->location }}</p>
                    <p class="text-blue-500 text-xs">Posted {{ $item->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 mb-6">
            <form action="{{ route('items.update', $item->itemID) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Item Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-tag mr-2"></i>Item Category *
                    </label>
                    <select name="category" id="category" required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                        <option value="">Select a category</option>
                        <option value="Electronics" {{ $item->category === 'Electronics' ? 'selected' : '' }}>Electronics</option>
                        <option value="Personal Items" {{ $item->category === 'Personal Items' ? 'selected' : '' }}>Personal Items</option>
                        <option value="Documents" {{ $item->category === 'Documents' ? 'selected' : '' }}>Documents</option>
                        <option value="Clothing" {{ $item->category === 'Clothing' ? 'selected' : '' }}>Clothing</option>
                        <option value="Bags" {{ $item->category === 'Bags' ? 'selected' : '' }}>Bags</option>
                        <option value="Water Bottle" {{ $item->category === 'Water Bottle' ? 'selected' : '' }}>Water Bottle</option>
                        <option value="Jewelry" {{ $item->category === 'Jewelry' ? 'selected' : '' }}>Jewelry</option>
                        <option value="Keys" {{ $item->category === 'Keys' ? 'selected' : '' }}>Keys</option>
                        <option value="Books" {{ $item->category === 'Books' ? 'selected' : '' }}>Books</option>
                        <option value="Other" {{ $item->category === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <!-- Item Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-align-left mr-2"></i>Item Description *
                    </label>
                    <textarea name="description" id="description" rows="3" required maxlength="100"
                              placeholder="Describe the item in detail (e.g., brand, model, distinguishing features)"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">{{ $item->description }}</textarea>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Be as specific as possible (max 100 characters)</p>
                </div>

                <!-- Row 1: Color and Size -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                            <i class="fas fa-palette mr-2"></i>Color
                        </label>
                        <select name="color" id="color"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                            <option value="">Select color</option>
                            <option value="Black" {{ $item->color === 'Black' ? 'selected' : '' }}>Black</option>
                            <option value="White" {{ $item->color === 'White' ? 'selected' : '' }}>White</option>
                            <option value="Gray" {{ $item->color === 'Gray' ? 'selected' : '' }}>Gray</option>
                            <option value="Blue" {{ $item->color === 'Blue' ? 'selected' : '' }}>Blue</option>
                            <option value="Red" {{ $item->color === 'Red' ? 'selected' : '' }}>Red</option>
                            <option value="Green" {{ $item->color === 'Green' ? 'selected' : '' }}>Green</option>
                            <option value="Yellow" {{ $item->color === 'Yellow' ? 'selected' : '' }}>Yellow</option>
                            <option value="Orange" {{ $item->color === 'Orange' ? 'selected' : '' }}>Orange</option>
                            <option value="Pink" {{ $item->color === 'Pink' ? 'selected' : '' }}>Pink</option>
                            <option value="Purple" {{ $item->color === 'Purple' ? 'selected' : '' }}>Purple</option>
                            <option value="Brown" {{ $item->color === 'Brown' ? 'selected' : '' }}>Brown</option>
                            <option value="Silver" {{ $item->color === 'Silver' ? 'selected' : '' }}>Silver</option>
                            <option value="Gold" {{ $item->color === 'Gold' ? 'selected' : '' }}>Gold</option>
                            <option value="Multicolor" {{ $item->color === 'Multicolor' ? 'selected' : '' }}>Multicolor</option>
                        </select>
                    </div>

                    <div>
                        <label for="size" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                            <i class="fas fa-ruler-combined mr-2"></i>Size
                        </label>
                        <select name="size" id="size"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                            <option value="">Select size</option>
                            <option value="Extra Small" {{ $item->size === 'Extra Small' ? 'selected' : '' }}>Extra Small</option>
                            <option value="Small" {{ $item->size === 'Small' ? 'selected' : '' }}>Small</option>
                            <option value="Medium" {{ $item->size === 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="Large" {{ $item->size === 'Large' ? 'selected' : '' }}>Large</option>
                            <option value="Extra Large" {{ $item->size === 'Extra Large' ? 'selected' : '' }}>Extra Large</option>
                            <option value="1 liters" {{ $item->size === '1 liters' ? 'selected' : '' }}>1 liters</option>
                            <option value="500ml" {{ $item->size === '500ml' ? 'selected' : '' }}>500ml</option>
                            <option value="750ml" {{ $item->size === '750ml' ? 'selected' : '' }}>750ml</option>
                        </select>
                    </div>
                </div>

                <!-- Row 2: Location and Date -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>Location *
                        </label>
                        <input type="text" name="location" id="location" required maxlength="50"
                               value="{{ $item->location }}"
                               placeholder="Where was it {{ $item->itemType === 'lost' ? 'lost' : 'found' }}?"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    </div>

                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                            <i class="fas fa-calendar mr-2"></i>Date *
                        </label>
                        <input type="date" name="date" id="date" required
                               value="{{ $item->date->format('Y-m-d') }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    </div>
                </div>

                <!-- Current Image Display -->
                @if($item->imageUrl)
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-image mr-2"></i>Current Image
                    </label>
                    <div class="mb-4">
                        <img src="{{ $item->imageUrl }}" alt="Current item image" class="h-32 w-32 object-cover rounded-lg border">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Upload a new image below to replace this one</p>
                    </div>
                </div>
                @endif

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-camera mr-2"></i>{{ $item->imageUrl ? 'Update Image (Optional)' : 'Upload Image (Optional)' }}
                    </label>
                    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        <div id="uploadArea" class="cursor-pointer" onclick="document.getElementById('image').click()">
                            <div id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt text-gray-400 dark:text-gray-500 text-3xl mb-2"></i>
                                <p class="text-gray-600 dark:text-gray-300 mb-1">Click to upload a new image</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm">PNG, JPG, GIF up to 2MB</p>
                            </div>
                            <div id="imagePreview" class="hidden">
                                <img id="previewImg" src="" alt="Preview" class="max-w-full h-32 object-cover rounded-lg mx-auto">
                                <p class="text-gray-600 dark:text-gray-300 text-sm mt-2">Click to change image</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <button type="submit" 
                            class="flex-1 bg-{{ $item->itemType === 'lost' ? 'red' : 'green' }}-600 hover:bg-{{ $item->itemType === 'lost' ? 'red' : 'green' }}-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i>
                        Update {{ ucfirst($item->itemType) }} Item
                    </button>
                    
                    <button type="button" onclick="history.back()" 
                       class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Warning Notice -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Important Notes</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Changes will be saved immediately after clicking "Update"</li>
                            <li>If someone has already claimed this item, you cannot edit it</li>
                            <li>All edits are logged for security purposes</li>
                            <li>Be sure all information is accurate before saving</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Image preview function
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('uploadPlaceholder').classList.add('hidden');
            document.getElementById('imagePreview').classList.remove('hidden');
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection