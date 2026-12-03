<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Display profile
    public function index(Request $request)
    {
        $user = $request->user();

        return view('profile.index', compact('user'));
    }

    // Update personal information
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'current_password' => 'required|current_password',
        ]);

        $user->name = $validated['name'];

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->email = $validated['email'];

        $user->save();

        return back()->with(
            'success',
            'Profile updated successfully.'
        );
    }

    // Change personal password
    public function changePassword(Request $request)
    {
        $request->validateWithBag('passwordChange', [

            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],

        ]);

        $user = $request->user();

        $user->password = Hash::make(
            $request->password
        );

        $user->remember_token = Str::random(60);

        $user->save();

        $request->session()->regenerate();

        return back()->with(
            'success',
            'Password changed successfully.'
        );
    }
}