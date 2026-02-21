<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>هولدینگ آهن و تجهیزات ساختمانی</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <style>
        *
        {
            font-family:'Vazir', sans-serif;
        }
    </style>
    @livewireStyles
</head>

<body class="bg-gray-50 text-gray-900">

<!-- 🔹 Top Live Prices Bar -->
<div class="bg-gray-900 text-gray-100 text-sm">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center px-4 py-2 gap-4">
        <div class="flex gap-4">
            <span>میلگرد: <strong class="text-orange-400">18,500</strong></span>
            <span>تیرآهن: <strong class="text-orange-400">21,200</strong></span>
            <span>ورق: <strong class="text-orange-400">24,000</strong></span>
        </div>
        <span class="text-xs text-gray-400">بروزرسانی: ۱۴:۳۲</span>
    </div>
</div>

<!-- 🔹 Header -->
<!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
<!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
<nav class="relative bg-gray-800">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
        <div class="relative flex h-16 items-center justify-between">
            <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                <!-- Mobile menu button-->
                <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-2 focus:-outline-offset-1 focus:outline-indigo-500">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
            <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                <div class="flex shrink-0 items-center">
                    <img src="/images/logo-small.jpg" alt="Your Company" class="h-8 w-auto" />
                </div>
                <div class="hidden sm:ml-6 sm:block">
                    <div class="flex space-x-4">
                        <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
                        <a href="#" aria-current="page" class="rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white">Dashboard</a>
                        <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Team</a>
                        <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Projects</a>
                        <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Calendar</a>
                    </div>
                </div>
            </div>
            <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0">
                <button type="button" class="relative rounded-full p-1 text-gray-400 focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
                    <span class="absolute -inset-1.5"></span>
                    <span class="sr-only">View notifications</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                        <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <!-- Profile dropdown -->
                <el-dropdown class="relative ml-3">
                    <button class="relative flex rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                        <span class="absolute -inset-1.5"></span>
                        <span class="sr-only">Open user menu</span>
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-8 rounded-full bg-gray-800 outline -outline-offset-1 outline-white/10" />
                    </button>

                    <el-menu anchor="bottom end" popover class="w-48 origin-top-right rounded-md bg-white py-1 shadow-lg outline outline-black/5 transition transition-discrete [--anchor-gap:--spacing(2)] data-closed:scale-95 data-closed:transform data-closed:opacity-0 data-enter:duration-100 data-enter:ease-out data-leave:duration-75 data-leave:ease-in">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 focus:bg-gray-100 focus:outline-hidden">Your profile</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 focus:bg-gray-100 focus:outline-hidden">Settings</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 focus:bg-gray-100 focus:outline-hidden">Sign out</a>
                    </el-menu>
                </el-dropdown>
            </div>
        </div>
    </div>

    <el-disclosure id="mobile-menu" hidden class="block sm:hidden">
        <div class="space-y-1 px-2 pt-2 pb-3">
            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
            <a href="#" aria-current="page" class="block rounded-md bg-gray-900 px-3 py-2 text-base font-medium text-white">Dashboard</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Team</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Projects</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Calendar</a>
        </div>
    </el-disclosure>
</nav>


<!-- 🔹 Hero -->
<section class="bg-gradient-to-l from-gray-900 to-gray-800 text-white" style="background-image: url('/images/banner.jpg');width:100%;height: 100%">
    <div class="max-w-7xl mx-auto px-4 py-20 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                هولدینگ تخصصی آهن‌آلات و تجهیزات ساختمانی
            </h1>
            <p class="mt-4 text-gray-300">
                مرجع قیمت‌های لحظه‌ای، تامین مستقیم و فروش سازمانی
            </p>
            <div class="mt-8 flex gap-4">
                <a href="#" class="bg-orange-500 px-6 py-3 rounded-lg font-bold">مشاهده قیمت‌ها</a>
                <a href="#" class="border px-6 py-3 rounded-lg">ثبت پیش‌فاکتور</a>
            </div>
        </div>
    </div>
</section>

