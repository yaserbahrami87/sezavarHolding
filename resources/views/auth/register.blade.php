@component('master.index')

        <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden px-4 pt-5 pb-5">

            <!-- Background Glow -->
            <div class="absolute w-96 h-96 bg-blue-600 opacity-20 blur-3xl rounded-full top-[-120px] left-[-120px]"></div>
            <div class="absolute w-96 h-96 bg-indigo-600 opacity-20 blur-3xl rounded-full bottom-[-120px] right-[-120px]"></div>

            <div class="relative w-full max-w-md p-8 bg-white/10 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20">

                <!-- Title -->
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">
                        ایجاد حساب کاربری
                    </h2>
                    <p class="text-gray-300 mt-3 text-sm">
                        اطلاعات خود را برای ثبت‌نام وارد کنید
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- Fname -->
                    <div>
                        <x-input-label for="fname" value="نام:"
                                       class="block text-sm text-white mb-2" />

                        <x-text-input id="fname"
                                      class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                                      type="text"
                                      name="fname"
                                      :value="old('fname')"
                                      required autofocus autocomplete="name"
                                      placeholder="مثلاً یاسر " />

                        <x-input-error :messages="$errors->get('name')"
                                       class="mt-2 text-red-400 text-xs" />
                    </div>

                    <!-- Fname -->
                    <div>
                        <x-input-label for="lname" value=" نام خانوادگی:"
                                       class="block text-sm text-white mb-2" />

                        <x-text-input id="lname"
                                      class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                                      type="text"
                                      name="lname"
                                      :value="old('lname')"
                                      required autofocus autocomplete="name"
                                      placeholder="مثلاً  بهرامی" />

                        <x-input-error :messages="$errors->get('name')"
                                       class="mt-2 text-red-400 text-xs" />
                    </div>

                    <div>
                        <x-input-label for="mobile" value="تلفن همراه:"
                                       class="block text-sm text-white mb-2" />

                        <x-text-input id="mobile"
                                      class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                                      type="text"
                                      name="mobile"
                                      :value="old('mobile')"
                                      required autofocus autocomplete="mobile"
                                      placeholder="مثلا 09376578529" />

                        <x-input-error :messages="$errors->get('name')"
                                       class="mt-2 text-red-400 text-xs" />
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" value="ایمیل:"
                                       class="block text-sm text-white mb-2" />

                        <x-text-input id="email"
                                      class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                                      type="email"
                                      name="email"
                                      :value="old('email')"
                                      required autocomplete="username"
                                      placeholder="example@email.com" />

                        <x-input-error :messages="$errors->get('email')"
                                       class="mt-2 text-red-400 text-xs" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" value="رمز عبور:"
                                       class="block text-sm text-white mb-2" />

                        <x-text-input id="password"
                                      class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                                      type="password"
                                      name="password"
                                      required autocomplete="new-password"
                                      placeholder="••••••••" />

                        <x-input-error :messages="$errors->get('password')"
                                       class="mt-2 text-red-400 text-xs" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" value="تکرار رمز عبور:"
                                       class="block text-sm text-white mb-2" />

                        <x-text-input id="password_confirmation"
                                      class="w-full px-4 py-3 rounded-xl bg-white/20 text-white placeholder-gray-400 border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200"
                                      type="password"
                                      name="password_confirmation"
                                      required autocomplete="new-password"
                                      placeholder="••••••••" />

                        <x-input-error :messages="$errors->get('password_confirmation')"
                                       class="mt-2 text-red-400 text-xs" />
                    </div>

                    <!-- Register Button -->
                    <div class="pt-2">
                        <x-primary-button
                            class="w-full justify-center py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold hover:scale-[1.02] hover:shadow-xl active:scale-[0.99] transition duration-300 border-0">
                            ثبت‌نام
                        </x-primary-button>
                    </div>

                    <!-- Login Link -->
                    <div class="flex items-center justify-center mt-6 text-sm">
                        <span class="text-gray-300">قبلاً ثبت‌نام کرده‌اید؟</span>
                        <a href="{{ route('login') }}"
                           class="ms-2 text-blue-400 hover:text-blue-300 transition">
                            ورود به حساب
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
