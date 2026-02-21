@component('master.index')

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden px-4">

        <!-- Background Glow -->
        <div class="absolute w-96 h-96 bg-blue-600 opacity-20 blur-3xl rounded-full top-[-120px] left-[-120px]"></div>
        <div class="absolute w-96 h-96 bg-indigo-600 opacity-20 blur-3xl rounded-full bottom-[-120px] right-[-120px]"></div>

        <div class="relative w-full max-w-md p-8 bg-white/10 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20">

            <!-- Title -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-white tracking-tight">
                    بازیابی رمز عبور
                </h2>
                <p class="text-gray-300 mt-3 text-sm leading-relaxed">
                    ایمیل خود را وارد کنید تا لینک تنظیم رمز جدید برای شما ارسال شود.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status
                class="mb-6 text-green-400 text-sm text-center"
                :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email"
                                   value="ایمیل"
                                   class="block text-sm text-gray-300 mb-2" />

                    <x-text-input id="email"
                                  class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                                  type="email"
                                  name="email"
                                  :value="old('email')"
                                  required
                                  autofocus
                                  placeholder="example@email.com" />

                    <x-input-error :messages="$errors->get('email')"
                                   class="mt-2 text-red-400 text-xs" />
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <x-primary-button
                        class="w-full justify-center py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold hover:scale-[1.02] hover:shadow-xl active:scale-[0.99] transition duration-300 border-0">
                        ارسال لینک بازیابی
                    </x-primary-button>
                </div>

                <!-- Back to Login -->
                <div class="text-center mt-6">
                    <a href="{{ route('login') }}"
                       class="text-sm text-blue-400 hover:text-blue-300 transition">
                        بازگشت به صفحه ورود
                    </a>
                </div>

            </form>

            <!-- Footer -->
            <div class="text-center mt-8 text-gray-400 text-xs">
                © {{ date('Y') }} تمامی حقوق محفوظ است
            </div>

        </div>
    </div>

@endcomponent