<!-- 🔹 دسته‌بندی محصولات (Enhanced UI/UX) -->
<section class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-2xl font-extrabold mb-8">دسته‌بندی محصولات</h2>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center group">
            <div class="mx-auto mb-4 w-14 h-14 flex items-center justify-center rounded-full bg-[#20617c] group-hover:bg-[#20617c] transition">
                {{--                <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">--}}
                {{--                    <path d="M4 7h16M4 12h16M4 17h16"/>--}}
                {{--                </svg>--}}
                <img src="/images/Sazegar4.jpg" class="rounded-full" />
            </div>
            <h3 class="font-bold text-lg">میلگرد</h3>
            <p class="text-sm text-gray-500 mt-1">IPE، INP، H</p>
        </div>

        <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center group">
            <div class="mx-auto mb-4 w-14 h-14 flex items-center justify-center rounded-full bg-[#20617c] group-hover:bg-[#20617c] transition">
{{--                <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">--}}
{{--                    <path d="M4 7h16M4 12h16M4 17h16"/>--}}
{{--                </svg>--}}
                <img src="/images/Sazegar1.jpg" class="rounded-full" />
            </div>
            <h3 class="font-bold text-lg">ناودان</h3>
            <p class="text-sm text-gray-500 mt-1">IPE، INP، H</p>
        </div>

        <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center group">
            <div class="mx-auto mb-4 w-14 h-14 flex items-center justify-center rounded-full bg-[#20617c] group-hover:bg-[#20617c] transition">
                <img src="/images/Sazegar2.jpg" class="rounded-full" />
            </div>
            <h3 class="font-bold text-lg">تیرآهن</h3>
            <p class="text-sm text-gray-500 mt-1">سیاه، روغنی، گالوانیزه</p>
        </div>

        <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center group">
            <div class="mx-auto mb-4 w-14 h-14 flex items-center justify-center rounded-full bg-[#20617c] group-hover:bg-[#20617c] transition">
                <img src="/images/Sazegar3.jpg" class="rounded-full" />
            </div>
            <h3 class="font-bold text-lg">مانیسمان</h3>
            <p class="text-sm text-gray-500 mt-1">اتصالات و ملزومات</p>
        </div>

        <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center group">
            <div class="mx-auto mb-4 w-14 h-14 flex items-center justify-center rounded-full bg-[#20617c] group-hover:bg-[#20617c] transition">
                <img src="/images/Sazegar5.jpg" class="rounded-full" />
            </div>
            <h3 class="font-bold text-lg">نبشی</h3>
            <p class="text-sm text-gray-500 mt-1">اتصالات و ملزومات</p>
        </div>

    </div>
</section>


<!-- 🔹 Live Price Board (Enhanced UI) -->
<section class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-extrabold mb-6 text-left">Now the Price ,Own the Market </h2>

    <div class="grid md:grid-cols-4 gap-6">

        <!-- 🔼 افزایشی -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition relative overflow-hidden">
            <div class="absolute right-0 top-0 h-full w-1 bg-green-500"></div>
            <div class="p-5">
                <p class="text-sm text-gray-500">میلگرد 14</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">18,500</p>
                <div class="flex items-center gap-2 mt-2 text-green-600 text-sm font-medium">
                    <span>▲</span>
                    <span>افزایش 1.2٪</span>
                </div>
            </div>
        </div>

        <!-- 🔽 کاهشی -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition relative overflow-hidden">
            <div class="absolute right-0 top-0 h-full w-1 bg-red-500"></div>
            <div class="p-5">
                <p class="text-sm text-gray-500">تیرآهن 18</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">21,200</p>
                <div class="flex items-center gap-2 mt-2 text-red-600 text-sm font-medium">
                    <span>▼</span>
                    <span>کاهش 0.6٪</span>
                </div>
            </div>
        </div>

        <!-- 🔼 افزایشی -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition relative overflow-hidden">
            <div class="absolute right-0 top-0 h-full w-1 bg-green-500"></div>
            <div class="p-5">
                <p class="text-sm text-gray-500">ورق سیاه</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">24,000</p>
                <div class="flex items-center gap-2 mt-2 text-green-600 text-sm font-medium">
                    <span>▲</span>
                    <span>افزایش 0.9٪</span>
                </div>
            </div>
        </div>

        <!-- ➖ بدون تغییر -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition relative overflow-hidden">
            <div class="absolute right-0 top-0 h-full w-1 bg-gray-400"></div>
            <div class="p-5">
                <p class="text-sm text-gray-500">پروفیل</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">26,400</p>
                <div class="flex items-center gap-2 mt-2 text-gray-500 text-sm font-medium">
                    <span>■</span>
                    <span>بدون تغییر</span>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- 🔹 جدول قیمت -->
<section class="bg-white">
    <div class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-2xl font-extrabold mb-6">جدول قیمت محصولات</h2>
        <div class="overflow-x-auto">
            <table class="w-full border text-sm">
                <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">محصول</th>
                    <th>استاندارد</th>
                    <th>سایز</th>
                    <th>قیمت</th>
                    <th>وضعیت</th>
                </tr>
                </thead>
                <tbody>
                <tr class="border-t">
                    <td class="p-3">میلگرد</td>
                    <td>A3</td>
                    <td>14</td>
                    <td class="text-blue-700 font-bold">18,500</td>
                    <td class="text-green-600">افزایشی</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- 🔹 فرآیند سفارش (اضافه شد) -->
<section class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-2xl font-extrabold mb-10">فرآیند ثبت سفارش</h2>
    <div class="grid grid-cols-2 md:grid-cols-7 gap-4 text-center text-sm">
        <div class="bg-blue-100 p-4 rounded-xl">پیش‌فاکتور</div>
        <div class="bg-blue-100 p-4 rounded-xl">تماس همکاران</div>
        <div class="bg-blue-100 p-4 rounded-xl">ثبت فاکتور</div>
        <div class="bg-orange-100 p-4 rounded-xl font-bold">واریز</div>
        <div class="bg-gray-200 p-4 rounded-xl">بارگیری</div>
        <div class="bg-gray-200 p-4 rounded-xl">کد رهگیری</div>
        <div class="bg-green-100 p-4 rounded-xl font-bold">دریافت سفارش</div>
    </div>
</section>

<!-- 🔹 آخرین اخبار و تحلیل بازار (Enhanced UI) -->
<section class="bg-white">
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-extrabold">آخرین اخبار و تحلیل بازار</h2>
            <a href="#" class="text-blue-700 font-medium text-sm hover:underline">
                مشاهده همه اخبار →
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">

            <!-- خبر 1 -->
            <article class="group rounded-xl overflow-hidden shadow hover:shadow-lg transition bg-white">
                <div class="relative h-48">
                    <img src="https://images.unsplash.com/photo-1581092919531-5f9f6c1b3f5b"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-4 right-4 bg-orange-500 text-white text-xs px-3 py-1 rounded-full">
            تحلیل بازار
          </span>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg leading-snug mb-2">
                        نوسانات قیمت فولاد در هفته جاری
                    </h3>
                    <p class="text-sm text-gray-600 line-clamp-2">
                        بررسی دلایل افزایش و کاهش قیمت آهن‌آلات در بازار داخلی و جهانی...
                    </p>
                    <a href="#" class="inline-block mt-4 text-blue-700 text-sm font-medium">
                        ادامه مطلب →
                    </a>
                </div>
            </article>

            <!-- خبر 2 -->
            <article class="group rounded-xl overflow-hidden shadow hover:shadow-lg transition bg-white">
                <div class="relative h-48">
                    <img src="https://images.unsplash.com/photo-1516937941344-00b4e0337589"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-4 right-4 bg-blue-700 text-white text-xs px-3 py-1 rounded-full">
            خبر فوری
          </span>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg leading-snug mb-2">
                        تغییر سیاست‌های قیمت‌گذاری فولاد
                    </h3>
                    <p class="text-sm text-gray-600 line-clamp-2">
                        جزئیات تصمیمات جدید و تاثیر آن بر بازار آهن‌آلات...
                    </p>
                    <a href="#" class="inline-block mt-4 text-blue-700 text-sm font-medium">
                        ادامه مطلب →
                    </a>
                </div>
            </article>

            <!-- خبر 3 -->
            <article class="group rounded-xl overflow-hidden shadow hover:shadow-lg transition bg-white">
                <div class="relative h-48">
                    <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-4 right-4 bg-green-600 text-white text-xs px-3 py-1 rounded-full">
            پیش‌بینی بازار
          </span>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg leading-snug mb-2">
                        چشم‌انداز بازار آهن در ماه آینده
                    </h3>
                    <p class="text-sm text-gray-600 line-clamp-2">
                        تحلیل داده‌های قیمتی و رفتار بازار برای پیش‌بینی روند آتی...
                    </p>
                    <a href="#" class="inline-block mt-4 text-blue-700 text-sm font-medium">
                        ادامه مطلب →
                    </a>
                </div>
            </article>

        </div>
    </div>
</section>


<!-- 🔹 CTA -->
<section class="bg-blue-800 text-white text-center py-16">
    <h2 class="text-3xl font-extrabold">ثبت پیش‌فاکتور و پیگیری آنلاین سفارش</h2>
    <a href="#" class="inline-block mt-6 bg-orange-500 px-8 py-3 rounded-lg font-bold">
        شروع سفارش
    </a>
</section>

<!-- 🔹 Footer -->
<footer class="bg-gray-900 text-gray-400 text-center py-8 text-sm">
    © تمامی حقوق محفوظ است
</footer>
@livewireScripts
</body>
</html>
