<x-layouts.auth>
    {{-- Import Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes gentlePulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.95; }
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes typing {
            0% { width: 20%; }
            50% { width: 80%; }
            100% { width: 20%; }
        }
        @keyframes dotBounce {
            0%, 80%, 100% { transform: scale(0); opacity: 0.5; }
            40% { transform: scale(1); opacity: 1; }
        }
        @keyframes lockShake {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }
        @keyframes checkGrow {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(228, 199, 255, 0.3); }
            50% { box-shadow: 0 0 40px rgba(228, 199, 255, 0.6), 0 0 60px rgba(228, 199, 255, 0.3); }
        }
        
        .animate-float {
            animation: float 5s ease-in-out infinite;
        }
        .animate-float-delayed {
            animation: float 5s ease-in-out 1.5s infinite;
        }
        .animate-float-delayed-2 {
            animation: float 5s ease-in-out 3s infinite;
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .animate-slideInRight {
            animation: slideInRight 1s ease-out forwards;
        }
        .animate-gentlePulse {
            animation: gentlePulse 3s ease-in-out infinite;
        }
        .animate-spin-slow {
            animation: spin 20s linear infinite;
        }
        .animate-typing {
            animation: typing 3s ease-in-out infinite;
        }
        .animate-dotBounce {
            animation: dotBounce 1.4s ease-in-out infinite;
        }
        .animate-lockShake {
            animation: lockShake 3s ease-in-out infinite;
        }
        .animate-checkGrow {
            animation: checkGrow 2s ease-out infinite;
        }
        .animate-glow {
            animation: glow 3s ease-in-out infinite;
        }
        
        .custom-purple {
            background-color: #E4C7FF;
        }
        .custom-purple-light {
            background-color: #F3E5FF;
        }
        .custom-purple-dark {
            background-color: #D4B5F0;
        }
        
        /* Login button with better contrast */
        .login-button {
            background-color: #D4B5F0;
            color: white;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.05em;
            padding: 0.875rem;
            border-radius: 1rem;
            width: 100%;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }
        .login-button:hover {
            background-color: #C4A5E0;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(212, 181, 240, 0.5);
        }
        .login-button:active {
            background-color: #B495D0;
            transform: translateY(0px);
            box-shadow: 0 5px 15px -5px rgba(212, 181, 240, 0.3);
        }
        
        /* Password toggle button */
        .password-toggle {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .password-toggle:hover {
            color: #D4B5F0;
        }
    </style>

    <div class="w-full max-w-7xl bg-white rounded-[3rem] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 animate-fadeInUp">

        {{-- LEFT : LOGIN FORM --}}
        <div class="p-12 md:p-16 flex flex-col justify-center bg-white">

            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Login
            </h1>
            <p class="text-sm text-gray-500 mb-10">
                Masuk ke sistem aspirasi Siswa
            </p>

            <x-auth-session-status class="mb-6" :status="session('status')" />

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div class="transition-all duration-300 hover:transform hover:scale-[1.01]">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="contoh@email.com"
                        class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-200 focus:border-[#E4C7FF] focus:outline-none transition-all duration-300 text-sm"
                    />
                    @error('email')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="transition-all duration-300 hover:transform hover:scale-[1.01]">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="Masukkan password Anda"
                            class="w-full px-4 py-2.5 pr-12 rounded-xl border-2 border-gray-200 focus:border-[#E4C7FF] focus:outline-none transition-all duration-300 text-sm"
                        />
                        <button
                            type="button"
                            onclick="togglePassword()"
                            class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 focus:outline-none"
                        >
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    @if (Route::has('password.request'))
                        <div class="text-right mt-2">
                            <a
                                href="{{ route('password.request') }}"
                                class="text-xs hover:underline transition-all duration-300"
                                style="color: #D4B5F0;"
                            >
                                Lupa password?
                            </a>
                        </div>
                    @endif
                </div>

                <div class="flex items-center">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        {{ old('remember') ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 text-[#D4B5F0] focus:ring-[#D4B5F0]"
                    />
                    <label for="remember" class="ml-2 text-sm text-gray-700">
                        Ingat saya
                    </label>
                </div>

                <div>
                    <button type="submit" class="login-button">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        {{-- RIGHT : CLEAN & ORGANIZED LOGIN ILLUSTRATION --}}
        <div class="hidden md:flex items-center justify-center custom-purple-light p-16 relative overflow-hidden">
            
            {{-- Subtle background circles --}}
            <div class="absolute top-20 right-20 w-24 h-24 custom-purple rounded-full opacity-20 animate-gentlePulse"></div>
            <div class="absolute bottom-20 left-20 w-32 h-32 custom-purple-light rounded-full opacity-30 animate-gentlePulse" style="animation-delay: 1s;"></div>
            
            {{-- Main centered container --}}
            <div class="relative z-10 w-full max-w-md flex flex-col items-center animate-slideInRight">
                
                {{-- TOP SECTION: Email Input Representation --}}
                <div class="w-full mb-8 animate-float">
                    <div class="bg-white rounded-2xl shadow-xl p-6 border-2 border-purple-100">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 custom-purple rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 mb-1">EMAIL</p>
                                <div class="h-3 bg-gray-100 rounded-full w-3/4 relative overflow-hidden">
                                    <div class="absolute h-full custom-purple-light animate-typing"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- MIDDLE SECTION: Password Input with Lock --}}
                <div class="w-full mb-8 animate-float-delayed">
                    <div class="bg-white rounded-2xl shadow-xl p-6 border-2 border-purple-100">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 custom-purple-dark rounded-xl flex items-center justify-center flex-shrink-0 animate-lockShake">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 mb-2">PASSWORD</p>
                                <div class="flex gap-2">
                                    <div class="w-2.5 h-2.5 bg-gray-300 rounded-full animate-dotBounce"></div>
                                    <div class="w-2.5 h-2.5 bg-gray-300 rounded-full animate-dotBounce" style="animation-delay: 0.2s;"></div>
                                    <div class="w-2.5 h-2.5 bg-gray-300 rounded-full animate-dotBounce" style="animation-delay: 0.4s;"></div>
                                    <div class="w-2.5 h-2.5 bg-gray-300 rounded-full animate-dotBounce" style="animation-delay: 0.6s;"></div>
                                    <div class="w-2.5 h-2.5 bg-gray-300 rounded-full animate-dotBounce" style="animation-delay: 0.8s;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- BOTTOM SECTION: Security Shield with Success --}}
                <div class="relative animate-float-delayed-2">
                    <div class="w-40 h-44 custom-purple rounded-[2rem] shadow-2xl flex items-center justify-center animate-glow">
                        {{-- Shield --}}
                        <svg class="w-28 h-28 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944z" clip-rule="evenodd"/>
                        </svg>
                        
                        {{-- Success Checkmark --}}
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center animate-checkGrow">
                                <svg class="w-10 h-10 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Badge --}}
                    <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 bg-white px-4 py-1.5 rounded-full shadow-lg border-2 custom-purple">
                        <span class="text-xs font-bold" style="color: #D4B5F0;">SECURE</span>
                    </div>
                </div>
                
                {{-- User Avatar (Small, bottom left) --}}
                <div class="absolute bottom-8 left-8 w-16 h-16 bg-white rounded-full shadow-lg flex items-center justify-center border-2 custom-purple-light animate-gentlePulse">
                    <svg class="w-9 h-9" style="color: #E4C7FF;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                
                {{-- Login Arrow (Small, bottom right) --}}
                <div class="absolute bottom-8 right-8 w-16 h-16 custom-purple-light rounded-full shadow-lg flex items-center justify-center animate-gentlePulse" style="animation-delay: 0.5s;">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
        }
    </script>
</x-layouts.auth>