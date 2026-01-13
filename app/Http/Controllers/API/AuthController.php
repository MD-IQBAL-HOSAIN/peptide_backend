<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Mail\PasswordResetMail;
use App\Models\User;
use App\Rules\PasswordRule;
use App\Services\OtpService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseController
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /** Register a User.
     * @return \Illuminate\Http\JsonResponse */

    /* public function register(Request $request) {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $success['user'] =  $user;

        return $this->sendResponse($success, 'User register successfully.');
    } */

    public function register(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|confirmed|min:8',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        // Create the user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // ✅ Generate JWT token for the newly registered user
        $token = auth('api')->login($user);

        // Return response with user info and token
        $success = [
            'user'  => $user,
            'token' => $this->respondWithToken($token),
        ];

        return $this->sendResponse($success, 'User registered successfully.');
    }

    /** Get a JWT via given credentials.
     * @return \Illuminate\Http\JsonResponse */
    public function login()
    {
        $credentials = request(['email', 'password']);

        // 1️⃣ Check if user exists
        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (! $user) {
            return response()->json([
                'code'    => 404,
                'success' => false,
                'message' => 'Account does not exist',
            ], 404); // Status Code: 404
        }

        // 2️⃣ Check password
        if (! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'code'    => 401,
                'success' => false,
                'message' => 'Invalid password',
            ], 401); // Status Code: 401
        }

        // 3️⃣ Attempt login
        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json([
                'code'    => 401,
                'success' => false,
                'message' => 'Unauthorised',
            ], 401); // Status Code: 401
        }

        $token = $this->respondWithToken($token);

        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'name'  => auth('api')->user()->name,
                'email' => auth('api')->user()->email,
                'role'  => auth('api')->user()->role,
            ],
            'message' => 'User logged in successfully !!',
        ], 200); // Status Code: 200
    }

    /** Get the authenticated User.
     * @return \Illuminate\Http\JsonResponse */
    public function profile()
    {
        $success = auth('api')->user();

        return $this->sendResponse($success, 'Refresh token return successfully.');
    }

    /** Log the user out (Invalidate the token).
     * @return \Illuminate\Http\JsonResponse */
    public function logout()
    {
        $user = auth('api')->user();
        auth('api')->logout();
        $message = 'Successfully logged out ' . $user->name . ' !!!';
        return $this->sendResponse([], $message);
    }

    /** Refresh a token.
     * @return \Illuminate\Http\JsonResponse */
    public function refresh()
    {
        $success = $this->respondWithToken(auth('api')->refresh());

        return $this->sendResponse($success, 'Refresh token return successfully.');
    }

    /** Get the token array structure.
     * @param  string $token
     * @return \Illuminate\Http\JsonResponse */
    protected function respondWithToken($token)
    {
        return [
            'access_token' => $token,
            'token_type'   => 'bearer',
            // 'expires_in' => auth('api')->factory()->getTTL() * 60
        ];
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return jsonErrorResponse('Forgot Password Validation failed', 422, $validator->errors()->toArray());
        }

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return jsonErrorResponse('No user found with this email address.', 404);
        }

        // Generate a 6-digit reset token
        $otp = $this->otpService->generateOtp($request->email);

        // Store the token and expiry time in the database
        $user->password_reset_otp             = $otp;
        $user->password_reset_otp_is_verified = false;
        $user->password_reset_otp_expiry      = now()->addMinutes(5); // Token expires after 5 minutes
        $user->save();

        // Send token to the user's email (using Queue)
        Mail::to($user->email)->queue(new PasswordResetMail($otp));

        return jsonResponse(true, 'Password reset OTP has been sent to your email.', 200, ['OTP' => $user->password_reset_otp]);
    }

    public function verifyOtp(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp'   => 'required|string',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return jsonErrorResponse('Profile Update Validation failed', 422, $validator->errors()->toArray());
        }

        // Find the user by email
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return jsonErrorResponse('No user found with this email address.', 404);
        }

        // Check if the OTP matches
        if ($user->password_reset_otp !== removeSpaces($request->otp)) {
            return jsonErrorResponse('Invalid OTP.', 400);
        }

        if (! $user->password_reset_otp) {
            return jsonErrorResponse('Unauthorizied OTP.', 401);
        }

        // Check if the OTP has expired
        if ($user->password_reset_otp_expiry < now()) {
            return jsonErrorResponse('OTP has expired.', 400);
        }

        $user->password_reset_otp_is_verified = true;
        $user->password_reset_otp_expiry      = now()->addMinutes(5);
        $user->save();
        // OTP is valid, proceed to allow password reset
        return jsonResponse(true, 'OTP verified successfully. You can now reset your password with in the next 5 mins.', 200);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => ['required', 'string', 'confirmed', new PasswordRule],
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return jsonErrorResponse('Profile Update Validation failed', 422, $validator->errors()->toArray());
        }

        // Find the user by email
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return jsonErrorResponse('No user found with this email address.', 404);
        }
        if (! $user->password_reset_otp_is_verified) {
            return jsonErrorResponse('Unauthorized attempt.', 401);
        }
        // Check if OTP verification is done
        if ($user->password_reset_otp === null || $user->password_reset_otp_expiry < now()) {
            $user->password_reset_otp_is_verified = false;
            $user->save();
            return jsonErrorResponse('OTP verification failed or expired. Please request a new OTP.', 400);
        }

                                                                                // If OTP is verified and not expired, proceed with password reset
        $user->password                       = Hash::make($request->password); // Hash the new password
        $user->password_reset_otp             = null;                           // Clear the otp after password reset
        $user->password_reset_otp_expiry      = null;                           // Clear the expiry
        $user->password_reset_otp_is_verified = false;
        $user->save();

        return jsonResponse(true, 'Password has been successfully reset.', 200);
    }

    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return jsonErrorResponse('Profile Update Validation failed', 422, $validator->errors()->toArray());
        }

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return jsonErrorResponse('No user found with this email address.', 404);
        }

        // Generate a new 6-digit reset token
        $otp = $this->otpService->generateOtp($request->email);

        // Store the new token and set expiry time
        $user->password_reset_otp             = $otp;
        $user->password_reset_otp_is_verified = false;
        $user->password_reset_otp_expiry      = now()->addMinutes(5); // Token expires after 5 minutes
        $user->save();

        // Send the new token to the user's email
        Mail::to($user->email)->queue(new PasswordResetMail($otp));
        // $this->otpService->sendOtpEmail($request->email, $otp);

        return jsonResponse(true, 'A new password reset OTP has been sent to your email.', 200, ['OTP' => $otp]);
    }

    public function profileRetrieval(Request $request)
    {
        try {
            $user = auth()->user();

            return jsonResponse(
                true,
                'User profile retrieved successfully !!!',
                200,
                $user->only([
                    'id',
                    'name',
                    'email',
                    'avatar',
                    'phone',
                    'date_of_birth',
                    'position',
                    'about',
                    'address',
                    'country',
                    'city',
                    'state',
                ])
            );
        } catch (Exception $e) {
            return jsonErrorResponse('Failed to retrieve user profile.', 500);
        }
    }

    public function ProfileUpdate(Request $request)
    {
        $authenticatedUser = User::find(auth('api')->user()->id);

        // Validation
        $validator = Validator::make($request->all(), [
            'name'          => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255|unique:users,email,' . $authenticatedUser->id,
            'avatar'        => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp,ico,bmp,tiff|max:5120',
            'address'       => 'nullable|string|max:500',
            'phone'         => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'position'      => 'nullable|string|max:500',
            'about'         => 'nullable|string|max:500',
            'country'       => 'nullable|string|max:500',
            'city'          => 'nullable|string|max:500',
            'state'         => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return jsonErrorResponse(
                'Profile Update Validation failed',
                422,
                $validator->errors()->toArray()
            );
        }

        // Update only the fields that exist in request
        if ($request->filled('name')) {
            $authenticatedUser->name = $request->name;
        }

        if ($request->filled('email')) {
            $authenticatedUser->email = $request->email;
        }

        if ($request->filled('address')) {
            $authenticatedUser->address = $request->address;
        }

        if ($request->filled('phone')) {
            $authenticatedUser->phone = $request->phone;
        }

        if ($request->filled('date_of_birth')) {
            $authenticatedUser->date_of_birth = $request->date_of_birth;
        }

        if ($request->filled('position')) {
            $authenticatedUser->position = $request->position;
        }

        if ($request->filled('about')) {
            $authenticatedUser->about = $request->about;
        }

        if ($request->filled('country')) {
            $authenticatedUser->country = $request->country;
        }

        if ($request->filled('city')) {
            $authenticatedUser->city = $request->city;
        }

        if ($request->filled('state')) {
            $authenticatedUser->state = $request->state;
        }

        // Avatar handle
        if ($request->hasFile('avatar')) {
            if ($authenticatedUser->avatar) {
                fileDelete(public_path($authenticatedUser->avatar));
            }

            $avatar                    = $request->file('avatar');
            $avatarName                = $authenticatedUser->id . '_avatar';
            $avatarPath                = fileUpload_old($avatar, 'profile/avatar', $avatarName);
            $authenticatedUser->avatar = $avatarPath;
        }

        $authenticatedUser->save();

        return jsonResponse(
            true,
            'Profile updated successfully',
            200,
            $authenticatedUser->only(['name', 'email', 'avatar', 'address', 'phone', 'date_of_birth', 'position', 'about', 'country', 'city', 'state'])
        );
    }

    public function ChangePassword(Request $request)
    {
        // Create custom validator using Validator facade
        $validator = Validator::make($request->all(), [
            'old_password' => 'required|string',
            'password'     => 'required|string|confirmed|min:8',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return jsonErrorResponse('Profile Update Validation failed', 422, $validator->errors()->toArray());
        }

        // Authenticate the user using JWT
        // $user = JWTAuth::parseToken()->authenticate();
        $user = auth('api')->user();

        if (! $user) {
            return jsonErrorResponse('User not found or unauthorized', 401);
        }

        // Check if the old password matches the current password
        if (! Hash::check($request->old_password, $user->password)) {
            return jsonErrorResponse('Old password is incorrect', 400);
        }

        // Hash the new password and save it to the database
        $user->password = Hash::make($request->password);
        $user->save();

        return jsonResponse(true, 'Password changed successfully', 200, $user->only(['name', 'email', 'avatar']));
    }
}
