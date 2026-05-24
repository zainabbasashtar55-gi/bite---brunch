<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\AdminOtpMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class AuthController extends Controller
{
    // ============== USER AUTH ==============

    public function showRegister() {
        return view('pages.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully. Please log in.');
    }

    public function showLogin() {
        return view('pages.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('menus.index');
            }
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // ============== ADMIN OTP AUTH ==============

    public function showAdminLogin()
    {
        return view('admin.login');
    }

    /**
     * Step 1: Send OTP to admin email
     */
    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', 'admin')
                    ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No admin account found for this email.'])->withInput();
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // ✅ NORMAL ELOQUENT UPDATE (uses 'id' as primary key)
        $user->update([
            'otp_code' => Hash::make($otp),
            'otp_expires_at' => Carbon::now()->addMinutes(5),
            'otp_verified' => false,
        ]);

        // Send OTP email
        try {
            Mail::to($user->email)->send(new AdminOtpMail($otp, $user->name));
            
            Session::put('admin_email', $user->email);
            Session::put('admin_otp_requested', true);

            return redirect()->route('admin.otp.show')
                           ->with('success', 'OTP sent to ' . $this->maskEmail($user->email));

        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send OTP. ' . $e->getMessage()]);
        }
    }

    /**
     * Show OTP verification form
     */
 public function showOtpForm()
{
    if (!Session::has('admin_otp_requested')) {
        return redirect()->route('admin.login');
    }

    $email = Session::get('admin_email');
    $maskedEmail = $this->maskEmail($email);

    return view('admin.verify-otp', compact('email', 'maskedEmail'));
}

    /**
     * Step 2: Verify OTP and login
     */
    public function verifyAdminOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $email = Session::get('admin_email');

        if (!$email) {
            return redirect()->route('admin.login')
                           ->withErrors(['otp' => 'Session expired. Please login again.']);
        }

        $user = User::where('email', $email)
                    ->where('role', 'admin')
                    ->first();

        if (!$user) {
            return redirect()->route('admin.login')
                           ->withErrors(['otp' => 'Admin account not found.']);
        }

        // Check OTP expiry
        if (!$user->otp_expires_at || Carbon::now()->gt($user->otp_expires_at)) {
            return redirect()->route('admin.otp.show')
                           ->withErrors(['otp' => 'OTP expired. Please request a new one.']);
        }

        // Verify OTP
        if (!Hash::check($request->otp, $user->otp_code)) {
            return redirect()->route('admin.otp.show')
                           ->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }

        // ✅ NORMAL ELOQUENT UPDATE
        $user->update([
            'otp_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        // Clear session
        Session::forget(['admin_email', 'admin_otp_requested']);

        // Login admin
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
                       ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    /**
     * Resend OTP
     */
    public function resendAdminOtp()
    {
        $email = Session::get('admin_email');

        if (!$email) {
            return redirect()->route('admin.login');
        }

        $user = User::where('email', $email)
                    ->where('role', 'admin')
                    ->first();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        // Rate limit
        if ($user->otp_expires_at && Carbon::now()->lt($user->otp_expires_at->subMinutes(4))) {
            return redirect()->route('admin.otp.show')
                           ->with('info', 'Please wait before requesting a new OTP.');
        }

        // Generate new OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // ✅ NORMAL ELOQUENT UPDATE
        $user->update([
            'otp_code' => Hash::make($otp),
            'otp_expires_at' => Carbon::now()->addMinutes(5),
            'otp_verified' => false,
        ]);

        try {
            Mail::to($user->email)->send(new AdminOtpMail($otp, $user->name));
            return redirect()->route('admin.otp.show')
                           ->with('success', 'New OTP sent to ' . $this->maskEmail($user->email));
        } catch (\Exception $e) {
            return redirect()->route('admin.otp.show')
                           ->withErrors(['otp' => 'Failed to resend OTP.']);
        }
    }

    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('admin.login')
                           ->withErrors(['email' => 'Unauthorized access.']);
        }

        return view('admin.dashboard', compact('user'));
    }

    /**
     * Admin Logout
     */
    public function adminLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    /**
     * Helper: Mask email
     */
    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1];
        
        $maskedName = substr($name, 0, 2) . str_repeat('*', max(strlen($name) - 4, 2)) . substr($name, -2);
        
        return $maskedName . '@' . $domain;
    }
}