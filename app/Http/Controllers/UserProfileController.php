<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\Feedback;
use Carbon\Carbon;

class UserProfileController extends Controller
{
    /**
     * Display user profile page
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to view your profile.');
        }

        $user = Auth::user();
        $stats = $this->getUserStats($user->userID);
        $recentFeedback = $this->getRecentFeedback($user->userID);
        
        return view('profile.index', compact('user', 'stats', 'recentFeedback'));
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login to update your profile.'
            ], 401);
        }

        $user = Auth::user();

        try {
            $request->validate([
                'username' => 'required|string|max:50|unique:users,username,' . $user->userID . ',userID',
                'userEmail' => 'required|email|max:50|unique:users,userEmail,' . $user->userID . ',userID',
                // Updated phone validation for Malaysian format starting with 01
                'userPhoneNumber' => [
                    'required',
                    'string',
                    'regex:/^01[0-9]{8,9}$/',
                    'unique:users,userPhoneNumber,' . $user->userID . ',userID'
                ],
                'userGender' => 'required|string|in:Male,Female,Other',
                'userDateOfBirth' => 'required|date|before:today',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Increased to 2MB
                'bio' => 'nullable|string|max:500'
            ], [
                // Custom error messages for phone validation
                'userPhoneNumber.regex' => 'Phone number must start with 01 and contain 10-11 digits (e.g., 0123456789 or 01234567890).',
                'userPhoneNumber.required' => 'Phone number is required.',
                'userPhoneNumber.unique' => 'This phone number is already registered.'
            ]);

            $updateData = [
                'username' => $request->username,
                'userEmail' => $request->userEmail,
                'userPhoneNumber' => $request->userPhoneNumber,
                'userGender' => $request->userGender,
                'userDateOfBirth' => $request->userDateOfBirth,
                'bio' => $request->bio
            ];

            // Handle profile picture upload as base64
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                
                // Validate file size and type
                if ($file->isValid()) {
                    // Convert to base64
                    $imageData = file_get_contents($file->getPathname());
                    $base64 = base64_encode($imageData);
                    $mimeType = $file->getMimeType();
                    $base64Image = 'data:' . $mimeType . ';base64,' . $base64;
                    
                    $updateData['profile_picture'] = $base64Image;
                    
                    Log::info('Profile picture converted to base64', [
                        'user_id' => $user->userID,
                        'mime_type' => $mimeType,
                        'size' => strlen($base64Image)
                    ]);
                }
            }

            $user->update($updateData);

            Log::info('Profile updated successfully', ['user_id' => $user->userID]);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => $user->fresh(),
                'profile_picture_url' => $user->profile_picture
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed for profile update', [
                'user_id' => $user->userID,
                'errors' => $e->validator->errors()->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating user profile', [
                'user_id' => $user->userID,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to update profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * BASE64 DATABASE METHOD: Upload profile picture as base64 to database
     */
    public function uploadProfilePictureBase64(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'error' => 'Not authenticated'], 401);
            }

            // Validate the uploaded file
            $request->validate([
                'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048' // 2MB max
            ]);

            $user = Auth::user();
            $file = $request->file('profile_picture');

            if (!$file || !$file->isValid()) {
                return response()->json(['success' => false, 'error' => 'Invalid file uploaded'], 400);
            }

            Log::info('Processing file upload', [
                'user_id' => $user->userID,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ]);

            // Convert to base64
            $imageData = file_get_contents($file->getPathname());
            if ($imageData === false) {
                return response()->json(['success' => false, 'error' => 'Could not read file data'], 500);
            }

            $base64 = base64_encode($imageData);
            $mimeType = $file->getMimeType();
            $base64Image = 'data:' . $mimeType . ';base64,' . $base64;

            // Update database
            $updated = $user->update(['profile_picture' => $base64Image]);
            
            if (!$updated) {
                return response()->json(['success' => false, 'error' => 'Failed to update database'], 500);
            }

            Log::info('Profile picture uploaded successfully', [
                'user_id' => $user->userID,
                'image_size' => strlen($base64Image)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture uploaded successfully!',
                'image_url' => $base64Image
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed for file upload', [
                'errors' => $e->validator->errors()->all()
            ]);
            
            return response()->json([
                'success' => false, 
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            Log::error('Upload error occurred', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'error' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * AJAX METHOD: Handle image upload via AJAX with base64 conversion
     */
    public function uploadProfilePictureAjax(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'error' => 'Not authenticated'], 401);
            }

            $imageData = $request->input('image_data');
            
            if (!$imageData) {
                return response()->json(['success' => false, 'error' => 'No image data provided'], 400);
            }

            // Validate base64 format
            if (!preg_match('/^data:image\/(jpeg|png|jpg|gif);base64,/', $imageData)) {
                return response()->json(['success' => false, 'error' => 'Invalid image format'], 400);
            }

            // Check image size (optional - base64 is about 33% larger than original)
            if (strlen($imageData) > 3000000) { // ~2.25MB in base64
                return response()->json(['success' => false, 'error' => 'Image too large'], 400);
            }

            $user = Auth::user();
            $updated = $user->update(['profile_picture' => $imageData]);
            
            if (!$updated) {
                return response()->json(['success' => false, 'error' => 'Failed to update database'], 500);
            }

            Log::info('AJAX profile picture uploaded successfully', [
                'user_id' => $user->userID,
                'image_size' => strlen($imageData)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture uploaded successfully!',
                'image_url' => $imageData
            ]);

        } catch (\Exception $e) {
            Log::error('AJAX upload error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'error' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change user password
     */
    public function changeUserPassword(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Please login to change your password.'
                ], 401);
            }

            $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
                'new_password_confirmation' => 'required|string'
            ]);

            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->userPassword)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Current password is incorrect.'
                ], 400);
            }

            $user->update([
                'userPassword' => Hash::make($request->new_password)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully!'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error changing password: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to change password. Please try again.'
            ], 500);
        }
    }

    /**
     * Update security questions
     */
    public function updateSecurityQuestions(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Please login to update security questions.'
                ], 401);
            }

            $request->validate([
                'securityQuestion1' => 'required|string|max:255',
                'securityAnswer1' => 'required|string|max:255',
                'securityQuestion2' => 'required|string|max:255',
                'securityAnswer2' => 'required|string|max:255',
                'current_password' => 'required'
            ]);

            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->userPassword)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Current password is incorrect.'
                ], 400);
            }

            $user->update([
                'securityQuestion1' => $request->securityQuestion1,
                'securityAnswer1' => Hash::make(strtolower(trim($request->securityAnswer1))),
                'securityQuestion2' => $request->securityQuestion2,
                'securityAnswer2' => Hash::make(strtolower(trim($request->securityAnswer2)))
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Security questions updated successfully!'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating security questions: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to update security questions. Please try again.'
            ], 500);
        }
    }

    /**
     * Submit feedback
     */
    public function submitUserFeedback(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Please login to submit feedback.'
                ], 401);
            }

            $request->validate([
                'comment' => 'required|string|max:100'
            ]);

            $feedback = Feedback::create([
                'userID' => Auth::id(),
                'comment' => $request->comment,
                'timestamp' => now()->toDateString(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your feedback!',
                'feedback' => [
                    'id' => $feedback->feedbackID,
                    'comment' => $feedback->comment,
                    'date' => $feedback->created_at->format('M j, Y'),
                    'days_ago' => $feedback->created_at->diffForHumans(),
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting feedback: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to submit feedback. Please try again.'
            ], 500);
        }
    }

    /**
     * Get user feedback history
     */
    public function getUserFeedbackHistory()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login to view feedback history.'
            ], 401);
        }
        
        try {
            $feedback = Feedback::where('userID', Auth::id())
                               ->orderBy('created_at', 'desc')
                               ->get()
                               ->map(function ($item) {
                                   return [
                                       'id' => $item->feedbackID,
                                       'comment' => $item->comment,
                                       'date' => $item->created_at->format('M j, Y'),
                                       'days_ago' => $item->created_at->diffForHumans(),
                                       'timestamp' => $item->created_at
                                   ];
                               });
                               
            return response()->json([
                'success' => true,
                'feedback' => $feedback
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting feedback history: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to load feedback history.'
            ], 500);
        }
    }

    /**
     * Delete feedback
     */
    public function deleteUserFeedback($feedbackId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login to delete feedback.'
            ], 401);
        }

        try {
            $feedback = Feedback::where('feedbackID', $feedbackId)
                               ->where('userID', Auth::id())
                               ->first();

            if (!$feedback) {
                return response()->json([
                    'success' => false,
                    'error' => 'Feedback not found or you do not have permission to delete it.'
                ], 404);
            }

            $feedback->delete();

            return response()->json([
                'success' => true,
                'message' => 'Feedback deleted successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting feedback: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to delete feedback. Please try again.'
            ], 500);
        }
    }

    /**
     * Delete profile picture (sets to null)
     */
    public function deleteProfilePicture()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login to delete profile picture.'
            ], 401);
        }

        try {
            $user = Auth::user();
            $updated = $user->update(['profile_picture' => null]);
            
            if (!$updated) {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to update database.'
                ], 500);
            }

            Log::info('Profile picture deleted successfully', ['user_id' => $user->userID]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture deleted successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting profile picture: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to delete profile picture. Please try again.'
            ], 500);
        }
    }

    // Private helper methods

    private function getUserStats($userId)
    {
        try {
            $user = User::find($userId);
            $age = null;
            if ($user && $user->userDateOfBirth) {
                $age = Carbon::parse($user->userDateOfBirth)->age;
            }

            $stats = [
                'total_items_posted' => \App\Models\Item::where('userID', $userId)->count(),
                'items_found' => \App\Models\Item::where('userID', $userId)->where('itemType', 'found')->count(),
                'items_lost' => \App\Models\Item::where('userID', $userId)->where('itemType', 'lost')->count(),
                'items_claimed' => \App\Models\Item::where('userID', $userId)->where('itemType', 'claimed')->count(),
                'total_feedback' => Feedback::where('userID', $userId)->count(),
                'points' => $user ? $user->points : 0,
                'member_since' => $user ? $user->created_at->format('M Y') : 'Unknown',
                'age' => $age,
                'account_status' => $user ? $user->userStatus : 'Unknown'
            ];

            return $stats;
        } catch (\Exception $e) {
            Log::error('Error getting user stats: ' . $e->getMessage());
            return [
                'total_items_posted' => 0,
                'items_found' => 0,
                'items_lost' => 0,
                'items_claimed' => 0,
                'total_feedback' => 0,
                'points' => 0,
                'member_since' => 'Unknown',
                'age' => null,
                'account_status' => 'Unknown'
            ];
        }
    }

    private function getRecentFeedback($userId)
    {
        try {
            return Feedback::where('userID', $userId)
                          ->orderBy('created_at', 'desc')
                          ->limit(5)
                          ->get()
                          ->map(function ($feedback) {
                              return [
                                  'id' => $feedback->feedbackID,
                                  'comment' => $feedback->comment,
                                  'date' => $feedback->created_at->format('M j, Y'),
                                  'days_ago' => $feedback->created_at->diffForHumans()
                              ];
                          });
        } catch (\Exception $e) {
            Log::error('Error getting recent feedback: ' . $e->getMessage());
            return collect([]);
        }
    }
}