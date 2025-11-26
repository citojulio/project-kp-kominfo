<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpLoginController extends Controller
{
    /**
     * 🔹 Tampilkan form OTP
     */
    public function showForm()
    {
        return view('auth.otp');
    }

    /**
     * 🔹 Verifikasi OTP
     */
    public function verify(Request $request)
    {
        // Validasi input dengan pesan custom Bahasa Indonesia
        $request->validate([
            'otp_code' => 'required|digits:6',
        ], [
            'otp_code.required' => 'Kode OTP wajib diisi.',
            'otp_code.digits'   => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        // Ambil ID user sementara dari session
        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors('User tidak ditemukan di sesi. Silakan login ulang.');
        }

        $user = \App\Models\User::find($userId);
        if (!$user) {
            return redirect()->route('login')->withErrors('User tidak ditemukan. Silakan login ulang.');
        }

        // Cek OTP valid dan belum expired
        $otp = $user->otps()
            ->where('code', $request->otp_code)
            ->where('expires_at', '>=', now())
            ->latest()
            ->first();

        if (!$otp) {
            return back()->withErrors(['otp_code' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        // Tandai user verified
        $user->update(['is_verified' => true]);

        // Login user
        Auth::login($user);

        // Hapus session sementara
        session()->forget('otp_user_id');

        return redirect()->route('dashboard')->with('status', 'Login berhasil!');
    }

    /**
     * 🔹 Kirim ulang OTP
     */
    public function resend(Request $request)
    {
        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors('User tidak ditemukan di sesi. Silakan login ulang.');
        }

        $user = \App\Models\User::find($userId);
        if (!$user) {
            return redirect()->route('login')->withErrors('User tidak ditemukan. Silakan login ulang.');
        }

        // Generate OTP baru
        $code = rand(100000, 999999);
        $user->otps()->create([
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
        ]);

        // Kirim OTP via WhatsApp
        if ($user->phone_number) {
            try {
                $number = $user->phone_number;
                if (str_starts_with($number, '0')) {
                    $number = '62' . substr($number, 1);
                }

                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'Accept' => 'application/json',
                ])->post('http://localhost:3000/send-message', [
                    'number'  => $number,
                    'message' => "Hai {$user->name}, kode OTP login kamu adalah: *{$code}*.\nBerlaku selama 5 menit. 🔐",
                ]);

                \Illuminate\Support\Facades\Log::info('OTP DEBUG Response Node.js', [
                    'body'   => $response->body(),
                    'status' => $response->status(),
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('❌ Gagal kirim OTP via WhatsApp: ' . $e->getMessage());
            }
        }

        return redirect()->route('otp.form')->with('status', 'Kode OTP baru telah dikirim ke WhatsApp kamu.');
    }
}
