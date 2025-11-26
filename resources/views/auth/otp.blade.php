<x-guest-layout>
    <div class="flex min-h-screen items-center justify-center bg-gray-100">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-10">

            {{-- Logo --}}
            <div class="flex justify-center mb-6">
                <img src="{{ asset('assets/logo-kominfo.png') }}" alt="Logo Kominfo" class="h-16 w-auto">
            </div>

            {{-- Header --}}
            <div class="text-center mb-8">
                <h2 class="text-2xl font-extrabold text-gray-800">Verifikasi OTP</h2>
                <p class="text-gray-500 mt-2 text-sm">Masukkan kode OTP yang dikirim ke WhatsApp kamu.</p>
            </div>

            {{-- Status --}}
            @if(session('status'))
                <div class="mb-4 text-green-700 bg-green-100 border border-green-300 rounded-lg p-3 text-sm animate-fadeIn">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Error --}}
            @if($errors->any())
                <div class="mb-4 text-red-700 bg-red-100 border border-red-300 rounded-lg p-3 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>
                                @if($error === 'The otp code field is required.')
                                    Kode OTP wajib diisi.
                                @elseif($error === 'The otp code must be 6 digits.')
                                    Kode OTP harus terdiri dari 6 angka.
                                @elseif($error === 'Kode OTP salah atau sudah kadaluarsa.')
                                    Kode OTP salah atau sudah kedaluwarsa.
                                @else
                                    {{ $error }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- OTP Form --}}
            <form method="POST" action="{{ route('otp.verify') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="otp_code" class="block text-sm font-medium text-gray-700 mb-2">Kode OTP</label>
                    <input id="otp_code" name="otp_code" type="text" maxlength="6" required
                        class="block w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                        placeholder="XXXXXX">
                </div>

                <button type="submit"
                    class="w-full py-3 text-white font-semibold rounded-xl bg-gradient-to-r from-indigo-600 to-purple-700 hover:opacity-90 hover:scale-[1.02] transition duration-300 shadow-lg">
                    Verifikasi OTP
                </button>
            </form>

            {{-- Resend OTP --}}
            <div class="mt-6 text-center">
                <form method="POST" action="{{ route('otp.resend') }}">
                    @csrf
                    <button type="submit" class="text-sm text-indigo-600 hover:underline">
                        Kirim ulang kode OTP
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Animasi fade in --}}
    <style>
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</x-guest-layout>
