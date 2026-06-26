<x-guest-layout>
    <div class="w-full max-w-md">
        <div class=" p-8">
            <!-- Logo Section -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center mx-auto w-48 h-24">
                    <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo"
                        class="w-full h-full object-contain drop-shadow-sm">
                </div>
                <h1 class="text-2xl font-extrabold tracking-wide text-gray-900 leading-tight">
                    <span class="text-lg font-semibold text-gray-600 uppercase tracking-widest">
                        Admin
                    </span>
                </h1>
                <p class="text-gray-600 mt-2">Sign in to your account</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Username/Email Field -->
                <div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <input type="text" id="login" name="login" value="{{ old('login') }}"
                            placeholder="Enter your username or email"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                            required autofocus autocomplete="username">
                    </div>
                    <x-input-error :messages="$errors->get('login')" class="mt-2" />
                </div>

                <!-- Password Field -->
                <div x-data="{ show: false }">
                    <div class="relative">
                        <!-- Lock Icon -->
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8">
                                </path>
                            </svg>
                        </div>

                        <input :type="show ? 'text' : 'password'" id="password" name="password"
                            placeholder="Enter your password"
                            class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                            required autocomplete="current-password">

                        <!-- Toggle Button -->
                        <button type="button" @click="show = !show"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-indigo-500 transition-colors">

                            <!-- Eye -->
                            <svg x-show="!show" x-cloak class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>

                            <!-- Eye Slash -->
                            <svg x-show="show" x-cloak class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 3l18 18M10.585 10.586A2 2 0 0113.414 13.414M9.88 5.09A9.953 9.953 0 0112 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639a10.007 10.007 0 01-4.306 5.357M6.228 6.228A9.956 9.956 0 002.037 11.68a1.012 1.012 0 000 .639C3.423 16.49 7.36 19.5 12 19.5a9.95 9.95 0 004.772-1.228" />
                            </svg>
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember_me" name="remember"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                            {{ __('Remember me') }}
                        </label>
                    </div>

                </div>

                {!! NoCaptcha::display() !!}
                @error('g-recaptcha-response')
                    <p class="text-red-600 text-sm mt-2">{{ __('Please verify the reCAPTCHA') }}</p>
                @enderror

                <!-- Login Button -->
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-200 font-medium">
                    {{ __('Sign In') }}
                </button>
            </form>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-500">
                    © 2026 Bardibas Resort Pvt. Ltd. Admin Panel. All rights reserved.
                </p>
            </div>
            <footer class="text-center mt-4 flex justify-center">
                <p class="text-xs text-gray-500 flex items-center gap-1.5">
                    Developed by
                    <a href="https://www.archiesoft.com.np/" target="_blank"
                        class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-800 transition-colors font-medium">
                        <img src="{{ asset('assets/logo/company-logo.png') }}" alt="Digisoft Logo"
                            class="w-5 h-5 rounded-full object-contain shadow-sm bg-white">
                        ArchieSoft Technology
                    </a>
                </p>
            </footer>
        </div>
    </div>
    {!! NoCaptcha::renderJs() !!}

</x-guest-layout>
