<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Patient;
use App\Services\EmailJsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show Register Form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle Registration
    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email'    => ['nullable', 'email:rfc,dns', 'unique:users'],
            'phone'    => ['required', 'digits:10', 'unique:users'],
            'password' => ['required', 'min:6', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', 'confirmed'],
        ], [
            'name.required' => 'Name is required.',
            'name.min' => 'Name must be at least 3 characters.',
            'name.regex' => 'Name should only contain letters and spaces.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Phone number is required.',
            'phone.digits' => 'Phone number must be exactly 10 digits.',
            'phone.unique' => 'This phone number is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.regex' => 'Password must contain uppercase, lowercase, and number.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => 'patient',
        ]);

        // Create linked patient profile
        Patient::create(['user_id' => $user->id]);

        Auth::login($user);

        return redirect()->route('patient.dashboard')
                         ->with('success', 'Welcome to SwasthaQueue!');
    }

    // Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function requestPasswordOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'digits:10'],
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'No account was found for this phone number.'])->withInput();
        }

        if ($user->role !== 'patient') {
            return back()->withErrors([
                'phone' => ucfirst($user->role) . ' accounts cannot use forgot password. Please contact the admin desk.',
            ])->withInput();
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('password_otps')->insert([
            'user_id' => $user->id,
            'phone' => $user->phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(15),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $message = 'A 6-digit OTP has been created in the database.';

        if ($user->email) {
            $emailSent = (new EmailJsService())->send(config('services.emailjs.template_id_otp'), [
                'to_name' => $user->name,
                'to_email' => $user->email,
                'phone' => $user->phone,
                'otp_code' => $otp,
            ]);

            $message .= $emailSent
                ? " An email with the OTP has been sent to {$user->email}."
                : ' Could not send the OTP email. Check EmailJS configuration in .env.';
        } else {
            $message .= ' No email address is configured for this account.';
        }

        return redirect()->route('password.reset', ['phone' => $user->phone])
            ->with('success', $message);
    }

    public function showResetPassword(Request $request)
    {
        return view('auth.reset-password', ['phone' => $request->query('phone')]);
    }

    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'digits:10'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'min:6', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', 'confirmed'],
        ], [
            'password.regex' => 'Password must contain uppercase, lowercase, and number.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'No account was found for this phone number.'])->withInput();
        }

        if ($user->role !== 'patient') {
            return back()->withErrors([
                'phone' => ucfirst($user->role) . ' accounts cannot use forgot password. Please contact the admin desk.',
            ])->withInput();
        }

        $otpRecord = DB::table('password_otps')
            ->where('user_id', $user->id)
            ->where('phone', $user->phone)
            ->where('otp', $request->otp)
            ->whereNull('verified_at')
            ->where('expires_at', '>=', now())
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'The OTP is invalid or expired.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_otps')
            ->where('id', $otpRecord->id)
            ->update(['verified_at' => now(), 'updated_at' => now()]);

        return redirect()->route('login')->with('success', 'Password reset successfully. Please login with your new password.');
    }

    // Handle Login
    public function login(Request $request)
    {
        $request->validate([
            'phone'    => ['required','digits:10'],
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('phone', 'password'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'phone' => 'This account has been deactivated. Please contact the admin desk.',
                ]);
            }

            if ($user->role === 'doctor') {
                $doctor = \App\Models\Doctor::where('user_id', $user->id)->with('department')->first();
                if ($doctor && !$doctor->department?->is_active) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->withErrors([
                        'phone' => 'Your department is currently inactive. Please contact the admin desk.',
                    ]);
                }
            }

            $defaultRoute = match($user->role) {
                'admin'  => route('admin.dashboard'),
                'doctor' => route('doctor.dashboard'),
                default  => route('patient.dashboard'),
            };

            return redirect()->intended($defaultRoute);
        }

        return back()->withErrors([
            'phone' => 'Invalid phone number or password.',
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
