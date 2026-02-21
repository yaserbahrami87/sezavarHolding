@component('master.index')

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden px-4 pt-5 pb-5 ">

        <!-- Background Glow -->
        <div class="absolute w-96 h-96 bg-blue-600 opacity-20 blur-3xl rounded-full top-[-120px] left-[-120px]"></div>
        <div class="absolute w-96 h-96 bg-indigo-600 opacity-20 blur-3xl rounded-full bottom-[-120px] right-[-120px]"></div>

        <div class="relative w-full max-w-md p-8 bg-white/10 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20">

            <!-- Title -->
            <div class="text-center mb-10">
                <h2 class="text-3xl font-extrabold text-white tracking-tight">
                    ورود به حساب کاربری
                </h2>
                <p class="text-gray-300 mt-3 text-sm">
                    لطفاً اطلاعات خود را وارد کنید
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Mobile -->
                <div>
                    <label class="block text-sm text-gray-300 mb-2">شماره موبایل:</label>
                    <input id="email"
                           type="text"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                           placeholder="09xxxxxxxxx">
                    @error('email')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm text-gray-300 mb-2">رمز عبور:</label>
                    <div class="relative">
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                               placeholder="••••••••">
                        <button type="button"
                                onclick="togglePassword()"
                                class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-white transition">
                            👁
                        </button>
                    </div>
                    @error('password')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-300 cursor-pointer">
                        <input type="checkbox" name="remember"
                               class="rounded border-gray-400 bg-transparent text-blue-600 focus:ring-blue-500">
                        مرا به خاطر بسپار
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-blue-400 hover:text-blue-300 transition">
                            فراموشی رمز؟
                        </a>
                    @endif
                </div>

                <!-- Login Button -->
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold hover:scale-[1.02] hover:shadow-xl active:scale-[0.99] transition duration-300">
                    ورود به سیستم
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center my-8">
                <div class="flex-grow h-px bg-white/20"></div>
                <span class="px-4 text-gray-400 text-sm">یا</span>
                <div class="flex-grow h-px bg-white/20"></div>
            </div>

            <!-- Register Link -->
            @if (Route::has('register'))
                <div class="text-center">
                    <p class="text-gray-300 text-sm mb-3">
                        حساب کاربری ندارید؟
                    </p>
                    <a href="{{ route('register') }}"
                       class="inline-block w-full py-3 rounded-xl border border-white/30 text-white font-semibold hover:bg-white/10 transition duration-300">
                        ایجاد حساب جدید
                    </a>
                </div>
            @endif

            <!-- Footer -->
            <div class="text-center mt-8 text-gray-400 text-xs">
                © {{ date('Y') }} تمامی حقوق محفوظ است
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>

@endcomponent
