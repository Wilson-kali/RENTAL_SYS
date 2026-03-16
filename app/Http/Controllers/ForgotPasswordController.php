<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\PasswordResetOTP;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('users.forgot_password');
    }

    public function sendOTP(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with(['error' => 'Email not found']);
        }

        $otp = rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(10);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['otp' => $otp, 'expires_at' => $expiresAt, 'updated_at' => now()]
        );

        Mail::to($request->email)->send(new PasswordResetOTP($otp, $user->name ?? $user->fname));

        session(['reset_email' => $request->email]);
        return redirect()->route('verify.otp.form')->with(['success' => 'OTP sent to your email']);
    }

    public function showVerifyForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('forgot.password')->with(['error' => 'Session expired. Please try again.']);
        }
        return view('users.verify_otp');
    }

    public function verifyOTP(Request $request)
    {
        $email = session('reset_email');
        if (!$email) {
            return redirect()->route('forgot.password')->with(['error' => 'Session expired. Please try again.']);
        }

        $request->validate(['otp' => 'required|digits:6']);

        $reset = DB::table('password_resets')
            ->where('email', $email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$reset) {
            return back()->with(['error' => 'Invalid or expired OTP']);
        }

        session(['otp_verified' => true]);
        return redirect()->route('reset.password.form')->with(['success' => 'OTP verified successfully']);
    }

    public function showResetForm()
    {
        if (!session('otp_verified') || !session('reset_email')) {
            return redirect()->route('forgot.password')->with(['error' => 'Unauthorized access. Please start over.']);
        }
        return view('users.reset_password');
    }

    public function resetPassword(Request $request)
    {
        $email = session('reset_email');
        if (!session('otp_verified') || !$email) {
            return redirect()->route('forgot.password')->with(['error' => 'Unauthorized access. Please start over.']);
        }

        $request->validate(['password' => 'required|min:6|confirmed']);

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('forgot.password')->with(['error' => 'User not found']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        DB::table('password_resets')->where('email', $email)->delete();
        
        session()->forget(['reset_email', 'otp_verified']);
        return redirect('/')->with(['success' => 'Password reset successfully']);
    }
}