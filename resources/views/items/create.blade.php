@extends('layouts.app')

@section('title', 'Report ' . ucfirst($itemType) . ' Item - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <x-breadcrumb :items="[
            ['label' => $itemType === 'found' ? 'Found Items' : 'Lost Items', 'url' => $itemType === 'found' ? route('items.found') : route('items.lost')],
            ['label' => 'Report ' . ucfirst($itemType) . ' Item', 'url' => '']
        ]" />

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="mb-4">
                @if($itemType === 'lost')
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto">
                    <i class="fas fa-search text-red-500 dark:text-red-400 text-2xl"></i>
                </div>
                @else
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto">
                    <i class="fas fa-box-open text-green-500 text-2xl"></i>
                </div>
                @endif
            </div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                Report {{ ucfirst($itemType) }} Item
            </h1>
            <p class="text-gray-600 dark:text-gray-300">
                Fill in the details below to report your {{ $itemType }} item
            </p>
        </div>

        <!-- Duplicate Warning Display -->
        <div id="duplicateWarning" class="hidden mb-4">
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 dark:text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800 dark:text-red-300">Duplicate Item Detected</h3>
                        <div class="mt-2 text-sm text-red-700 dark:text-red-400">
                            <p id="duplicateMessage"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Server-side Validation Errors -->
        @if($errors->has('duplicate'))
        <div class="mb-4">
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 dark:text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800 dark:text-red-300">Cannot Submit Item</h3>
                        <div class="mt-2 text-sm text-red-700 dark:text-red-400">
                            <p>{{ $errors->first('duplicate') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Step Indicator -->
        <div class="flex items-center justify-center mb-6" id="stepIndicator">
            <div class="flex items-center">
                <div class="step-circle active" data-step="1">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold bg-blue-600 text-white transition-all">1</span>
                    <span class="text-xs mt-1 text-blue-600 font-medium">What</span>
                </div>
                <div class="w-12 h-0.5 bg-gray-300 dark:bg-gray-600 mx-2 step-line" data-after="1"></div>
                <div class="step-circle" data-step="2">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 transition-all">2</span>
                    <span class="text-xs mt-1 text-gray-400 dark:text-gray-500 font-medium">Where</span>
                </div>
                <div class="w-12 h-0.5 bg-gray-300 dark:bg-gray-600 mx-2 step-line" data-after="2"></div>
                <div class="step-circle" data-step="3">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 transition-all">3</span>
                    <span class="text-xs mt-1 text-gray-400 dark:text-gray-500 font-medium">Upload</span>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 mb-6">
            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="itemForm">
                @csrf
                <input type="hidden" name="itemType" value="{{ $itemType }}">

                <!-- ===== STEP 1: What ===== -->
                <div id="step1" class="wizard-step">

                <!-- Item Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-tag mr-2"></i>Item Category *
                    </label>
                    <select name="category" id="category" required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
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
                        <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Item Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-align-left mr-2"></i>Item Description *
                    </label>
                    <textarea name="description" id="description" rows="3" required maxlength="100"
                              placeholder="Describe the item in detail (e.g., brand, model, distinguishing features)"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Be as specific as possible (max 100 characters)</p>
                        <span id="charCount" class="text-sm text-gray-400 dark:text-gray-500">0/100</span>
                    </div>
                    @error('description')
                        <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Row 1: Color and Size -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                            <i class="fas fa-palette mr-2"></i>Color *
                        </label>
                        <select name="color" id="color" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="size" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                            <i class="fas fa-ruler-combined mr-2"></i>Size *
                        </label>
                        <select name="size" id="size" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select category first</option>
                        </select>
                        @error('size')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Step 1 Navigation -->
                <div class="flex justify-end pt-4">
                    <button type="button" onclick="goToStep(2)" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg transition-colors">
                        Next: Location <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
                </div><!-- end step1 -->

                <!-- ===== STEP 2: Where & When ===== -->
                <div id="step2" class="wizard-step hidden">

                <!-- Location with Interactive Campus Map -->
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-map-marker-alt mr-2"></i>Location * <span class="text-gray-400 dark:text-gray-500 font-normal">(Click a building on the map or type manually)</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                        <input type="text" name="location" id="location" required maxlength="50"
                               placeholder="Where was it {{ $itemType === 'lost' ? 'lost' : 'found' }}?"
                               value="{{ old('location') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <div>
                            <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1 md:hidden">
                                <i class="fas fa-calendar mr-2"></i>Date *(Date Lost or Found item)
                            </label>
                            <div class="flex items-center gap-2">
                                <span class="hidden md:inline text-sm text-gray-500 dark:text-gray-400"><i class="fas fa-calendar mr-1"></i>Date *</span>
                                <input type="date" name="date" id="date" required
                                       value="{{ old('date', date('Y-m-d')) }}"
                                       max="{{ date('Y-m-d') }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            @error('date')
                                <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    @error('location')
                        <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <!-- Interactive TARUMT Campus Map -->
                    <div id="campusMapContainer" class="border border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden" style="height: 350px;">
                        <div id="campusMap" style="height: 100%; width: 100%;"></div>
                    </div>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i>Click any marker to select a campus location. Use + / - to zoom.</p>
                </div>

                <!-- Step 2 Navigation -->
                <div class="flex justify-between pt-4">
                    <button type="button" onclick="goToStep(1)" class="bg-gray-400 dark:bg-gray-600 hover:bg-gray-500 dark:hover:bg-gray-500 text-white font-medium py-2.5 px-6 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </button>
                    <button type="button" onclick="goToStep(3)" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg transition-colors">
                        Next: Upload <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
                </div><!-- end step2 -->

                <!-- ===== STEP 3: Upload & Submit ===== -->
                <div id="step3" class="wizard-step hidden">

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-camera mr-2"></i>Upload Image *
                    </label>
                    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-blue-400 dark:hover:border-blue-500 transition-colors">
                        <input type="file" name="image" id="image" accept="image/*" class="hidden" required onchange="previewImage(this)">
                        <div id="uploadArea" class="cursor-pointer" onclick="document.getElementById('image').click()">
                            <div id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt text-gray-400 dark:text-gray-500 text-3xl mb-2"></i>
                                <p class="text-gray-600 dark:text-gray-300 mb-1">Click to upload an image</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm">PNG, JPG, GIF up to 2MB</p>
                            </div>
                            <div id="imagePreview" class="hidden">
                                <img id="previewImg" src="" alt="Preview" class="max-w-full h-32 object-cover rounded-lg mx-auto">
                                <p class="text-gray-600 dark:text-gray-300 text-sm mt-2">Click to change image</p>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <button type="button" onclick="goToStep(2)"
                            class="flex-1 bg-gray-400 dark:bg-gray-600 hover:bg-gray-500 dark:hover:bg-gray-500 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back
                    </button>
                    <button type="submit" id="submitBtn"
                            class="flex-1 bg-{{ $itemType === 'lost' ? 'red' : 'green' }}-600 hover:bg-{{ $itemType === 'lost' ? 'red' : 'green' }}-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-{{ $itemType === 'lost' ? 'search' : 'box-open' }} mr-2"></i>
                        Submit {{ ucfirst($itemType) }} Item
                    </button>
                </div>
                </div><!-- end step3 -->
            </form>
        </div>
    </div>
</div>

<script>
// Wizard Step Navigation
let currentStep = 1;
function goToStep(step) {
    // Validate current step before moving forward
    if (step > currentStep) {
        if (!validateStep(currentStep)) return;
    }

    // Hide all steps
    document.querySelectorAll('.wizard-step').forEach(s => s.classList.add('hidden'));
    // Show target step
    document.getElementById('step' + step).classList.remove('hidden');

    // Update step indicator
    document.querySelectorAll('.step-circle').forEach(circle => {
        const s = parseInt(circle.dataset.step);
        const dot = circle.querySelector('span:first-child');
        const label = circle.querySelector('span:last-child');
        if (s <= step) {
            dot.className = 'w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold bg-blue-600 text-white transition-all';
            label.className = 'text-xs mt-1 text-blue-600 font-medium';
        } else {
            dot.className = 'w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 transition-all';
            label.className = 'text-xs mt-1 text-gray-400 dark:text-gray-500 font-medium';
        }
    });
    document.querySelectorAll('.step-line').forEach(line => {
        const after = parseInt(line.dataset.after);
        line.className = after < step ? 'w-12 h-0.5 bg-blue-600 mx-2 step-line transition-all' : 'w-12 h-0.5 bg-gray-300 dark:bg-gray-600 mx-2 step-line transition-all';
    });

    currentStep = step;

    // Re-invalidate map size when showing step 2
    if (step === 2) {
        setTimeout(() => {
            const mapEl = document.getElementById('campusMap');
            if (mapEl && mapEl._leaflet_id) {
                // Trigger Leaflet resize
                window.dispatchEvent(new Event('resize'));
            }
        }, 200);
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function validateStep(step) {
    if (step === 1) {
        const cat = document.getElementById('category').value;
        const desc = document.getElementById('description').value.trim();
        const color = document.getElementById('color').value;
        const size = document.getElementById('size').value;
        if (!cat) { alert('Please select a category.'); return false; }
        if (!desc || desc.length < 3) { alert('Please enter a description (at least 3 characters).'); return false; }
        if (!color) { alert('Please select a color.'); return false; }
        if (!size) { alert('Please select a size.'); return false; }
        return true;
    }
    if (step === 2) {
        const loc = document.getElementById('location').value.trim();
        const date = document.getElementById('date').value;
        if (!loc) { alert('Please enter or select a location.'); return false; }
        if (!date) { alert('Please select a date.'); return false; }
        return true;
    }
    return true;
}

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

// 12. INTERACTIVE TARUMT CAMPUS MAP
(function initCampusMap() {
    const mapContainer = document.getElementById('campusMap');
    if (!mapContainer) return;

    // TARUMT KL Main Campus center coordinates
    const campusCenter = [3.2153, 101.7255];
    const map = L.map('campusMap', {
        center: campusCenter,
        zoom: 17,
        minZoom: 16,
        maxZoom: 19,
        scrollWheelZoom: true
    });

    // OpenStreetMap tiles (free, no API key)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Custom marker icons by area type
    function createIcon(color, symbol) {
        return L.divIcon({
            className: 'campus-marker',
            html: `<div style="background:${color};color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:bold;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.3);cursor:pointer;">${symbol}</div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
            popupAnchor: [0, -16]
        });
    }

    const icons = {
        faculty:  createIcon('#2563eb', '<i class="fas fa-university" style="font-size:12px"></i>'),
        block:    createIcon('#7c3aed', '<i class="fas fa-building" style="font-size:12px"></i>'),
        facility: createIcon('#059669', '<i class="fas fa-landmark" style="font-size:12px"></i>'),
        sports:   createIcon('#d97706', '<i class="fas fa-futbol" style="font-size:12px"></i>'),
        admin:    createIcon('#dc2626', '<i class="fas fa-id-card" style="font-size:12px"></i>'),
        food:     createIcon('#ea580c', '<i class="fas fa-utensils" style="font-size:12px"></i>'),
        other:    createIcon('#6b7280', '<i class="fas fa-map-pin" style="font-size:12px"></i>')
    };

    // TARUMT Campus Buildings/Locations
    const locations = [
        // === West Campus - Faculties ===
        { name: "FSSH (Faculty of Social Science & Humanities)", lat: 3.2178, lng: 101.7228, icon: icons.faculty },
        { name: "FCCI (Faculty of Communication & Creative Industries)", lat: 3.2172, lng: 101.7237, icon: icons.faculty },
        { name: "FOET & FOBE (Engineering & Built Environment)", lat: 3.2155, lng: 101.7245, icon: icons.faculty },
        { name: "FOCS (Faculty of Computing & IT)", lat: 3.2138, lng: 101.7240, icon: icons.faculty },
        { name: "CPUS (Centre for Pre-University Studies)", lat: 3.2143, lng: 101.7228, icon: icons.faculty },

        // === West Campus - Blocks ===
        { name: "Block A", lat: 3.2162, lng: 101.7248, icon: icons.block },
        { name: "Block B", lat: 3.2165, lng: 101.7252, icon: icons.block },
        { name: "Block C", lat: 3.2158, lng: 101.7253, icon: icons.block },
        { name: "Block D", lat: 3.2168, lng: 101.7243, icon: icons.block },
        { name: "Block E", lat: 3.2147, lng: 101.7237, icon: icons.block },
        { name: "Block H", lat: 3.2173, lng: 101.7248, icon: icons.block },
        { name: "Block I", lat: 3.2168, lng: 101.7222, icon: icons.block },
        { name: "Block J", lat: 3.2163, lng: 101.7218, icon: icons.block },
        { name: "Block K", lat: 3.2157, lng: 101.7222, icon: icons.block },
        { name: "Block L", lat: 3.2152, lng: 101.7232, icon: icons.block },
        { name: "Block M", lat: 3.2150, lng: 101.7248, icon: icons.block },
        { name: "Block Q", lat: 3.2175, lng: 101.7233, icon: icons.block },
        { name: "Block QA", lat: 3.2180, lng: 101.7225, icon: icons.block },

        // === East Campus ===
        { name: "Block V", lat: 3.2152, lng: 101.7270, icon: icons.block },
        { name: "Block W", lat: 3.2162, lng: 101.7272, icon: icons.block },
        { name: "Block X", lat: 3.2167, lng: 101.7280, icon: icons.block },
        { name: "CPSR (Postgraduate Studies & Research)", lat: 3.2168, lng: 101.7290, icon: icons.faculty },
        { name: "FAFB (Accountancy, Finance & Business)", lat: 3.2160, lng: 101.7295, icon: icons.faculty },
        { name: "East Campus - CPE", lat: 3.2155, lng: 101.7293, icon: icons.faculty },
        { name: "East Campus - CBIEV", lat: 3.2150, lng: 101.7292, icon: icons.faculty },

        // === Facilities ===
        { name: "Library", lat: 3.2168, lng: 101.7255, icon: icons.facility },
        { name: "Lecture Theatres", lat: 3.2165, lng: 101.7283, icon: icons.facility },
        { name: "Dewan Tunku Abdul Rahman (DTAR)", lat: 3.2148, lng: 101.7265, icon: icons.facility },
        { name: "Bangunan Tan Sri Khaw Kai Boh", lat: 3.2135, lng: 101.7237, icon: icons.facility },
        { name: "Cyber Centre (CITC)", lat: 3.2128, lng: 101.7230, icon: icons.facility },

        // === Sports & Student Life ===
        { name: "Sports Complex", lat: 3.2182, lng: 101.7268, icon: icons.sports },
        { name: "Student Dorms", lat: 3.2185, lng: 101.7285, icon: icons.other },

        // === Admin & Services ===
        { name: "DSA (Dept of Student Affairs)", lat: 3.2140, lng: 101.7242, icon: icons.admin },
        { name: "DOS (Dept of Security)", lat: 3.2137, lng: 101.7244, icon: icons.admin },
        { name: "Main Entrance", lat: 3.2130, lng: 101.7258, icon: icons.other },

        // === Food ===
        { name: "Block CC (Cafeteria)", lat: 3.2130, lng: 101.7225, icon: icons.food },
        { name: "Lily's Cafe & Training Restaurant", lat: 3.2182, lng: 101.7292, icon: icons.food },
        { name: "Student Cafeteria (East)", lat: 3.2172, lng: 101.7298, icon: icons.food },
    ];

    const locationInput = document.getElementById('location');
    let selectedMarker = null;

    // Add markers to map
    locations.forEach(loc => {
        const marker = L.marker([loc.lat, loc.lng], { icon: loc.icon })
            .addTo(map)
            .bindPopup(`<b>${loc.name}</b><br><small class="text-blue-600 cursor-pointer">Click to select this location</small>`, {
                closeButton: false,
                className: 'campus-popup'
            });

        marker.on('click', function() {
            // Set location input value
            locationInput.value = loc.name;
            locationInput.dispatchEvent(new Event('input', { bubbles: true }));
            locationInput.dispatchEvent(new Event('change', { bubbles: true }));

            // Highlight selected marker
            if (selectedMarker) {
                selectedMarker.closePopup();
            }
            selectedMarker = marker;
            marker.openPopup();

            // Flash the input to show it was updated
            locationInput.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
            setTimeout(() => {
                locationInput.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
            }, 1500);
        });
    });

    // Also allow clicking anywhere on the map for custom location
    map.on('click', function(e) {
        // Only if not clicking a marker - let user type a custom spot
    });

    // Fix Leaflet rendering issue when map is in a hidden/dynamic container
    setTimeout(() => { map.invalidateSize(); }, 200);
})();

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

.dark select:disabled {
    background-color: #374151;
}

/* Step indicator styles */
.step-circle {
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Campus map marker styles */
.campus-marker {
    background: transparent !important;
    border: none !important;
}

.campus-popup .leaflet-popup-content-wrapper {
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.campus-popup .leaflet-popup-content {
    margin: 8px 12px;
    font-size: 13px;
    line-height: 1.4;
}

#campusMapContainer {
    transition: box-shadow 0.3s ease;
}

#campusMapContainer:hover {
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
}
</style>
@endsection