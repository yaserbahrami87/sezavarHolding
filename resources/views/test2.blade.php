<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قیمت میلگرد امروز</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
            margin:0;
            font-family:Vazirmatn,sans-serif;
            background:#f3efe8;
            color:#222;
        }
        .wrapper{
            display:flex;
            max-width:1400px;
            margin:0 auto;
        }
        main{flex:1;padding:15px}
        aside{width:300px;padding:15px}
        .box{
            background:#fff;
            border:1px solid #ddd;
            margin-bottom:20px;
        }
        .box-header{
            background:#faf7f2;
            padding:10px 15px;
            font-weight:600;
            border-bottom:1px solid #ddd;
        }
        .box-body{padding:15px}
        h1{font-size:22px;margin:0 0 10px}
        .desc{font-size:14px;line-height:2;color:#444}

        /* chart */
        .chart-tabs{display:flex;gap:10px;margin-bottom:10px}
        .chart-tabs button{
            border:1px solid #ccc;
            background:#f7f7f7;
            padding:6px 14px;
            cursor:pointer;
            font-family:inherit;
        }
        .chart-tabs button.active{
            background:#c62828;
            color:#fff;
            border-color:#c62828;
        }

        /* table */
        .factory-title{
            background:#eee;
            padding:8px 12px;
            font-weight:600;
            border-bottom:1px solid #ddd;
        }
        table{
            width:100%;
            border-collapse:collapse;
            font-size:13px;
        }
        th,td{
            padding:8px 6px;
            border-bottom:1px solid #eee;
            text-align:center;
        }
        th{background:#f6f6f6}
        .price-up{color:#0a8f3c}
        .price-down{color:#c62828}

        /* actions */
        .actions{
            display:flex;
            justify-content:flex-end;
            gap:10px;
            margin-bottom:10px;
        }
        .actions button{
            padding:6px 12px;
            border:1px solid #ccc;
            background:#fff;
            cursor:pointer;
        }

        /* sidebar */
        .sidebar-btn{
            display:block;
            background:#c62828;
            color:#fff;
            text-align:center;
            padding:10px;
            margin-top:10px;
            text-decoration:none;
        }
        .sidebar-box img{max-width:100%}

        .footer-text{
            font-size:13px;
            line-height:2;
            color:#444;
        }
    </style>
</head>

<body>

<div class="wrapper">

    <main>

        <div class="box">
            <div class="box-body">
                <h1>قیمت میلگرد امروز</h1>
                <div class="desc">
                    قیمت میلگرد بر اساس آخرین تغییرات بازار آهن، نرخ ارز و میزان عرضه و تقاضا
                    به‌روزرسانی می‌شود. در این صفحه می‌توانید قیمت میلگرد کارخانه‌های مختلف
                    را به‌صورت لحظه‌ای مشاهده کنید.
                </div>
            </div>
        </div>

        <!-- ===== CHART ===== -->
        <div class="box">
            <div class="box-header">نمودار تغییرات قیمت میلگرد</div>
            <div class="box-body">
                <div class="chart-tabs">
                    <button class="active" onclick="switchChart('week')">هفتگی</button>
                    <button onclick="switchChart('month')">ماهانه</button>
                    <button onclick="switchChart('3month')">سه ماهه</button>
                </div>
                <canvas id="mainChart" height="90"></canvas>
            </div>
        </div>

        <div class="actions">
            <button>خروجی اکسل</button>
            <button>چاپ</button>
        </div>

        <!-- ===== TABLES ===== -->
        <div class="box">
            <div class="factory-title">میلگرد ذوب آهن اصفهان</div>
            <table>
                <thead>
                <tr>
                    <th>سایز</th>
                    <th>استاندارد</th>
                    <th>واحد</th>
                    <th>محل تحویل</th>
                    <th>قیمت (تومان)</th>
                    <th>نوسان</th>
                    <th>تاریخ</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>14</td>
                    <td>A3</td>
                    <td>کیلو</td>
                    <td>کارخانه</td>
                    <td>28,500</td>
                    <td class="price-up">▲ 1.2%</td>
                    <td>امروز</td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>A3</td>
                    <td>کیلو</td>
                    <td>کارخانه</td>
                    <td>29,100</td>
                    <td class="price-down">▼ 0.5%</td>
                    <td>امروز</td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="box">
            <div class="factory-title">میلگرد فایکو</div>
            <table>
                <thead>
                <tr>
                    <th>سایز</th>
                    <th>استاندارد</th>
                    <th>واحد</th>
                    <th>محل تحویل</th>
                    <th>قیمت (تومان)</th>
                    <th>نوسان</th>
                    <th>تاریخ</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>12</td>
                    <td>A3</td>
                    <td>کیلو</td>
                    <td>کارخانه</td>
                    <td>27,800</td>
                    <td class="price-up">▲ 0.8%</td>
                    <td>امروز</td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="box footer-text">
            قیمت‌های درج‌شده بدون احتساب مالیات بر ارزش افزوده بوده و
            بر اساس آخرین اطلاعات بازار آهن ایران می‌باشد.
        </div>

    </main>

    <!-- ===== SIDEBAR ===== -->
    <aside>

        <div class="box sidebar-box">
            <div class="box-header">خرید سریع میلگرد</div>
            <div class="box-body">
                <img src="https://via.placeholder.com/260x150">
                <a href="#" class="sidebar-btn">ثبت سفارش</a>
            </div>
        </div>

        <div class="box">
            <div class="box-header">آخرین بروزرسانی</div>
            <div class="box-body">
                امروز – 14:30
            </div>
        </div>

    </aside>

</div>

<script>
    const ctx=document.getElementById('mainChart');
    let chart;

    const dataSets={
        week:{labels:['ش','ی','د','س','چ'],values:[28500,28700,28600,28800,29000]},
        month:{labels:['هفته1','هفته2','هفته3','هفته4'],values:[27000,27500,28500,29000]},
        '3month':{labels:['ماه1','ماه2','ماه3'],values:[25000,27000,29000]}
    };

    function renderChart(d){
        if(chart) chart.destroy();
        chart=new Chart(ctx,{
            type:'line',
            data:{
                labels:d.labels,
                datasets:[{
                    data:d.values,
                    borderColor:'#c62828',
                    backgroundColor:'rgba(198,40,40,.15)',
                    fill:true,
                    tension:.3
                }]
            },
            options:{plugins:{legend:{display:false}}}
        });
    }

    function switchChart(type){
        document.querySelectorAll('.chart-tabs button').forEach(b=>b.classList.remove('active'));
        event.target.classList.add('active');
        renderChart(dataSets[type]);
    }

    renderChart(dataSets.week);
</script>

</body>
</html>
