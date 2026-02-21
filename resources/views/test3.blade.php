<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خرید آنلاین آهن و فولاد | آهن رسان</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/plugins/slick/css/slick.css"/>
    <link rel="stylesheet" href="/plugins/slick/css/slick-theme.css"/>

    <style>
        body { font-family: 'Vazirmatn', sans-serif; }

        .articles-section {
            background: #f8f9fb;
            padding: 60px 0;
            direction: rtl;
            font-family: IRANSans, sans-serif;
        }

        .container {
            width: 90%;
            max-width: 1300px;
            margin: auto;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .section-header h2 {
            font-size: 22px;
            font-weight: bold;
            color: #222;
        }

        .btn-outline {
            border: 1px solid #ff5722;
            color: #ff5722;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-outline:hover {
            background: #ff5722;
            color: #fff;
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .article-card {
            background: #fff;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .article-card:hover {
            transform: translateY(-5px);
        }

        .article-image img {
            width: 100%;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .article-card h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #111;
        }

        .article-card p {
            font-size: 14px;
            color: #666;
            line-height: 1.9;
        }

        /* Telegram Card */
        .telegram-card {
            background: linear-gradient(135deg, #0f5bff, #1b7bff);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .telegram-content {
            text-align: center;
            padding: 30px;
        }

        .telegram-icon {
            width: 60px;
            margin-bottom: 15px;
        }

        .telegram-content h3 {
            color: #fff;
            margin-bottom: 10px;
        }

        .telegram-content p {
            color: #e0e8ff;
            margin-bottom: 20px;
        }

        .btn-telegram {
            background: #ff9800;
            color: #fff;
            padding: 10px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .articles-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 576px) {
            .articles-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                gap: 15px;
            }
        }

    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- ================= TOP BAR ================= -->
<div class="bg-blue-900 text-white text-sm">
    <div class="max-w-7xl mx-auto px-4 py-2 flex justify-between">
        <span>📞 021-xxxxxxx</span>
        <span>تحویل سریع به سراسر کشور</span>
    </div>
</div>

<!-- ================= HEADER ================= -->
<header class="bg-blue-700">
    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap items-center gap-4 justify-between">
        <div class="text-white text-2xl font-black">سزاوار</div>

        <div class="flex flex-1 max-w-xl">
            <input class="w-full px-4 py-2 rounded-r-lg" placeholder="نام محصول، کارخانه یا سایز">
            <button class="bg-orange-500 text-white px-6 rounded-l-lg">جستجو</button>
        </div>

        <button class="bg-orange-600 text-white px-5 py-2 rounded-lg">
            ثبت سفارش سریع
        </button>
    </div>
</header>

<!-- ================= NAVBAR ================= -->
<nav class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center gap-2 font-black text-lg">
                <span class="text-blue-700">هلندینگ</span>سزاوار
            </div>

            <!-- Desktop Menu -->
            <ul class="hidden lg:flex items-center gap-6 text-sm font-medium">

                <li class="hover:text-orange-500 cursor-pointer">آهن‌رسان</li>

                <li class="relative group cursor-pointer">
                    قیمت روز محصولات
                    <ul class="absolute right-0 mt-2 bg-white shadow-lg rounded-xl w-48 opacity-0 group-hover:opacity-100 invisible group-hover:visible transition">
                        <li class="px-4 py-2 hover:bg-gray-100">میلگرد</li>
                        <li class="px-4 py-2 hover:bg-gray-100">تیرآهن</li>
                        <li class="px-4 py-2 hover:bg-gray-100">ورق</li>
                    </ul>
                </li>

                <li>صادرات آهن</li>
                <li>خرید اعتباری آهن</li>
                <li>جدول وزن آهن‌آلات</li>
                <li>درباره آهن‌رسان</li>

            </ul>

            <!-- Left Buttons -->
            <div class="hidden lg:flex items-center gap-3">

                <!-- Inquiry -->
                <div class="border border-orange-400 rounded-xl px-3 py-1 text-sm text-orange-600 flex items-center gap-2">
                    <span>استعلام قیمت</span>
                    <span class="font-bold">📞 051-31916</span>
                </div>

                <!-- Login -->
                <button class="border border-orange-500 text-orange-600 px-4 py-2 rounded-xl flex items-center gap-2">
                    ورود و ثبت‌نام
                </button>

            </div>

            <!-- Mobile Button -->
            <button id="menuBtn" class="lg:hidden text-2xl">
                ☰
            </button>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden bg-white border-t">
        <ul class="px-4 py-4 space-y-4 text-sm">

            <li>آهن‌رسان</li>
            <li>قیمت روز محصولات</li>
            <li>صادرات آهن</li>
            <li>خرید اعتباری آهن</li>
            <li>جدول وزن آهن‌آلات</li>
            <li>درباره آهن‌رسان</li>

            <li class="pt-4 border-t">
                <div class="border border-orange-400 rounded-xl px-3 py-2 text-orange-600 text-center mb-3">
                    استعلام قیمت — 051-31916
                </div>
                <button class="w-full border border-orange-500 text-orange-600 py-2 rounded-xl">
                    ورود و ثبت‌نام
                </button>
            </li>

        </ul>
    </div>
</nav>



<!-- ================= HERO ================= -->
<!-- ================= HERO HEADER ================= -->
<section class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid lg:grid-cols-3 gap-6">

        <!-- ===== Right Big Card ===== -->
        <div class="lg:col-span-2 bg-gray-100 rounded-3xl p-6 flex flex-col lg:flex-row items-center justify-between">

            <!-- Text -->
            <div class="max-w-md">
                <h1 class="text-2xl md:text-3xl font-black mb-4 leading-relaxed">
                    خرید اقساطی LC<br>
                    <span class="text-lg font-medium">با اعتبار بانکی آسان</span>
                </h1>

                <button class="border border-gray-400 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-200 transition">
                    خرید آهن آلات با چک
                </button>
            </div>

            <!-- Image -->
            <img
                src="/images/Steel-Beam.png"
                alt="steel beam"
                class="w-full lg:w-80 mt-6 lg:mt-0 object-contain"
            >
        </div>

        <!-- ===== Left Cards ===== -->
        <div class="grid gap-6">

            <!-- Card 1 -->
            <div class="bg-gray-100 rounded-3xl p-5 flex items-center justify-between">
                <div>
                    <h3 class="font-bold mb-2">ورق و استحکام</h3>
                    <p class="text-sm text-gray-600 mb-3">
                        انتخابی مطمئن با آهن‌رسان
                    </p>
                    <button class="border border-gray-400 text-sm px-4 py-2 rounded-lg">
                        قیمت ورق
                    </button>
                </div>

                <img
                    src="/images/Steel-Sheet-1.png"
                    class="w-28 object-contain"
                >
            </div>

            <!-- Card 2 -->
            <div class="bg-gray-100 rounded-3xl p-5 flex items-center justify-between">
                <div>
                    <h3 class="font-bold mb-2">تیرآهن از آهن‌رسان</h3>
                    <p class="text-sm text-gray-600 mb-3">
                        انتخاب سازندگان
                    </p>
                    <button class="border border-red-500 text-red-600 text-sm px-4 py-2 rounded-lg">
                        قیمت تیرآهن
                    </button>
                </div>

                <img
                    src="/images/Beam-Ex-2-1.png"
                    class="w-24 object-contain"
                >
            </div>

            <!-- Card 3 -->
            <div class="bg-gray-100 rounded-3xl p-5 flex items-center justify-between">
                <div>
                    <h3 class="font-bold mb-2">گرد آجدار و ساده</h3>
                    <p class="text-sm text-gray-600 mb-3">
                        تضمین سلامت سازه
                    </p>
                    <button class="border border-red-500 text-red-600 text-sm px-4 py-2 rounded-lg">
                        قیمت میلگرد
                    </button>
                </div>

                <img
                    src="/images/Rebar-1-1-1.png"
                    class="w-24 object-contain"
                >
            </div>

        </div>
    </div>
</section>


<!-- ================= SERVICES ================= -->
<section class="bg-white py-10">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-6 text-center">
        <div>
            🚚
            <p class="font-bold mt-2">ارسال سریع</p>
        </div>
        <div>
            💳
            <p class="font-bold mt-2">خرید اقساطی</p>
        </div>
        <div>
            📈
            <p class="font-bold mt-2">قیمت لحظه‌ای</p>
        </div>
        <div>
            👨‍💼
            <p class="font-bold mt-2">مشاوره تخصصی</p>
        </div>
    </div>
</section>

<!-- ================= PRICE TABLE ================= -->
<section class="max-w-7xl mx-auto px-4 py-10">
    <h2 class="text-xl font-bold mb-4">آخرین قیمت آهن آلات</h2>
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
            <tr>
                <th class="p-3">محصول</th>
                <th>سایز</th>
                <th>کارخانه</th>
                <th>قیمت</th>
                <th>تغییر</th>
            </tr>
            </thead>
            <tbody>
            <tr class="border-t">
                <td class="p-3">میلگرد</td>
                <td>14</td>
                <td>ذوب آهن</td>
                <td>27,800</td>
                <td class="text-green-600">▲</td>
            </tr>
            <tr class="border-t">
                <td class="p-3">تیرآهن</td>
                <td>18</td>
                <td>فایکو</td>
                <td>32,100</td>
                <td class="text-red-600">▼</td>
            </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- ================= CONSULTANTS ================= -->
<section class="bg-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-xl font-bold mb-6">مشاوران فروش</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white p-4 rounded-xl shadow text-center">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" class="mx-auto rounded-full mb-3">
                <p class="font-bold">کارشناس فروش</p>
                <span class="text-sm text-gray-500">داخلی 101</span>
            </div>
            <div class="bg-white p-4 rounded-xl shadow text-center">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" class="mx-auto rounded-full mb-3">
                <p class="font-bold">کارشناس فروش</p>
                <span class="text-sm text-gray-500">داخلی 102</span>
            </div>
            <div class="bg-white p-4 rounded-xl shadow text-center">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" class="mx-auto rounded-full mb-3">
                <p class="font-bold">کارشناس فروش</p>
                <span class="text-sm text-gray-500">داخلی 102</span>
            </div>
            <div class="bg-white p-4 rounded-xl shadow text-center">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" class="mx-auto rounded-full mb-3">
                <p class="font-bold">کارشناس فروش</p>
                <span class="text-sm text-gray-500">داخلی 102</span>
            </div>

        </div>
    </div>
</section>

<!-- ================= SERVICES / TOOLS SECTION ================= -->
<section class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid lg:grid-cols-3 gap-6">

        <!-- ===== Big Card (Right) ===== -->
        <div class="lg:col-span-2 bg-gray-100 rounded-3xl p-6 flex flex-col lg:flex-row items-center justify-between">

            <!-- Text -->
            <div class="max-w-md">
                <h3 class="text-xl font-bold mb-3">
                    نقدی یا اعتباری؟ انتخاب با خودته!
                </h3>
                <p class="text-gray-600 mb-4 leading-7 text-sm">
                    با شرکت در طرح جدید آهن‌رسان می‌تونی محصولاتت رو با شرایط دلخواه بخری
                </p>

                <button class="border border-red-500 text-red-600 px-6 py-3 rounded-xl hover:bg-red-50 transition">
                    خرید اعتباری آهن‌آلات
                </button>
            </div>

            <!-- Image -->
            <img
                src="/images/Steel-Sheet-1.png"
                alt="credit documents"
                class="w-full lg:w-72 mt-6 lg:mt-0 object-contain"
            >
        </div>

        <!-- ===== Left Small Cards ===== -->
        <div class="grid gap-6">

            <!-- Card 1 -->
            <div class="bg-gray-100 rounded-3xl p-5 flex items-center justify-between">
                <div>
                    <h4 class="font-bold mb-2">
                        ثبت سفارش در سریع‌ترین زمان ممکن
                    </h4>
                    <p class="text-sm text-gray-600 mb-3 leading-6">
                        در تمامی مراحل خرید آهن در کنار شما هستیم
                    </p>

                    <button class="border border-red-500 text-red-600 text-sm px-4 py-2 rounded-lg">
                        شروع فرآیند استعلام و خرید
                    </button>
                </div>

                <img
                    src="/images/Steel-Sheet-1.png"
                    alt="stopwatch"
                    class="w-28 object-contain"
                >
            </div>

            <!-- Card 2 -->
            <div class="bg-gray-100 rounded-3xl p-5 flex items-center justify-between">
                <div>
                    <h4 class="font-bold mb-2">
                        محاسبه وزن مقاطع فولادی
                    </h4>
                    <p class="text-sm text-gray-600 mb-3 leading-6">
                        وزن هر مقطع را به‌راحتی محاسبه کنید
                    </p>

                    <button class="border border-red-500 text-red-600 text-sm px-4 py-2 rounded-lg">
                        محاسبه وزن
                    </button>
                </div>

                <img
                    src="/images/Steel-Sheet-1.png"
                    alt="calculator steel"
                    class="w-28 object-contain"
                >
            </div>

        </div>
    </div>
</section>

<!-- ================= BEST SELLING PRODUCTS ================= -->
<section class="max-w-7xl mx-auto px-4 py-12">

    <h2 class="text-center text-xl font-bold mb-8">
        پر فروش‌ترین محصولات
    </h2>

    <div class="product-slider">

        <!-- Product Card -->
        <div class="px-3">
            <div class="bg-gray-100 rounded-2xl p-4 text-center hover:shadow transition">
                <img src="/images/Frame-71-3-1.png"
                     class="h-32 mx-auto object-contain mb-4">
                <p class="text-sm font-medium">
                    میلگرد ۱۴ نیشابور
                </p>
            </div>
        </div>

        <div class="px-3">
            <div class="bg-gray-100 rounded-2xl p-4 text-center hover:shadow transition">
                <img src="/images/Frame-71-3-1.png"
                     class="h-32 mx-auto object-contain mb-4">
                <p class="text-sm font-medium">
                    میلگرد ۱۴ ابهر
                </p>
            </div>
        </div>

        <div class="px-3">
            <div class="bg-gray-100 rounded-2xl p-4 text-center hover:shadow transition">
                <img src="/images/Frame-71-3-1.png"
                     class="h-32 mx-auto object-contain mb-4">
                <p class="text-sm font-medium">
                    میلگرد ۱۴ ذوب آهن اصفهان
                </p>
            </div>
        </div>

        <div class="px-3">
            <div class="bg-gray-100 rounded-2xl p-4 text-center hover:shadow transition">
                <img src="/images/Frame-71-3-1.png"
                     class="h-32 mx-auto object-contain mb-4">
                <p class="text-sm font-medium">
                    تیرآهن ۱۴ ذوب آهن
                </p>
            </div>
        </div>

        <div class="px-3">
            <div class="bg-gray-100 rounded-2xl p-4 text-center hover:shadow transition">
                <img src="/images/Frame-71-3-1.png"
                     class="h-32 mx-auto object-contain mb-4">
                <p class="text-sm font-medium">
                    تیرآهن ۱۴ اهواز
                </p>
            </div>
        </div>

    </div>
</section>

<section class="articles-section">
    <div class="container">

        <div class="section-header">
            <h2>جدیدترین مقالات حوزه آهن و فولاد</h2>
            <a href="#" class="btn-outline">مشاهده همه مقالات</a>
        </div>

        <div class="articles-grid">

            <!-- Article 1 -->
            <div class="article-card">
                <div class="article-image">
                    <img src="images/article1.jpg" alt="">
                </div>
                <h3>زنگ زدن آهن و عوامل مؤثر بر آن</h3>
                <p>
                    زنگ زدن آهن زمانی رخ می‌دهد که این فلز در تماس با اکسیژن و رطوبت قرار گیرد و ترکیب حاصل...
                </p>
            </div>

            <!-- Article 2 -->
            <div class="article-card">
                <div class="article-image">
                    <img src="images/article2.jpg" alt="">
                </div>
                <h3>کاربرد آهن در صنایع</h3>
                <p>
                    آهن در اکثر صنایع حضور پررنگی دارد و به‌طور مستقیم یا ترکیبی از آن در صنایع مختلف مثل ساختمان‌سازی...
                </p>
            </div>

            <!-- Telegram Card -->
            <div class="article-card telegram-card">
                <div class="telegram-content">
                    <img src="images/telegram.png" class="telegram-icon" alt="">
                    <h3>کانال قیمت آهن مشهد</h3>
                    <p>
                        مرجع تخصصی قیمت آهن‌آلات و مقاطع فولادی در مشهد
                    </p>
                    <a href="#" class="btn-telegram">عضویت در کانال</a>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- ================= ORDER FORM ================= -->
<section class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-8">
    <form class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-bold mb-4">ثبت سفارش آنلاین</h3>
        <input class="w-full mb-3 border px-3 py-2 rounded" placeholder="نام">
        <input class="w-full mb-3 border px-3 py-2 rounded" placeholder="شماره تماس">
        <textarea class="w-full mb-3 border px-3 py-2 rounded" placeholder="توضیحات سفارش"></textarea>
        <button class="w-full bg-orange-500 text-white py-3 rounded-xl">
            ارسال درخواست
        </button>
    </form>

    <div class="bg-blue-700 text-white p-6 rounded-2xl">
        <h3 class="text-xl font-bold mb-3">چرا آهن رسان؟</h3>
        <p class="leading-7 text-sm">
            خرید مستقیم از کارخانه، قیمت شفاف، مشاوره تخصصی و ارسال سریع به سراسر کشور
        </p>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-gray-900 text-gray-300 py-12">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-8 text-sm">
        <div>
            <h4 class="text-white font-bold mb-3">آهن رسان</h4>
            <p>مرجع تخصصی خرید آنلاین آهن و فولاد</p>
        </div>
        <div>
            <h4 class="text-white font-bold mb-3">محصولات</h4>
            <ul class="space-y-2">
                <li>میلگرد</li>
                <li>تیرآهن</li>
                <li>ورق</li>
            </ul>
        </div>
        <div>
            <h4 class="text-white font-bold mb-3">خدمات</h4>
            <ul class="space-y-2">
                <li>خرید اقساطی</li>
                <li>مشاوره</li>
                <li>ارسال</li>
            </ul>
        </div>
        <div>
            <h4 class="text-white font-bold mb-3">تماس با ما</h4>
            <p>021-xxxxxxx</p>
        </div>
    </div>
</footer>

</body>

<!-- JS -->
<script>
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>

<script src="/js/jquery-3.7.1.min.js"></script>
<script src="/plugins/slick/js/slick.min.js"></script>
<script>
    $(document).ready(function(){
        $('.product-slider').slick({
            rtl: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            arrows: true,
            dots: false,
            infinite: true,
            responsive: [
                {
                    breakpoint: 1280,
                    settings: { slidesToShow: 4 }
                },
                {
                    breakpoint: 768,
                    settings: { slidesToShow: 2 }
                },
                {
                    breakpoint: 480,
                    settings: { slidesToShow: 1 }
                }
            ]
        });
    });
</script>



</html>
