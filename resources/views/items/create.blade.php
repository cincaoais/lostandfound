@extends('layouts.app')

@section('title', 'Report ' . ucfirst($itemType) . ' Item - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="mb-4">
                @if($itemType === 'lost')
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto">
                    <i class="fas fa-search text-red-500 text-2xl"></i>
                </div>
                @else
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                    <i class="fas fa-box-open text-green-500 text-2xl"></i>
                </div>
                @endif
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Report {{ ucfirst($itemType) }} Item
            </h1>
            <p class="text-gray-600">
                Fill in the details below to report your {{ $itemType }} item
            </p>
        </div>

        <!-- Duplicate Warning Display -->
        <div id="duplicateWarning" class="hidden mb-4">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Duplicate Item Detected</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <p id="duplicateMessage"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Server-side Validation Errors -->
        @if($errors->has('duplicate'))
        <div class="mb-4">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Cannot Submit Item</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <p>{{ $errors->first('duplicate') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="itemForm">
                @csrf
                <input type="hidden" name="itemType" value="{{ $itemType }}">

                <!-- Item Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2"></i>Item Category *
                    </label>
                    <select name="category" id="category" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            value="{{ old('category') }}">
                        <option value="">Select a category</option>
                        <option value="Electronics" {{ old('category') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                        <option value="Personal Items" {{ old('category') == 'Personal Items' ? 'selected' : '' }}>Personal Items</option>
                        <option value="Documents" {{ old('category') == 'Documents' ? 'selected' : '' }}>Documents</option>
                        <option value="Clothing" {{ old('category') == 'Clothing' ? 'selected' : '' }}>Clothing</option>
                        <option value="Bags" {{ old('category') == 'Bags' ? 'selected' : '' }}>Bags</option>
                        <option value="Water Bottle" {{ old('category') == 'Water Bottle' ? 'selected' : '' }}>Water Bottle</option>
                        <option value="Jewelry" {{ old('category') == 'Jewelry' ? 'selected' : '' }}>Jewelry</option>
                        <option value="Keys" {{ old('category') == 'Keys' ? 'selected' : '' }}>Keys</option>
                        <option value="Books" {{ old('category') == 'Books' ? 'selected' : '' }}>Books</option>
                        <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('category')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Item Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2"></i>Item Description *
                    </label>
                    <textarea name="description" id="description" rows="3" required maxlength="100"
                              placeholder="Describe the item in detail (e.g., brand, model, distinguishing features)"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-sm text-gray-500">Be as specific as possible (max 100 characters)</p>
                        <span id="charCount" class="text-sm text-gray-400">0/100</span>
                    </div>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Row 1: Color and Size -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-palette mr-2"></i>Color *
                        </label>
                        <select name="color" id="color" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select color</option>
                            <option value="Black" {{ old('color') == 'Black' ? 'selected' : '' }}>Black</option>
                            <option value="White" {{ old('color') == 'White' ? 'selected' : '' }}>White</option>
                            <option value="Gray" {{ old('color') == 'Gray' ? 'selected' : '' }}>Gray</option>
                            <option value="Blue" {{ old('color') == 'Blue' ? 'selected' : '' }}>Blue</option>
                            <option value="Red" {{ old('color') == 'Red' ? 'selected' : '' }}>Red</option>
                            <option value="Green" {{ old('color') == 'Green' ? 'selected' : '' }}>Green</option>
                            <option value="Yellow" {{ old('color') == 'Yellow' ? 'selected' : '' }}>Yellow</option>
                            <option value="Orange" {{ old('color') == 'Orange' ? 'selected' : '' }}>Orange</option>
                            <option value="Pink" {{ old('color') == 'Pink' ? 'selected' : '' }}>Pink</option>
                            <option value="Purple" {{ old('color') == 'Purple' ? 'selected' : '' }}>Purple</option>
                            <option value="Brown" {{ old('color') == 'Brown' ? 'selected' : '' }}>Brown</option>
                            <option value="Silver" {{ old('color') == 'Silver' ? 'selected' : '' }}>Silver</option>
                            <option value="Gold" {{ old('color') == 'Gold' ? 'selected' : '' }}>Gold</option>
                            <option value="Multicolor" {{ old('color') == 'Multicolor' ? 'selected' : '' }}>Multicolor</option>
                        </select>
                        @error('color')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="size" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-ruler-combined mr-2"></i>Size *
                        </label>
                        <select name="size" id="size" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select category first</option>
                        </select>
                        @error('size')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Location and Date -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>Location *
                        </label>
                        <input type="text" name="location" id="location" required maxlength="50"
                               placeholder="Where was it {{ $itemType === 'lost' ? 'lost' : 'found' }}?"
                               value="{{ old('location') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('location')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2"></i>Date *(Date Lost or Found item)
                        </label>
                        <input type="date" name="date" id="date" required
                               value="{{ old('date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-camera mr-2"></i>Upload Image *
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <input type="file" name="image" id="image" accept="image/*" class="hidden" required onchange="previewImage(this)">
                        <div id="uploadArea" class="cursor-pointer" onclick="document.getElementById('image').click()">
                            <div id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-600 mb-1">Click to upload an image</p>
                                <p class="text-gray-400 text-sm">PNG, JPG, GIF up to 2MB</p>
                            </div>
                            <div id="imagePreview" class="hidden">
                                <img id="previewImg" src="" alt="Preview" class="max-w-full h-32 object-cover rounded-lg mx-auto">
                                <p class="text-gray-600 text-sm mt-2">Click to change image</p>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <button type="submit" id="submitBtn"
                            class="flex-1 bg-{{ $itemType === 'lost' ? 'red' : 'green' }}-600 hover:bg-{{ $itemType === 'lost' ? 'red' : 'green' }}-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-{{ $itemType === 'lost' ? 'search' : 'box-open' }} mr-2"></i>
                        Submit {{ ucfirst($itemType) }} Item
                    </button>
                    
                    <a href="{{ route('items.' . $itemType) }}" 
                       class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Category-specific size options
const sizeOptions = {
    'Electronics': [
        'Small', 'Medium', 'Large', 'Extra Small', 'Extra Large'
    ],
    'Personal Items': [
        'Small', 'Medium', 'Large', 'Extra Small', 'Extra Large'
    ],
    'Documents': [
        'A4', 'A5', 'Letter Size', 'Small', 'Large'
    ],
    'Clothing': [
        'Extra Small', 'Small', 'Medium', 'Large', 'Extra Large', 'XXL', 'XXXL'
    ],
    'Bags': [
        'Small', 'Medium', 'Large', 'Extra Large', 'Backpack Size', 'Handbag Size'
    ],
    'Water Bottle': [
        '250ml', '350ml', '500ml', '750ml', '1 liter', '1.5 liters', '2 liters'
    ],
    'Jewelry': [
        'Small', 'Medium', 'Large', 'Ring Size 5', 'Ring Size 6', 'Ring Size 7', 'Ring Size 8', 'Ring Size 9'
    ],
    'Keys': [
        'Single Key', 'Small Keychain', 'Medium Keychain', 'Large Keychain'
    ],
    'Books': [
        'Pocket Size', 'Paperback', 'Hardcover', 'Large Format', 'A4 Size'
    ],
    'Other': [
        'Extra Small', 'Small', 'Medium', 'Large', 'Extra Large'
    ]
};

// COMBINED JavaScript for everything - including auto-hide error
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script loaded - checking for duplicate error...');
    
    // 1. AUTO-HIDE DUPLICATE ERROR (5 SECONDS)
    const duplicateError = document.querySelector('.bg-red-50');
    console.log('Found duplicate error element:', duplicateError);
    
    if (duplicateError && duplicateError.textContent.includes('Cannot Submit Item')) {
        console.log('Setting up auto-hide for duplicate error...');
        
        // Add countdown indicator immediately
        const errorContent = duplicateError.querySelector('.ml-3');
        if (errorContent) {
            const autoHideNote = document.createElement('div');
            autoHideNote.className = 'text-xs text-red-500 mt-2 opacity-75';
            autoHideNote.id = 'autoHideCountdown';
            autoHideNote.textContent = '(This message will disappear automatically in 5 seconds)';
            errorContent.appendChild(autoHideNote);
        }
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            console.log('Hiding duplicate error now...');
            // Add smooth fade out animation
            duplicateError.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            duplicateError.style.opacity = '0';
            duplicateError.style.transform = 'translateY(-10px)';
            
            // Remove from DOM after animation completes
            setTimeout(function() {
                if (duplicateError.parentNode) {
                    duplicateError.remove();
                    console.log('Duplicate error removed from DOM');
                }
            }, 500);
        }, 5000); // Changed to 5 seconds
        
        // Add click to dismiss functionality
        duplicateError.style.cursor = 'pointer';
        duplicateError.title = 'Click to dismiss this error';
        duplicateError.addEventListener('click', function() {
            console.log('User clicked to dismiss error');
            duplicateError.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            duplicateError.style.opacity = '0';
            duplicateError.style.transform = 'translateY(-10px)';
            
            setTimeout(function() {
                if (duplicateError.parentNode) {
                    duplicateError.remove();
                }
            }, 300);
        });
    } else {
        console.log('No duplicate error found or text does not match');
    }
    
    // 2. GET FORM ELEMENTS
    const form = document.getElementById('itemForm');
    const submitBtn = document.getElementById('submitBtn');
    const duplicateWarning = document.getElementById('duplicateWarning');
    const duplicateMessage = document.getElementById('duplicateMessage');
    const descriptionField = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const categoryField = document.getElementById('category');
    const sizeField = document.getElementById('size');
    
    // 3. DUPLICATE CHECKING VARIABLES
    const monitoredFields = ['description', 'category', 'location', 'color', 'size'];
    let checkTimeout;
    let isChecking = false;
    
    // 4. SIZE OPTIONS FUNCTIONALITY
    function updateSizeOptions(selectedCategory) {
        sizeField.innerHTML = '<option value="">Select size</option>';
        
        if (selectedCategory && sizeOptions[selectedCategory]) {
            const options = sizeOptions[selectedCategory];
            const oldSize = '{{ old("size") }}';
            
            options.forEach(size => {
                const option = document.createElement('option');
                option.value = size;
                option.textContent = size;
                
                if (oldSize === size) {
                    option.selected = true;
                }
                
                sizeField.appendChild(option);
            });
            
            sizeField.disabled = false;
            sizeField.classList.remove('bg-gray-100');
        } else {
            sizeField.innerHTML = '<option value="">Select category first</option>';
            sizeField.disabled = true;
            sizeField.classList.add('bg-gray-100');
        }
    }
    
    // 5. CATEGORY CHANGE EVENT
    categoryField.addEventListener('change', function() {
        updateSizeOptions(this.value);
        clearTimeout(checkTimeout);
        checkTimeout = setTimeout(checkForDuplicates, 500);
    });
    
    // 6. INITIALIZE SIZE OPTIONS
    const initialCategory = categoryField.value || '{{ old("category") }}';
    if (initialCategory) {
        updateSizeOptions(initialCategory);
    }
    
    // 7. CHARACTER COUNTER
    function updateCharCount() {
        const length = descriptionField.value.length;
        charCount.textContent = `${length}/100`;
        
        if (length > 90) {
            charCount.classList.add('text-red-500');
            charCount.classList.remove('text-gray-400');
        } else {
            charCount.classList.remove('text-red-500');
            charCount.classList.add('text-gray-400');
        }
    }
    
    descriptionField.addEventListener('input', updateCharCount);
    updateCharCount();
    
    // 8. DUPLICATE CHECKING EVENT LISTENERS
    monitoredFields.forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field) {
            field.addEventListener('input', function() {
                clearTimeout(checkTimeout);
                checkTimeout = setTimeout(checkForDuplicates, 1000);
                updateFieldVisualState(field);
            });
            
            field.addEventListener('change', function() {
                clearTimeout(checkTimeout);
                checkTimeout = setTimeout(checkForDuplicates, 500);
                updateFieldVisualState(field);
            });
        }
    });
    
    // 9. DUPLICATE CHECKING FUNCTION
    async function checkForDuplicates() {
        if (isChecking) return;
        
        const description = document.getElementById('description').value.trim();
        const category = document.getElementById('category').value;
        const itemType = document.querySelector('input[name="itemType"]').value;
        
        if (!description || !category || description.length < 10) {
            hideDuplicateWarning();
            enableSubmit();
            return;
        }
        
        isChecking = true;
        
        try {
            showCheckingIndicator();
            
            const formData = new FormData();
            formData.append('description', description);
            formData.append('category', category);
            formData.append('location', document.getElementById('location').value || '');
            formData.append('color', document.getElementById('color').value || '');
            formData.append('size', document.getElementById('size').value || '');
            formData.append('itemType', itemType);
            
            const response = await fetch('/check-duplicate', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            
            if (data.is_duplicate) {
                showDuplicateWarning(data.message);
                disableSubmit();
            } else {
                hideDuplicateWarning();
                enableSubmit();
            }
            
        } catch (error) {
            console.error('Error checking for duplicates:', error);
            hideDuplicateWarning();
            enableSubmit();
        } finally {
            isChecking = false;
            hideCheckingIndicator();
        }
    }
    
    // 10. DUPLICATE WARNING FUNCTIONS
    function showDuplicateWarning(message) {
        duplicateMessage.textContent = message;
        duplicateWarning.classList.remove('hidden');
        duplicateWarning.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    function hideDuplicateWarning() {
        duplicateWarning.classList.add('hidden');
    }
    
    function disableSubmit() {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        submitBtn.innerHTML = '<i class="fas fa-ban mr-2"></i>Cannot Submit (Duplicate Detected)';
    }
    
    function enableSubmit() {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        
        const itemType = document.querySelector('input[name="itemType"]').value;
        const icon = itemType === 'lost' ? 'fa-search' : 'fa-box-open';
        const text = itemType === 'lost' ? 'Submit Lost Item' : 'Submit Found Item';
        submitBtn.innerHTML = `<i class="fas ${icon} mr-2"></i>${text}`;
    }
    
    function showCheckingIndicator() {
        let indicator = document.getElementById('checkingIndicator');
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.id = 'checkingIndicator';
            indicator.className = 'text-sm text-blue-600 mt-2 flex items-center';
            indicator.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Checking for duplicates...';
            
            const descriptionContainer = document.getElementById('description').parentNode;
            descriptionContainer.appendChild(indicator);
        }
        indicator.classList.remove('hidden');
    }
    
    function hideCheckingIndicator() {
        const indicator = document.getElementById('checkingIndicator');
        if (indicator) {
            indicator.classList.add('hidden');
        }
    }
    
    function updateFieldVisualState(field) {
        const value = field.value.trim();
        field.classList.remove('field-valid', 'field-warning', 'field-error');
        
        if (field.name === 'description') {
            if (value.length === 0) {
                // No styling for empty
            } else if (value.length < 10) {
                field.classList.add('field-warning');
            } else {
                field.classList.add('field-valid');
            }
        } else if (field.name === 'category' || field.name === 'location' || field.name === 'color' || field.name === 'size') {
            if (value && value !== '') {
                field.classList.add('field-valid');
            }
        }
    }
    
    // 11. FORM SUBMISSION PREVENTION
    form.addEventListener('submit', function(e) {
        if (submitBtn.disabled) {
            e.preventDefault();
            showDuplicateWarning('Cannot submit: duplicate item detected. Please check your previous posts.');
            return false;
        }
    });
});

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

<style>
/* Smooth transitions for duplicate warnings */
#duplicateWarning {
    transition: all 0.3s ease-in-out;
}

#duplicateWarning.hidden {
    opacity: 0;
    transform: translateY(-10px);
}

#duplicateWarning:not(.hidden) {
    opacity: 1;
    transform: translateY(0);
}

/* Disabled submit button styling */
button:disabled {
    background-color: #6b7280 !important;
    cursor: not-allowed !important;
}

button:disabled:hover {
    background-color: #6b7280 !important;
}

/* Success state for form fields */
.field-valid {
    border-color: #10b981 !important;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
}

/* Warning state for form fields */
.field-warning {
    border-color: #f59e0b !important;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1) !important;
}

/* Error state for form fields */
.field-error {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
}

/* Checking indicator animation */
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.fa-spin {
    animation: spin 1s linear infinite;
}

/* Disabled size field styling */
select:disabled {
    background-color: #f3f4f6;
    cursor: not-allowed;
}
</style>
@endsection