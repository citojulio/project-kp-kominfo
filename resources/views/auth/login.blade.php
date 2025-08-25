<x-guest-layout>
    <div class="flex min-h-screen bg-gray-50">

        {{-- Left Section --}}
        <div
            class="hidden lg:flex w-1/2 text-white items-center justify-center p-10 relative overflow-hidden"
            style="
        background: linear-gradient(-45deg, #4c1d95, #7c3aed, #db2777, #2563eb, #f59e0b);
        background-size: 600% 600%;
        animation: gradientBG 6s ease infinite;
        clip-path: polygon(0 0, 100% 0, 90% 100%, 0% 100%);
    ">
            {{-- Floating Circles Animation --}}
            <div class="absolute -top-20 -left-20 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
            <div class="absolute -bottom-32 -right-20 w-72 h-72 bg-pink-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000"></div>
            <div class="absolute top-1/3 right-1/4 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-4000"></div>

            {{-- Text Content --}}
            <div class="max-w-md relative z-10 text-left">
                {{-- Logo Pemerintah --}}
                <!-- <div class="flex justify-center mb-6">
                    <img src="{{ asset('assets/logo-kominfo.png') }}" alt="Logo Kominfo" class="h-16">
                </div> -->

                <h1 class="text-4xl font-extrabold mb-4 leading-tight">
                    <span class="text-white">SmartAssetAlert</span>
                </h1>
                <p class="text-sm leading-relaxed opacity-90">
                    Platform resmi <span class="font-semibold">Pemerintah</span> untuk pengingat aset melalui WhatsApp.
                    Dengan sistem ini, pengelolaan aset menjadi lebih <span class="font-semibold">efektif, efisien, dan transparan</span>.
                </p>

                <p class="mt-10 text-sm opacity-70">© 2025 Pemerintah Republik Indonesia. All rights reserved.</p>
            </div>
        </div>

        <style>
            @keyframes gradientBG {
                0% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }

                100% {
                    background-position: 0% 50%;
                }
            }

            @keyframes blob {

                0%,
                100% {
                    transform: translate(0px, 0px) scale(1);
                }

                33% {
                    transform: translate(40px, -60px) scale(1.2);
                }

                66% {
                    transform: translate(-30px, 30px) scale(0.8);
                }
            }

            .animate-blob {
                animation: blob 10s infinite;
            }

            .animation-delay-2000 {
                animation-delay: 2s;
            }

            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>


        {{-- Right Section (Form Login) --}}
        <!-- <div class="flex w-full lg:w-1/2 items-center justify-center p-10">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 transform transition duration-500 hover:scale-[1.02] animate-fadeInUp">
        
        {{-- Logo di Form Login (opsional) --}}
        <div class="flex justify-center mb-6">
            <img src="{{ asset('assets/logo-kominfo.png') }}" alt="Logo Kominfo" class="h-16">
        </div>

        <h2 class="text-xl font-bold text-gray-800 text-center mb-6">Diskominfo Jatim</h2>

        {{-- Status --}}
        @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600 animate-fadeIn">
            {{ session('status') }}
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div class="animate-fadeInUp delay-200">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus
                    class="block mt-1 w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 transition" />
            </div>

            {{-- Password --}}
            <div class="animate-fadeInUp delay-300">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" type="password" name="password" required
                    class="block mt-1 w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 transition" />
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col gap-3 mt-6 animate-fadeInUp delay-500">
                <x-button
                    class="w-full justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-purple-700 hover:opacity-90 transform hover:scale-[1.02] transition duration-300 shadow-lg">
                    {{ __('Login Now') }}
                </x-button>
            </div>
        </form>
    </div> -->

        <div class="flex w-full lg:w-1/2 items-center justify-center p-10">
            <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 transform transition duration-500 hover:scale-[1.02]">
                <div class="flex justify-center mb-6">
                    <img src="{{ asset('assets/logo-kominfo.png') }}" alt="Logo Kominfo" class="h-16">
                </div>

                <h2 class="text-xl font-bold text-gray-800 text-center mb-6">Diskominfo Jatim</h2>

                {{-- Status --}}
                @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 animate-fadeIn">
                    {{ session('status') }}
                </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="animate-fadeInUp delay-200">
                        <x-label for="email" value="{{ __('Email') }}" />
                        <x-input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="block mt-1 w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 transition" />
                    </div>

                    {{-- Password --}}
                    <div class="animate-fadeInUp delay-300">
                        <x-label for="password" value="{{ __('Password') }}" />
                        <x-input id="password" type="password" name="password" required
                            class="block mt-1 w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 transition" />
                    </div>

                    {{-- Buttons --}}
                    <div class="flex flex-col gap-3 mt-6 animate-fadeInUp delay-500">
                        <x-button
                            class="w-full justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-purple-700 hover:opacity-90 transform hover:scale-[1.02] transition duration-300 shadow-lg">
                            {{ __('Login Now') }}
                        </x-button>
                    </div>
                </form>

            </div>
        </div>

    </div>


    {{-- Extra CSS Animations --}}
    <style>
        /* Gradient Background */
        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Floating Blob */
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 8s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        /* Fade In Up */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out both;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .delay-400 {
            animation-delay: 0.4s;
        }

        .delay-500 {
            animation-delay: 0.5s;
        }
    </style>
</x-guest-layout>