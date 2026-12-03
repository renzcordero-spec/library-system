<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\QueryException;

class AccountController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Manage User Accounts
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = $validated['search'] ?? null;

        // Account statistics
        $stats = [
            'total' => User::count(),

            'admins' => User::where(
                'role', 'admin'
            )->count(),

            'librarians' => User::where(
                'role', 'librarian'
            )->count(),
        ];

        // Retrieve administrators and librarians
        $users = User::query()

            ->whereIn('role', [
                'admin',
                'librarian',
            ])

            ->when(
                $search !== null && $search !== '',
                function ($query) use ($search) {

                    $query->where(function ($q) use ($search) {

                        $q->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'email',
                            'like',
                            "%{$search}%"
                        );

                    });

                }
            )

            ->orderByRaw(
                "CASE WHEN role = 'admin' THEN 0 ELSE 1 END"
            )

            ->latest()

            ->paginate(10)

            ->withQueryString();

        return view(
            'accounts.index',
            compact('users', 'stats')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Register Librarian
    |--------------------------------------------------------------------------
    */

    public function showRegister()
    {
        Gate::authorize('create', User::class);

        return view('auth.register');
    }


    public function register(Request $request)
    {
        Gate::authorize('create', User::class);

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:12',
                'max:72',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('The password must not exceed 72 bytes.');
                    }
                },
            ],

        ]);

        $user = new User();

        $user->name = $validated['name'];

        $user->email = $validated['email'];

        $user->password = Hash::make(
            $validated['password']
        );

        $user->role = 'librarian';

        $user->save();

        return redirect()
            ->route('accounts.index')
            ->with(
                'success',
                'Librarian account created successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Edit Librarian
    |--------------------------------------------------------------------------
    */

    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        return view(
            'accounts.edit',
            compact('user')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Librarian
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        User $user
    ) {
        Gate::authorize('update', $user);

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'required_with:password_confirmation',
                'string',
                'min:12',
                'max:72',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('The password must not exceed 72 bytes.');
                    }
                },
            ],

        ]);

        DB::transaction(function () use (
            $user,
            $validated,
            $request
        ) {

            $oldEmail = $user->email;

            $user->name = $validated['name'];

            $user->email = $validated['email'];

            $emailChanged = $user->isDirty('email');

            if ($emailChanged) {

                $user->email_verified_at = null;

            }

            // Change password only when provided
            $passwordChanged = $request->filled('password');

            if ($passwordChanged) {

                $user->password = Hash::make(
                    $validated['password']
                );

                $user->remember_token = Str::random(60);

            }

            $user->save();

            // Remove outstanding password reset tokens
            if ($emailChanged || $passwordChanged) {

                Password::deleteToken($user);

                if ($emailChanged) {

                    $oldAccount = new User();

                    $oldAccount->email = $oldEmail;

                    Password::deleteToken($oldAccount);

                }

            }

        });

        return redirect()
            ->route('accounts.index')
            ->with(
                'success',
                'Librarian account updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Librarian
    |--------------------------------------------------------------------------
    */

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        try {

            // Protect historical borrowing records
            if (
                Borrowing::where(
                    'user_id',
                    $user->id
                )->exists()
            ) {

                return back()->with(
                    'error',
                    'Cannot delete an account with borrowing records.'
                );

            }

            DB::transaction(function () use ($user) {

                Password::deleteToken($user);

                $user->delete();

            });

            return redirect()
                ->route('accounts.index')
                ->with(
                    'success',
                    'Librarian account deleted successfully.'
                );

        } catch (QueryException $e) {

            report($e);

            return back()->with(
                'error',
                'Unable to delete this account.'
            );

        }
    }


    /*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }


    public function sendResetLink(Request $request)
    {
        $request->validate([

            'email' => [
                'required',
                'email',
            ],

        ]);

        Password::sendResetLink(
            $request->only('email')
        );

        return back()->with(
            'status',
            'If the account exists, a password reset link has been sent.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Show Reset Password Form
    |--------------------------------------------------------------------------
    */

    public function showResetPassword(
        Request $request,
        string $token
    ) {
        return view('auth.reset-password', [

            'token' => $token,

            'email' => $request->query('email'),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request)
    {
        $request->validate([

            'token' => [
                'required',
                'string',
            ],

            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
                'string',
                'min:12',
                'max:72',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('The password must not exceed 72 bytes.');
                    }
                },
            ],

        ]);

        $status = Password::reset(

            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),

            function (User $user, string $password) {

                $user->forceFill([

                    'password' => Hash::make($password),

                    'remember_token' => Str::random(60),

                ])->save();

                event(new PasswordReset($user));

            }

        );

        if ($status === Password::PASSWORD_RESET) {

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Password reset successfully. Please log in.'
                );

        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => __($status),
            ]);
    }
}
