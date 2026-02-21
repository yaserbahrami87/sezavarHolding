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
    @if(isset($headerScript))
        {{  $headerScript }}
    @endif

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
        <div class="text-white text-2xl font-black">
         <a href="{{route('home')}}">   سزاوار</a>
        </div>

        <div class="flex flex-1 max-w-xl">
            <input class="w-full px-4 py-2 rounded-r-lg" placeholder="نام محصول، کارخانه یا سایز">
            <button class="bg-orange-500 text-white px-6 rounded-l-lg">جستجو</button>
        </div>

        <a href="{{route('proforma_invoice')}}" class="bg-orange-600 text-white px-5 py-2 rounded-lg">
            ثبت سفارش سریع
        </a>
    </div>
</header>

<!-- ================= NAVBAR ================= -->
<nav class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center gap-2 font-black text-lg">
                <a href="{{route('home')}}">
                    <span class="text-blue-700">هلندینگ</span>سزاوار
                </a>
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
                    <a href="tel:+9893">
                        <span>استعلام قیمت</span>
                        <span class="font-bold">📞 051-31916</span>
                    </a>
                </div>

                <!-- Login -->
                <a href="{{route('login')}}" class="border border-orange-500 text-orange-600 px-4 py-2 rounded-xl flex items-center gap-2">
                    ورود / ثبت نام
                </a>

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
@if(isset($slot))
{{$slot}}
@endif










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
@if(isset($footerScript))
    {{  $footerScript }}
@endif


</html>
