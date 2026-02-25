<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Where to redirect users after registration.
     * Override the trait property with a method
     *
     * @return string
     */
    protected function redirectTo()
    {
        return '/email/verify/notice';
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        // Calculate the maximum allowed birth year (17 years ago)
        // If current year is 2025, then 2025 - 17 = 2008
        // Anyone born in 2008 or earlier can register (all months of that year)
        $maxBirthYear = Carbon::now()->year - 17;
        $maxBirthDate = $maxBirthYear . '-12-31'; // Last day of the allowed year
        
        return Validator::make($data, [
            'username' => ['required', 'string', 'max:50', 'unique:users'],
            'userEmail' => ['required', 'string', 'email', 'max:50', 'unique:users'],
            'userPhoneNumber' => [
                'required', 
                'string',
                'regex:/^01[0-9]{8,9}$/',  // Must start with 01 and have 8-9 more digits (total 10-11)
                'unique:users'
            ],
            'userGender' => ['required', 'string', 'in:Male,Female,Other'],
            'userDateOfBirth' => [
                'required', 
                'date', 
                'before_or_equal:' . $maxBirthDate,
                'after:1900-01-01'  // Reasonable minimum date
            ],
            'userPassword' => ['required', 'string', 'min:8', 'confirmed'],
            'securityQuestion1' => ['required', 'string', 'max:255'],
            'securityAnswer1' => ['required', 'string', 'max:255'],
            'securityQuestion2' => ['required', 'string', 'max:255'],
            'securityAnswer2' => ['required', 'string', 'max:255'],
        ], [
            'username.unique' => 'This username is already taken.',
            'userEmail.unique' => 'This email address is already registered.',
            'userPhoneNumber.regex' => 'Phone number must start with 01 and contain 10-11 digits total.',
            'userPhoneNumber.unique' => 'This phone number is already registered.',
            'userDateOfBirth.before_or_equal' => 'You must be at least 17 years old to register (born in ' . $maxBirthYear . ' or earlier).',
            'userDateOfBirth.after' => 'Please enter a valid date of birth.',
            'userPassword.min' => 'Password must be at least 8 characters long.',
            'userPassword.confirmed' => 'Password confirmation does not match.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // Log registration attempt
        try {
            AuditLogController::logSystemActivity(
                'User Registration Attempt',
                "Registration attempt for username: {$data['username']}, email: {$data['userEmail']} from IP: " . request()->ip()
            );
            Log::info('User registration attempt logged', ['username' => $data['username'], 'email' => $data['userEmail']]);
        } catch (\Exception $e) {
            Log::error('Failed to log registration attempt: ' . $e->getMessage());
        }

        $user = User::create([
            'username' => $data['username'],
            'userEmail' => $data['userEmail'],
            'userPhoneNumber' => $data['userPhoneNumber'],
            'userGender' => $data['userGender'],
            'userDateOfBirth' => $data['userDateOfBirth'],
            'userPassword' => Hash::make($data['userPassword']),
            'role' => 'User', // Default role
            'userStatus' => 'Inactive', // 🔥 FIXED: Default to Inactive until email verification
            'securityQuestion1' => $data['securityQuestion1'],
            'securityAnswer1' => Hash::make($data['securityAnswer1']), // Hash security answers for security
            'securityQuestion2' => $data['securityQuestion2'],
            'securityAnswer2' => Hash::make($data['securityAnswer2']), // Hash security answers for security
            'points' => 0, // Default points
            'email_verified_at' => null, // 🔥 FIXED: Don't mark as verified during registration
        ]);

        // Log successful user creation
        try {
            AuditLogController::logUserActivity(
                $user->userID,
                'User Registered',
                "New user registered: {$user->username} ({$user->userEmail}) with status 'Inactive' from IP: " . request()->ip()
            );
            Log::info('User registration successful audit logged', ['user_id' => $user->userID, 'username' => $user->username, 'email' => $user->userEmail]);
        } catch (\Exception $e) {
            Log::error('Failed to log user registration: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        // Log the attempt to send email
        Log::info('Attempting to send verification email to: ' . $user->userEmail);

        try {
            // Send email verification
            $user->sendEmailVerification();
            Log::info('Email verification sent successfully');
            
            // Log successful email sending
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Verification Email Sent',
                    "Email verification sent to {$user->username} ({$user->userEmail}) during registration"
                );
            } catch (\Exception $e) {
                Log::error('Failed to log email verification sending: ' . $e->getMessage(), ['user_id' => $user->userID]);
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to send verification email: ' . $e->getMessage());
            
            // Log email sending failure
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Verification Email Failed',
                    "Failed to send email verification to {$user->username} ({$user->userEmail}): " . $e->getMessage()
                );
            } catch (\Exception $auditException) {
                Log::error('Failed to log email verification failure: ' . $auditException->getMessage(), ['user_id' => $user->userID]);
            }
            
            // Don't throw error - let registration continue
        }

        return $user;
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        // Log that user was logged out after registration
        try {
            AuditLogController::logUserActivity(
                $user->userID,
                'User Logged Out After Registration',
                "User {$user->username} ({$user->userEmail}) was logged out after registration - email verification required"
            );
            Log::info('User logout after registration audit logged', ['user_id' => $user->userID, 'email' => $user->userEmail]);
        } catch (\Exception $e) {
            Log::error('Failed to log user logout after registration: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        // Log out the user immediately after registration
        // They need to verify email first
        $this->guard()->logout();

        return redirect('/email/verify/notice')
            ->with('status', 'Registration successful! Please check your email to verify your account before you can login.');
    }
    
    /**
     * Handle a registration request for the application.
     * Override the trait method to add better error logging
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        try {
            // Validate the request
            $this->validator($request->all())->validate();

            // Fire the registered event
            event(new Registered($user = $this->create($request->all())));

            // Handle post-registration logic
            $this->guard()->login($user);

            if ($response = $this->registered($request, $user)) {
                return $response;
            }

            return $request->wantsJson()
                        ? new JsonResponse([], 201)
                        : redirect($this->redirectPath());
                        
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log validation failures
            try {
                $errors = $e->errors();
                $errorMessages = [];
                foreach ($errors as $field => $messages) {
                    $errorMessages[] = $field . ': ' . implode(', ', $messages);
                }
                
                AuditLogController::logSystemActivity(
                    'User Registration Failed - Validation',
                    "Registration validation failed from IP: " . $request->ip() . ". Errors: " . implode('; ', $errorMessages)
                );
            } catch (\Exception $auditException) {
                Log::error('Failed to log registration validation failure: ' . $auditException->getMessage());
            }
            
            throw $e; // Re-throw the validation exception
        } catch (\Exception $e) {
            // Log any other registration failures
            try {
                AuditLogController::logSystemActivity(
                    'User Registration Failed - System Error',
                    "Registration failed from IP: " . $request->ip() . ". Error: " . $e->getMessage()
                );
            } catch (\Exception $auditException) {
                Log::error('Failed to log registration system error: ' . $auditException->getMessage());
            }
            
            throw $e; // Re-throw the exception
        }
    }
}