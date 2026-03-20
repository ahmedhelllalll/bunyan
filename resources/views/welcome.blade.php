<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="بُنيان – نظام بسيط يساعد المقاولين على إدارة المشاريع والعمالة ومصروفات المواقع بدون دفاتر أو تعقيد.">
    <title>{{ config('app.name', 'بُنيان - نظام بسيط لإدارة مشاريع المقاولات والعمال') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: #020617;
            overflow-x: hidden;
        }

        .bg-overlay {
            position: fixed;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            opacity: 0.03;
            filter: grayscale(100%);
            z-index: -1;
            pointer-events: none;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .glass-card-light {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .glass-panel {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.03) 0%, rgba(255, 255, 255, 0.01) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .glass-panel-light {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.8) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .hero-gradient {
            background: radial-gradient(circle at 50% 0%, #1e293b 0%, #020617 70%);
        }

        .amber-glow {
            filter: blur(120px);
            background: radial-gradient(circle, rgba(245, 158, 11, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .blue-glow {
            filter: blur(120px);
            background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal-on-scroll.active {
            opacity: 1;
            transform: translateY(0);
        }

        .nav-link {
            position: relative;
            padding-bottom: 0.25rem;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 0;
            height: 2px;
            background: #f59e0b;
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .stat-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px) scale(1.02);
            border-color: rgba(245, 158, 11, 0.3);
        }

        .stat-card-light {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card-light:hover {
            background: rgba(0, 0, 0, 0.02);
            transform: translateY(-5px) scale(1.02);
            border-color: rgba(245, 158, 11, 0.5);
        }

        .step-connector {
            position: absolute;
            top: 2rem;
            right: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, transparent, rgba(0, 0, 0, 0.1), transparent);
            z-index: 0;
        }
    </style>
</head>

<body class="hero-gradient text-slate-200 min-h-screen selection:bg-amber-500 selection:text-white antialiased">

    <div class="bg-overlay"></div>

    <div class="fixed inset-0 overflow-hidden z-0 pointer-events-none">
        <div class="amber-glow absolute -top-40 -right-40 w-[800px] h-[800px]"></div>
        <div class="blue-glow absolute top-1/3 -left-40 w-[600px] h-[600px]"></div>
        <div class="amber-glow absolute -bottom-40 right-1/4 w-[500px] h-[500px] opacity-50"></div>
    </div>

    <header class="relative z-50 px-6 py-6 lg:py-8 max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-4 group cursor-pointer">
            <div
                class="w-12 h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:shadow-amber-500/40 transition-all duration-300 transform group-hover:-translate-y-1">
                <i class="fas fa-building-user text-slate-900 text-xl lg:text-2xl"></i>
            </div>
            <span class="text-3xl lg:text-4xl font-black tracking-tight text-white">بُنيان</span>
        </div>

        <nav class="hidden md:flex items-center gap-8 lg:gap-12 text-sm font-bold text-slate-400">
            <a href="#" class="nav-link text-white active" aria-current="page">الرئيسية</a>
            <a href="#workflow" class="nav-link hover:text-white transition-colors">طريقة الاستخدام</a>
            <a href="#features" class="nav-link hover:text-white transition-colors">مميزات النظام</a>
            <a href="#about" class="nav-link hover:text-white transition-colors">عن بُنيان</a>
        </nav>

        <div class="flex items-center gap-3 lg:gap-5">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-5 py-2.5 lg:px-7 lg:py-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all font-bold text-sm text-white shadow-sm">الدخول
                        إلى لوحة التحكم</a>
                @else
                    <a href="{{ route('login') }}"
                        class="hidden sm:block text-sm font-bold text-slate-300 hover:text-amber-500 transition-colors">تسجيل
                        الدخول</a>
                    <a href="{{ route('register') }}"
                        class="px-5 py-2.5 lg:px-7 lg:py-3 rounded-xl bg-amber-500 text-slate-900 font-black text-sm hover:bg-amber-400 hover:shadow-[0_0_25px_rgba(245,158,11,0.5)] transition-all transform hover:-translate-y-0.5">ابدأ
                         مجاناً</a>
                @endauth
            @endif
        </div>
    </header>

    <main class="relative z-10">
        <section class="pt-24 lg:pt-32 pb-20 px-6 text-center">
            <div
                class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 text-xs md:text-sm font-bold mb-8 md:mb-10 tracking-wide shadow-inner shadow-amber-500/10">
                <span class="relative flex h-2.5 w-2.5">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                </span>
                النسخة الأولى من بُنيان متاحة الآن
            </div>

            <h1
                class="text-5xl md:text-7xl lg:text-8xl font-[900] tracking-tight text-white mb-8 leading-[1.2] lg:leading-[1.1] max-w-5xl mx-auto">
                خلّي حسابات مشروعك <br class="hidden md:block">
                <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-amber-400 to-amber-600">مرتبة
                    وواضحة طول الوقت</span>
            </h1>

            <p class="max-w-3xl mx-auto text-slate-400 text-lg md:text-xl font-medium leading-relaxed mb-12 md:mb-16">
                بُنيان نظام بسيط للمقاولين يساعدك تدير العملاء والمشاريع والعمال من مكان واحد. سجّل العميل، افتح مشروع،
                دوّن يوميات العمال، واعرف مصروفاتك وتقاريرك في ثواني بدل الدفاتر المبعثرة.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-5">
                <a href="{{ route('register') }}"
                    class="w-full sm:w-auto group px-8 py-4 lg:px-10 lg:py-5 bg-amber-500 text-slate-900 font-black text-lg rounded-2xl transition-all hover:-translate-y-1 hover:shadow-[0_15px_30px_-5px_rgba(245,158,11,0.4)] flex items-center justify-center gap-3">
                    ابدأ استخدام النظام
                    <i class="fas fa-arrow-left group-hover:-translate-x-1.5 transition-transform duration-300"></i>
                </a>
                <button aria-label="شاهد العرض المباشر"
                    class="w-full sm:w-auto px-8 py-4 lg:px-10 lg:py-5 bg-white/5 border border-white/10 rounded-2xl font-bold text-lg hover:bg-white/10 hover:border-white/20 transition-all flex items-center justify-center gap-3 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                    <i class="fas fa-play-circle text-amber-500 text-xl"></i>
                    شاهد شرح النظام
                </button>
            </div>

            <div class="mt-24 lg:mt-32 max-w-6xl mx-auto relative group px-4 sm:px-0">
                <div
                    class="absolute -inset-1 sm:-inset-4 bg-gradient-to-r from-amber-500/30 via-slate-800 to-blue-500/30 rounded-[2.5rem] blur-2xl opacity-40 group-hover:opacity-70 transition duration-1000">
                </div>
                <div class="glass-card-light rounded-[2rem] lg:rounded-[2.5rem] overflow-hidden">
                    <div class="bg-white/80 px-6 py-4 flex items-center justify-between border-b border-slate-200">
                        <div class="flex gap-2.5">
                            <div
                                class="w-3.5 h-3.5 rounded-full bg-slate-300 hover:bg-red-500 transition-colors cursor-pointer">
                            </div>
                            <div
                                class="w-3.5 h-3.5 rounded-full bg-slate-300 hover:bg-amber-500 transition-colors cursor-pointer">
                            </div>
                            <div
                                class="w-3.5 h-3.5 rounded-full bg-slate-300 hover:bg-green-500 transition-colors cursor-pointer">
                            </div>
                        </div>
                        <div
                            class="text-xs text-slate-700 font-bold uppercase tracking-widest bg-slate-200/50 px-4 py-1.5 rounded-full">
                            نموذج متابعة مشروع</div>
                    </div>
                    <div class="p-6 lg:p-10 bg-white/40">
                        <div
                            class="flex flex-col md:flex-row items-start md:items-center justify-between mb-10 gap-6 border-b border-slate-200 pb-8">
                            <div class="flex items-center gap-5">
                                <div class="text-right">
                                    <h4 class="text-xl lg:text-2xl font-black text-slate-800 mb-1">تشطيب فيلا - الشيخ
                                        زايد</h4>
                                    <p class="text-amber-600 text-sm font-bold flex items-center gap-2">
                                        <i class="fas fa-user-tie"></i> العميل: أ/ محمد السيد
                                    </p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <span
                                    class="px-5 py-2 rounded-xl bg-green-100 text-green-700 text-sm font-bold border border-green-200 shadow-inner">المشروع
                                    جاري</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                            <div class="stat-card-light p-6 lg:p-8 rounded-2xl glass-panel-light text-right">
                                <div class="flex justify-between items-start mb-4">
                                    <i class="fas fa-users-gear text-amber-600 text-2xl lg:text-3xl"></i>
                                    <span
                                        class="text-xs font-bold text-green-700 bg-green-100 px-2 py-1 rounded-md">عمال
                                        جدد</span>
                                </div>
                                <p class="text-slate-500 text-sm font-semibold mb-2">إجمالي العمال بالموقع</p>
                                <p class="text-3xl font-black text-slate-800">24 <span
                                        class="text-sm text-slate-400 font-normal">عامل</span></p>
                            </div>

                            <div class="stat-card-light p-6 lg:p-8 rounded-2xl glass-panel-light text-right">
                                <div class="flex justify-between items-start mb-4">
                                    <i class="fas fa-clipboard-list text-blue-600 text-2xl lg:text-3xl"></i>
                                    <span class="text-xs font-bold text-slate-500 bg-slate-200 px-2 py-1 rounded-md">آخر
                                        تسجيل</span>
                                </div>
                                <p class="text-slate-500 text-sm font-semibold mb-2">أيام عمل مسجلة</p>
                                <p class="text-3xl font-black text-slate-800">156 <span
                                        class="text-sm text-slate-400 font-normal">يومية</span></p>
                            </div>

                            <div class="stat-card-light p-6 lg:p-8 rounded-2xl glass-panel-light text-right">
                                <div class="flex justify-between items-start mb-4">
                                    <i class="fas fa-wallet text-amber-600 text-2xl lg:text-3xl"></i>
                                </div>
                                <p class="text-slate-500 text-sm font-semibold mb-2">إجمالي المصروفات</p>
                                <p class="text-3xl font-black text-slate-800">45.5k <span
                                        class="text-sm text-slate-400 font-normal">ج.م</span></p>
                            </div>

                            <div
                                class="stat-card-light p-6 lg:p-8 rounded-2xl glass-panel-light text-right border border-amber-500/40 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full blur-2xl">
                                </div>
                                <div class="relative z-10">
                                    <div class="flex justify-between items-start mb-4">
                                        <i class="fas fa-file-invoice-dollar text-slate-700 text-2xl lg:text-3xl"></i>
                                    </div>
                                    <p class="text-amber-600 text-sm font-semibold mb-2">تقرير حساب العميل</p>
                                    <button
                                        class="w-full mt-2 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg transition-colors text-sm">
                                        تحميل التقرير <i class="fas fa-download mr-1"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="workflow" class="py-24 lg:py-32 px-6 relative border-t border-slate-200 bg-slate-50">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-20 reveal-on-scroll">
                    <span class="text-amber-500 font-bold tracking-wider text-sm mb-3 block">طريقة الاستخدام</span>
                    <h2 class="text-3xl md:text-5xl font-[900] text-slate-900 mb-6 leading-tight">كيف تستخدم <span
                            class="text-amber-500 ">بُنيان</span>؟
                    </h2>
                    <p class="text-slate-600 max-w-2xl mx-auto text-lg leading-relaxed">خطوات بسيطة تمشي عليها في أي
                        مشروع عشان تتابع العمال والمصروفات بدون تعقيد.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                    <div class="hidden lg:block step-connector"></div>

                    <div class="relative z-10 flex flex-col items-center text-center group reveal-on-scroll">
                        <div
                            class="w-20 h-20 rounded-full bg-white border-2 border-slate-200 group-hover:border-amber-500 flex items-center justify-center text-2xl text-slate-600 group-hover:text-amber-600 group-hover:bg-amber-50 transition-all duration-300 mb-6 shadow-lg">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">إضافة عميل</h3>
                        <p class="text-slate-600 text-sm leading-relaxed px-4">سجّل بيانات العميل مرة واحدة عشان تقدر
                            تربط كل مشاريعه بيه بسهولة.</p>
                    </div>

                    <div class="relative z-10 flex flex-col items-center text-center group reveal-on-scroll"
                        style="transition-delay: 100ms;">
                        <div
                            class="w-20 h-20 rounded-full bg-white border-2 border-slate-200 group-hover:border-amber-500 flex items-center justify-center text-2xl text-slate-600 group-hover:text-amber-600 group-hover:bg-amber-50 transition-all duration-300 mb-6 shadow-lg">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">إنشاء مشروع</h3>
                        <p class="text-slate-600 text-sm leading-relaxed px-4">افتح مشروع جديد واربطه بالعميل عشان تتابع
                            كل التكاليف والشغل الخاص بيه.</p>
                    </div>

                    <div class="relative z-10 flex flex-col items-center text-center group reveal-on-scroll"
                        style="transition-delay: 200ms;">
                        <div
                            class="w-20 h-20 rounded-full bg-white border-2 border-slate-200 group-hover:border-amber-500 flex items-center justify-center text-2xl text-slate-600 group-hover:text-amber-600 group-hover:bg-amber-50 transition-all duration-300 mb-6 shadow-lg">
                            <i class="fas fa-business-time"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">تسجيل يوميات العمال</h3>
                        <p class="text-slate-600 text-sm leading-relaxed px-4">سجّل حضور العمال واليوميات والمبالغ
                            المدفوعة لكل يوم بسهولة.</p>
                    </div>

                    <div class="relative z-10 flex flex-col items-center text-center group reveal-on-scroll"
                        style="transition-delay: 300ms;">
                        <div
                            class="w-20 h-20 rounded-full bg-white border-2 border-slate-200 group-hover:border-amber-500 flex items-center justify-center text-2xl text-slate-600 group-hover:text-amber-600 group-hover:bg-amber-50 transition-all duration-300 mb-6 shadow-lg">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">تقارير واضحة</h3>
                        <p class="text-slate-600 text-sm leading-relaxed px-4">اطلع تقارير للعمال والعملاء واعرف مصروفات
                            الموقع في أي وقت.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="py-24 lg:py-32 px-6 border-t border-white/5 relative">
            <div
                class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-slate-800/40 via-[#020617] to-[#020617] -z-10">
            </div>
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-20 reveal-on-scroll">
                    <span class="text-amber-500 font-bold tracking-wider text-sm mb-3 block">مميزات بُنيان</span>
                    <h2 class="text-3xl md:text-5xl font-[900] text-white mb-6 leading-tight">كل الأدوات اللي تحتاجها
                        لإدارة <span class="text-amber-500">مشاريعك وعمّالك</span></h2>
                    <p class="text-slate-400 max-w-2xl mx-auto text-lg leading-relaxed">مصمم خصيصاً للمقاولين اللي
                        عايزين يمسكوا حسابات مواقعهم بشكل واضح ومنظم.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
                    <div
                        class="glass-card p-10 rounded-[2.5rem] group hover:-translate-y-3 transition-all duration-500 reveal-on-scroll">
                        <div
                            class="w-16 h-16 bg-slate-800 rounded-2xl flex items-center justify-center text-amber-500 mb-8 group-hover:bg-amber-500 group-hover:text-slate-900 transition-all duration-500 shadow-inner border border-slate-700 group-hover:border-amber-400">
                            <i class="fas fa-sitemap text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">متابعة كل مشروع</h3>
                        <p class="text-slate-400 leading-relaxed text-base font-medium">كل مشروع له ملف خاص فيه العمال
                            والمصروفات والتكاليف، عشان تعرف وضع المشروع الحقيقي.</p>
                    </div>

                    <div class="glass-card p-10 rounded-[2.5rem] group hover:-translate-y-3 transition-all duration-500 reveal-on-scroll"
                        style="transition-delay: 100ms;">
                        <div
                            class="w-16 h-16 bg-slate-800 rounded-2xl flex items-center justify-center text-amber-500 mb-8 group-hover:bg-amber-500 group-hover:text-slate-900 transition-all duration-500 shadow-inner border border-slate-700 group-hover:border-amber-400">
                            <i class="fas fa-hard-hat text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">إدارة العمال</h3>
                        <p class="text-slate-400 leading-relaxed text-base font-medium">سجل بيانات كل عامل وتابع يومياته
                            ومستحقاته بسهولة من غير حسابات معقدة.</p>
                    </div>

                    <div class="glass-card p-10 rounded-[2.5rem] group hover:-translate-y-3 transition-all duration-500 reveal-on-scroll"
                        style="transition-delay: 200ms;">
                        <div
                            class="w-16 h-16 bg-slate-800 rounded-2xl flex items-center justify-center text-amber-500 mb-8 group-hover:bg-amber-500 group-hover:text-slate-900 transition-all duration-500 shadow-inner border border-slate-700 group-hover:border-amber-400">
                            <i class="fas fa-file-invoice text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">تقارير فورية</h3>
                        <p class="text-slate-400 leading-relaxed text-base font-medium">اطبع أو حمل تقارير واضحة عن
                            العمال أو العملاء واعرف كل مصروفات المشروع.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="py-24 lg:py-40 px-6 relative overflow-hidden border-t border-slate-200 bg-white">
            <div
                class="absolute top-1/2 right-0 -translate-y-1/2 w-[600px] h-[600px] bg-amber-500/5 rounded-full blur-[150px] pointer-events-none">
            </div>

            <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-16 lg:gap-24 relative z-10">
                <div class="flex-1 reveal-on-scroll">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 border border-slate-200 text-amber-600 text-xs font-bold mb-8 tracking-[0.2em] uppercase">
                        <i class="fas fa-microchip"></i> عن بُنيان
                    </div>
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-[900] text-slate-900 mb-8 leading-[1.3]">
                        نظام بسيط يساعدك <br>على <span
                            class="text-amber-500">إدارة
                            شغلك بثقة</span>.
                    </h2>
                    <p class="text-slate-600 text-lg lg:text-xl mb-12 leading-relaxed font-medium">
                        بُنيان اتعمل مخصوص للمقاولين اللي عايزين نظام واضح يمسك حسابات المشاريع والعمال. بدل الدفاتر
                        والحسابات اليدوية، كل بياناتك هتبقى محفوظة ومنظمة وتقدر ترجع لها في أي وقت.
                    </p>

                    <div class="space-y-6">
                        <div
                            class="flex items-start gap-5 p-6 rounded-2xl glass-panel-light hover:bg-slate-50/80 transition-colors border-l-4 border-l-amber-500 group">
                            <div
                                class="w-14 h-14 shrink-0 rounded-xl bg-slate-100 flex items-center justify-center text-amber-600 text-xl shadow-inner group-hover:bg-amber-100 transition-colors">
                                <i class="fas fa-shield-halved"></i>
                            </div>
                            <div>
                                <h4 class="text-slate-800 font-bold mb-2 text-lg">بياناتك محفوظة</h4>
                                <p class="text-slate-600 text-sm leading-relaxed">كل معلومات العملاء والمشاريع محفوظة
                                    بأمان وممكن ترجع لها في أي وقت.</p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-5 p-6 rounded-2xl glass-panel-light hover:bg-slate-50/80 transition-colors border-l-4 border-l-amber-500 group">
                            <div
                                class="w-14 h-14 shrink-0 rounded-xl bg-slate-100 flex items-center justify-center text-amber-600 text-xl shadow-inner group-hover:bg-amber-100 transition-colors">
                                <i class="fas fa-mobile-screen"></i>
                            </div>
                            <div>
                                <h4 class="text-slate-800 font-bold mb-2 text-lg">تستخدمه من الموبايل</h4>
                                <p class="text-slate-600 text-sm leading-relaxed">تقدر تسجل اليوميات وتراجع الحسابات
                                    مباشرة من الموقع باستخدام الموبايل.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 relative reveal-on-scroll w-full mt-10 lg:mt-0">
                    <div
                        class="relative z-10 rounded-[3rem] lg:rounded-[4rem] overflow-hidden border border-slate-200 aspect-[4/5] md:aspect-[3/4] shadow-[0_0_80px_rgba(245,158,11,0.1)] group">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-white via-white/40 to-transparent z-10 transition-opacity duration-700">
                        </div>
                        <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80"
                            alt="مهندس ومقاول في موقع بناء"
                            class="w-full h-full object-cover grayscale transition-all duration-1000 group-hover:scale-105 group-hover:grayscale-0">

                        <div
                            class="absolute bottom-12 right-6 lg:right-10 z-20 glass-card-light p-5 rounded-3xl flex items-center gap-5 animate-[bounce_4s_infinite]">
                            <div
                                class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-green-600 border border-green-200 text-xl">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <div>
                                <p class="text-slate-800 font-bold text-base mb-1">حسابات واضحة</p>
                                <p class="text-slate-500 text-sm">بدون أخطاء</p>
                            </div>
                        </div>

                        <div
                            class="absolute top-12 left-6 lg:left-10 z-20 glass-card-light p-5 rounded-3xl flex items-center gap-5 animate-[bounce_5s_infinite_reverse]">
                            <div
                                class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 border border-blue-200 text-xl">
                                <i class="fas fa-cloud-arrow-up"></i>
                            </div>
                            <div>
                                <p class="text-slate-800 font-bold text-base mb-1">نسخة احتياطية</p>
                                <p class="text-slate-500 text-sm">محفوظة دائماً</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="absolute -inset-6 border border-slate-200 rounded-[4rem] lg:rounded-[5rem] -z-10 hidden md:block group-hover:border-amber-300 transition-colors duration-1000">
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 border-t border-white/10 pt-24 pb-12 px-6">
        <div class="max-w-7xl mx-auto text-center md:text-right">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16 mb-20">
                <div class="lg:col-span-2">
                    <span
                        class="text-3xl font-black text-white mb-6 flex items-center justify-center md:justify-start gap-3">
                        <i class="fas fa-building-user text-amber-500"></i> بُنيان
                    </span>
                    <p class="text-slate-400 max-w-sm mx-auto md:mx-0 leading-relaxed text-lg">نظام بسيط للمقاولين
                        يساعدك تدير مشاريعك وعمالك وتعرف مصروفاتك بسهولة.</p>
                </div>
                <div>
                    <h4 class="text-white font-black text-lg mb-6 border-b-2 border-amber-500/30 inline-block pb-2">
                        روابط سريعة</h4>
                    <ul class="text-slate-400 space-y-4 font-medium">
                        <li><a href="#workflow" class="hover:text-amber-500 hover:pr-2 transition-all">طريقة
                                الاستخدام</a></li>
                        <li><a href="#features" class="hover:text-amber-500 hover:pr-2 transition-all">المميزات</a></li>
                        <li><a href="#about" class="hover:text-amber-500 hover:pr-2 transition-all">عن بُنيان</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-black text-lg mb-6 border-b-2 border-amber-500/30 inline-block pb-2">
                        التواصل</h4>
                    <ul class="text-slate-400 space-y-4 font-medium">
                        <li><a href="#"
                                class="hover:text-amber-500 flex items-center justify-center md:justify-start gap-3 transition-colors"><i
                                    class="fas fa-envelope text-amber-500/50"></i> الدعم الفني</a></li>
                        <li><a href="#"
                                class="hover:text-amber-500 flex items-center justify-center md:justify-start gap-3 transition-colors"><i
                                    class="fas fa-phone text-amber-500/50"></i> اتصل بنا</a></li>
                        <li><a href="#"
                                class="hover:text-amber-500 flex items-center justify-center md:justify-start gap-3 transition-colors"><i
                                    class="fab fa-whatsapp text-amber-500/50"></i> واتساب</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">© 2026 BONYAN SYSTEM V1.0 - ALL
                    RIGHTS RESERVED.</p>
                <div
                    class="flex flex-row-reverse items-center gap-3 bg-white/5 px-5 py-2.5 rounded-full border border-white/10 hover:border-amber-500/30 transition-colors">
                    <span class="text-slate-400 text-sm font-medium">Developed by Helal</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);
            const tl = gsap.timeline({ defaults: { ease: "power4.out" } });

            tl.from("header", { y: -30, opacity: 0, duration: 1 })
                .from("h1", { y: 40, opacity: 0, duration: 1.2 }, "-=0.6")
                .from("main p", { opacity: 0, y: 20, duration: 0.8 }, "-=0.8")
                .from(".group.relative.max-w-6xl", { scale: 0.95, opacity: 0, y: 50, duration: 1.5 }, "-=0.8");

            const reveals = document.querySelectorAll('.reveal-on-scroll');
            reveals.forEach((el, index) => {
                ScrollTrigger.create({
                    trigger: el,
                    start: "top 85%",
                    onEnter: () => el.classList.add('active')
                });
            });
        });
    </script>
</body>

</html>