<?php
namespace App\Http\Controllers;

use App\Models\PasswordReset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('login.email');
    }

    public function sendResetToken(Request $request)
    {
        // Validate the request
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Generate a token
        $token = Str::random(60);

        // Save the token in the database
        PasswordReset::updateOrCreate(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        // Send the email with the token
        try {
            Mail::send('login.reset_email', ['token' => $token], function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Reset Password');
            });

            return redirect()->back()->with('message', 'Email konfirmasi reset kata sandi telah dikirimkan! Klik tautan pada email!');
        } catch (\Exception $e) {
            \Log::error('Mail sending failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengirimkan email reset kata sandi! Ulangi percobaan!');
        }
    }

    public function showResetForm($token)
    {
        return view('login.reset', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string',
        ]);

        // Cek token
        $passwordReset = PasswordReset::where('token', $request->token)->where('email', $request->email)->first();
        if (!$passwordReset) {
            return back()->withErrors(['token' => 'Token tidak valid!']);
        }

        // Reset password user
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Tidak ada pengguna dengan email tersebut! Ulangi Percobaan!']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus token reset password
        PasswordReset::where('email', $request->email)->delete();

        return redirect('/login')->with('message', 'Kata sandi berhasil diperbarui. Silakan login kembali!.');
    }
}
