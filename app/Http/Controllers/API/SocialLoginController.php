<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class SocialLoginController extends Controller
{

    /*
* Social Login Functionality
*/
    public function socialLogin(Request $request)
    {
        // Custom validation
        $validator = Validator::make($request->all(), [
            'provider' => 'required|in:google,facebook,apple',
            'token' => 'required',
        ]);

        if ($validator->fails()) {
            return jsonErrorResponse('Validation Failed', 422, ['errors' => $validator->errors()]);
        }

        try {
            // Get social user
            $socialUser = Socialite::driver($request->provider)->stateless()->userFromToken($request->token);

            if (!$socialUser) {
                return jsonErrorResponse('Invalid or Expired Token', 422);
            }

            // Check if user exists
            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                // Generate random password
                $password = Str::random(16);

                // Create new user
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'avatar' => $socialUser->getAvatar(),
                    'email_verified_at' => Carbon::now(),
                    'password' => Hash::make($password),
                    $request->provider . '_id' => $socialUser->getId(),
                ]);
            }

            // Generate JWT token
            $token = JWTAuth::fromUser($user);

            // Return response
            return jsonResponse(true, "Login Successfully via " . ucfirst($request->provider), 200, [
                'token' => [
                    'access_token' => $token,
                    'token_type' => 'bearer',
                ],
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'avatar' => $user->avatar,
                ],
            ]);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong', 500, [$e->getMessage()]);
        }
    }




    /*
* Guest Login Functionality
*/
    public function guestLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guest_id' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return jsonErrorResponse('Validation failed', 422, $validator->errors()->toArray());
        }

        try {
            $guestId = $request->guest_id;

            // Check if guest already exists
            $user = User::where('guest_id', $guestId)->first();

            if (!$user) {
                // Generate next guest name (Guest_1, Guest_2, ...)
                $lastGuest = User::where('name', 'like', 'Guest_%')
                    ->orderBy('id', 'desc')
                    ->first();

                $guestNumber = $lastGuest
                    ? ((int) str_replace('Guest_', '', $lastGuest->name)) + 1
                    : 1;

                $guestName = 'Guest_' . $guestNumber;

                // ✅ Generate email using guestId
                $guestEmail = 'guest' . $guestId . '@gmail.com';

                // ✅ Generate random secure password
                $password = 'guest_' . bin2hex(random_bytes(5)); // e.g. guest_fa83b1e4c2

                // Create new guest user
                $user = User::create([
                    'name' => $guestName,
                    'email' => $guestEmail,
                    'guest_id' => $guestId,
                    'is_guest' => true,
                    'password' => Hash::make($password),
                ]);

                // Optional: you can log or return the raw password for testing (not in production)
                $user->raw_password = $password;
            }

            // Generate JWT token
            $token = JWTAuth::fromUser($user);

            // Return success response
            return jsonResponse(true, 'Guest login successful.', 200, [
                'token' => [
                    'access_token' => $token,
                    'token_type' => 'bearer',
                ],
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar,
                    'is_guest' => $user->is_guest,
                    'guest_id' => $user->guest_id,
                ],
            ]);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong', 500, [$e->getMessage()]);
        }
    }
}
