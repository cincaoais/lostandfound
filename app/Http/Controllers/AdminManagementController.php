<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class AdminManagementController extends Controller
{
    /**
     * Display the admin management page with user list
     */

   public function index(Request $request)
    {
        $query = User::query();

        // Apply filters if provided
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('userName', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('userEmail', 'LIKE', "%{$search}%")
                  ->orWhere('userPhoneNumber', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('userStatus', $request->get('status'));
        }

        $perPage = $request->get('per_page', 10);
        $users = $query->orderBy('created_at', 'desc')->paginate($perPage);

        // Get all admins for the admin management table
        $admins = Admin::orderBy('created_at', 'desc')->get();
        $currentAdmin = Auth::guard('admin')->user();

        return view('admin.management.index', compact('users', 'admins', 'currentAdmin'));
    }
    public function viewUser($id): JsonResponse
    {
        $user = User::findOrFail($id);
        
        // Log admin viewing specific user details
        try {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'View User Details',
                    "Admin {$admin->adminName} viewed details for user: {$user->userName} (ID: {$user->userID}, Email: {$user->userEmail}) from IP: " . request()->ip(),
                    $user->userID
                );
            }
        } catch (\Exception $e) {
            Log::error('Failed to log admin view user details: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }
        
        return response()->json($user);
    }

    /**
     * Show the form for editing a user
     */
//    public function editUser($id)
//    {
//        $user = User::findOrFail($id);
//        
//        // Log admin accessing edit form
//        try {
//            $admin = Auth::guard('admin')->user();
//            if ($admin) {
//                AuditLogController::logAdminActivity(
//                    $admin->adminID,
//                    'Access Edit User Form',
//                    "Admin {$admin->adminName} accessed edit form for user: {$user->userName} (ID: {$user->userID}) from IP: " . request()->ip(),
//                    $user->userID
//                );
//            }
//        } catch (\Exception $e) {
//            Log::error('Failed to log admin edit user form access: ' . $e->getMessage(), ['user_id' => $user->userID]);
//        }
//        
//        return view('admin.management.edit', compact('user'));
//    }

    /**
     * Update user information
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $originalData = $user->toArray(); // Store original data for comparison
        
        $validator = Validator::make($request->all(), [
            'userName' => 'required|string|max:255',
            'userEmail' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'userEmail')->ignore($user->userID, 'userID')
            ],
            'userPhoneNumber' => 'required|string|max:20',
            'userGender' => 'required|in:Male,Female,Other',
            'userDateOfBirth' => 'required|date',
            'userStatus' => 'required|in:Active,Inactive,Suspended',
            'role' => 'nullable|string|max:50',
            'character' => 'nullable|string|max:100',
            'points' => 'nullable|integer|min:0',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            // Log failed validation attempt
            try {
                $admin = Auth::guard('admin')->user();
                if ($admin) {
                    AuditLogController::logAdminActivity(
                        $admin->adminID,
                        'Failed User Update',
                        "Admin {$admin->adminName} attempted to update user {$user->userName} (ID: {$user->userID}) but validation failed from IP: " . $request->ip(),
                        $user->userID
                    );
                }
            } catch (\Exception $e) {
                Log::error('Failed to log admin update validation failure: ' . $e->getMessage());
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $updateData = [
            'userName' => $request->userName,
            'userEmail' => $request->userEmail,
            'userPhoneNumber' => $request->userPhoneNumber,
            'userGender' => $request->userGender,
            'userDateOfBirth' => $request->userDateOfBirth,
            'userStatus' => $request->userStatus,
            'role' => $request->role,
            'character' => $request->character,
            'points' => $request->points ?? 0,
        ];

        // Only update password if provided
        $passwordUpdated = false;
        if ($request->filled('password')) {
            $updateData['userPassword'] = Hash::make($request->password);
            $passwordUpdated = true;
        }

        $user->update($updateData);

        // Log successful user update with detailed changes
        try {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                $changes = [];
                
                // Track what changed
                foreach ($updateData as $key => $value) {
                    if ($key === 'userPassword') continue; // Don't log password changes in detail
                    if (isset($originalData[$key]) && $originalData[$key] != $value) {
                        $changes[] = "{$key}: '{$originalData[$key]}' → '{$value}'";
                    }
                }
                
                $changesText = !empty($changes) ? 'Changes: ' . implode(', ', $changes) : 'No field changes detected';
                if ($passwordUpdated) {
                    $changesText .= ', Password: Updated';
                }
                
                AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'User Updated',
                    "Admin {$admin->adminName} successfully updated user: {$user->userName} (ID: {$user->userID}). {$changesText} from IP: " . $request->ip(),
                    $user->userID
                );
            }
        } catch (\Exception $e) {
            Log::error('Failed to log admin user update: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        return redirect()->route('admin.management.index')
            ->with('success', 'User information updated successfully.');
    }

    /**
     * Ban user
     */
    public function banUser($id)
    {
        $user = User::findOrFail($id);
        $originalStatus = $user->userStatus;
        
        $user->update(['userStatus' => 'Suspended']);

        // Log user ban action
        try {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'User Banned',
                    "Admin {$admin->adminName} banned user: {$user->userName} (ID: {$user->userID}, Email: {$user->userEmail}). Status changed from '{$originalStatus}' to 'Suspended' from IP: " . request()->ip(),
                    $user->userID
                );
            }
        } catch (\Exception $e) {
            Log::error('Failed to log admin user ban: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        return redirect()->back()
            ->with('success', 'User has been banned successfully.');
    }

    /**
     * Unban user
     */
    public function unbanUser($id)
    {
        $user = User::findOrFail($id);
        $originalStatus = $user->userStatus;
        
        $user->update(['userStatus' => 'Active']);

        // Log user unban action
        try {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'User Unbanned',
                    "Admin {$admin->adminName} unbanned user: {$user->userName} (ID: {$user->userID}, Email: {$user->userEmail}). Status changed from '{$originalStatus}' to 'Active' from IP: " . request()->ip(),
                    $user->userID
                );
            }
        } catch (\Exception $e) {
            Log::error('Failed to log admin user unban: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        return redirect()->back()
            ->with('success', 'User has been unbanned successfully.');
    }

    /**
     * Toggle user status (Active/Inactive)
     */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $originalStatus = $user->userStatus;
        
        $newStatus = $user->userStatus === 'Active' ? 'Inactive' : 'Active';
        $user->update(['userStatus' => $newStatus]);

        // Log user status toggle
        try {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'User Status Changed',
                    "Admin {$admin->adminName} changed status for user: {$user->userName} (ID: {$user->userID}, Email: {$user->userEmail}) from '{$originalStatus}' to '{$newStatus}' from IP: " . request()->ip(),
                    $user->userID
                );
            }
        } catch (\Exception $e) {
            Log::error('Failed to log admin user status toggle: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        return redirect()->back()
            ->with('success', "User status changed to {$newStatus}.");
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $userData = [
            'id' => $user->userID,
            'name' => $user->userName,
            'email' => $user->userEmail,
            'status' => $user->userStatus
        ];
        
        $user->delete();

        // Log user deletion
        try {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'User Deleted',
                    "Admin {$admin->adminName} permanently deleted user: {$userData['name']} (ID: {$userData['id']}, Email: {$userData['email']}, Status: {$userData['status']}) from IP: " . request()->ip(),
                    $userData['id'] // Note: User ID may not exist in DB anymore, but good for audit trail
                );
            }
        } catch (\Exception $e) {
            Log::error('Failed to log admin user deletion: ' . $e->getMessage(), ['deleted_user_id' => $userData['id']]);
        }

        return redirect()->route('admin.management.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Search users
     */
    public function searchUsers(Request $request)
    {
        $query = $request->get('search');
        
        $users = User::where('userName', 'LIKE', "%{$query}%")
            ->orWhere('userEmail', 'LIKE', "%{$query}%")
            ->orWhere('userPhoneNumber', 'LIKE', "%{$query}%")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Log user search action
        try {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'User Search',
                    "Admin {$admin->adminName} searched for users with query: '{$query}'. Results found: {$users->total()} from IP: " . $request->ip()
                );
            }
        } catch (\Exception $e) {
            Log::error('Failed to log admin user search: ' . $e->getMessage(), ['search_query' => $query]);
        }

        return view('admin.management.index', compact('users', 'query'));
    }
    /**
     * View admin details (for current admin only)
     */
    public function viewCurrentAdmin(): JsonResponse
    {
        $admin = Auth::guard('admin')->user();
        
        // Log admin viewing their own details
        try {
            AuditLogController::logAdminActivity(
                $admin->adminID,
                'View Own Profile',
                "Admin {$admin->adminName} viewed their own profile details from IP: " . request()->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin view own profile: ' . $e->getMessage());
        }
        
        return response()->json($admin);
    }

    /**
     * Show form for editing current admin's profile
     */
    public function editCurrentAdmin()
    {
        $admin = Auth::guard('admin')->user();
        
        // Log admin accessing their own edit form
        try {
            AuditLogController::logAdminActivity(
                $admin->adminID,
                'Access Own Profile Edit',
                "Admin {$admin->adminName} accessed their own profile edit form from IP: " . request()->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin profile edit access: ' . $e->getMessage());
        }
        
        return view('admin.management.edit-admin', compact('admin'));
    }

    /**
     * Update current admin's profile
     */
    public function updateCurrentAdmin(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $originalData = $admin->toArray();
        
        $validator = Validator::make($request->all(), [
            'adminName' => 'required|string|max:255',
            'adminEmail' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'adminEmail')->ignore($admin->adminID, 'adminID')
            ],
            'adminPhoneNumber' => 'required|string|max:20',
            'current_password' => 'required_with:new_password',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Verify current password if changing password
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $admin->adminPassword)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Current password is incorrect'])
                    ->withInput();
            }
        }

        $updateData = [
            'adminName' => $request->adminName,
            'adminEmail' => $request->adminEmail,
            'adminPhoneNumber' => $request->adminPhoneNumber,
        ];

        $passwordUpdated = false;
        if ($request->filled('new_password')) {
            $updateData['adminPassword'] = Hash::make($request->new_password);
            $passwordUpdated = true;
        }

        $admin->update($updateData);

        // Log the update
        try {
            $changes = [];
            foreach ($updateData as $key => $value) {
                if ($key === 'adminPassword') continue;
                if (isset($originalData[$key]) && $originalData[$key] != $value) {
                    $changes[] = "{$key}: updated";
                }
            }
            
            $changesText = !empty($changes) ? 'Changes: ' . implode(', ', $changes) : 'No field changes detected';
            if ($passwordUpdated) {
                $changesText .= ', Password: Updated';
            }
            
            AuditLogController::logAdminActivity(
                $admin->adminID,
                'Profile Updated',
                "Admin {$admin->adminName} updated their own profile. {$changesText} from IP: " . request()->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin profile update: ' . $e->getMessage());
        }

        return redirect()->route('admin.management.index')
            ->with('success', 'Your profile has been updated successfully.');
    }

    /**
     * Show form for creating new admin
     */
    public function createAdmin()
    {
        $currentAdmin = Auth::guard('admin')->user();
        
        // Log admin accessing create admin form
        try {
            AuditLogController::logAdminActivity(
                $currentAdmin->adminID,
                'Access Create Admin Form',
                "Admin {$currentAdmin->adminName} accessed create admin form from IP: " . request()->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin create admin form access: ' . $e->getMessage());
        }
        
        return view('admin.management.create-admin');
    }

    /**
     * Store new admin
     */
    public function storeAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'adminName' => 'required|string|max:255',
            'adminEmail' => 'required|email|max:255|unique:admins,adminEmail',
            'adminPhoneNumber' => 'required|string|max:20',
            'role' => 'required|in:admin',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $admin = Admin::create([
            'adminName' => $request->adminName,
            'adminEmail' => $request->adminEmail,
            'adminPhoneNumber' => $request->adminPhoneNumber,
            'role' => $request->role,
            'adminPassword' => Hash::make($request->password),
        ]);

        // Log admin creation
        try {
            $currentAdmin = Auth::guard('admin')->user();
            AuditLogController::logAdminActivity(
                $currentAdmin->adminID,
                'Admin Created',
                "Admin {$currentAdmin->adminName} created new admin account: {$admin->adminName} (Email: {$admin->adminEmail}, Role: {$admin->role}) from IP: " . request()->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin creation: ' . $e->getMessage());
        }

        return redirect()->route('admin.management.index')
            ->with('success', 'New admin account created successfully.');
    }

    /**
     * View any admin details (read-only for other admins)
     */
    public function viewAdmin($id): JsonResponse
    {
        $admin = Admin::findOrFail($id);
        $currentAdmin = Auth::guard('admin')->user();
        
        // Log admin viewing another admin's details
        try {
            AuditLogController::logAdminActivity(
                $currentAdmin->adminID,
                'View Admin Details',
                "Admin {$currentAdmin->adminName} viewed details for admin: {$admin->adminName} (ID: {$admin->adminID}) from IP: " . request()->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin view admin details: ' . $e->getMessage());
        }
        
        // Remove sensitive information for other admins
        $adminData = $admin->toArray();
        unset($adminData['adminPassword']);
        
        return response()->json($adminData);
    }

    /**
     * Toggle admin status (for other admins, not self)
     */
    public function toggleAdminStatus($id)
    {
        $admin = Admin::findOrFail($id);
        $currentAdmin = Auth::guard('admin')->user();
        
        // Prevent admin from changing their own status
        if ($admin->adminID === $currentAdmin->adminID) {
            return redirect()->back()
                ->with('error', 'You cannot change your own account status.');
        }

        $originalStatus = $admin->status ?? 'Active';
        $newStatus = $originalStatus === 'Active' ? 'Inactive' : 'Active';
        
        $admin->update(['status' => $newStatus]);

        // Log admin status change
        try {
            AuditLogController::logAdminActivity(
                $currentAdmin->adminID,
                'Admin Status Changed',
                "Admin {$currentAdmin->adminName} changed status for admin: {$admin->adminName} (ID: {$admin->adminID}) from '{$originalStatus}' to '{$newStatus}' from IP: " . request()->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin status change: ' . $e->getMessage());
        }

        return redirect()->back()
            ->with('success', "Admin status changed to {$newStatus}.");
    }
}