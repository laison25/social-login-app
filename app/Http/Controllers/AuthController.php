<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?? 'Google User',
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(Str::random(16)),
                    'student_id' => '23810310088',
                    'avatar' => $googleUser->getAvatar(),
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                ]);
            } else {
                $user->update([
                    'name' => $googleUser->getName() ?? $user->name,
                    'student_id' => '23810310088',
                    'avatar' => $googleUser->getAvatar(),
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                ]);
            }

            Auth::login($user);

            return redirect('/home');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Đăng nhập Google thất bại');
        }
    }

    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $facebookUser = Socialite::driver('facebook')->user();

            $email = $facebookUser->getEmail();

            if (!$email) {
                $email = 'facebook_' . $facebookUser->getId() . '@example.com';
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $facebookUser->getName() ?? 'Facebook User',
                    'email' => $email,
                    'password' => bcrypt(Str::random(16)),
                    'student_id' => '23810310088',
                    'avatar' => $facebookUser->getAvatar(),
                    'provider' => 'facebook',
                    'provider_id' => $facebookUser->getId(),
                ]);
            } else {
                $user->update([
                    'name' => $facebookUser->getName() ?? $user->name,
                    'student_id' => '23810310088',
                    'avatar' => $facebookUser->getAvatar(),
                    'provider' => 'facebook',
                    'provider_id' => $facebookUser->getId(),
                ]);
            }

            Auth::login($user);

            return redirect('/home');
        } catch (\Exception $e) {
    dd($e->getMessage());
}
        }
    }