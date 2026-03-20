<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'بُنيان') - لوحة التحكم</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Cairo', sans-serif;
            overflow-x: hidden;
            background-color: #f8fafc;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            right: 0;
            width: 0;
            height: 2px;
            background: #f59e0b;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        /* ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        } */

        ::-webkit-scrollbar-thumb {
            background: #f59e0b;
            border-radius: 10px;
        }

        @media (max-width: 768px) {

            .mobile-bottom-nav {
                box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
            }
        }

        .glass-effect {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .custom-shape-divider-bottom-1773705359 {
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .custom-shape-divider-bottom-1773705359 svg {
            position: relative;
            display: block;
            width: calc(163% + 1.3px);
            height: 77px;
        }

        .custom-shape-divider-bottom-1773705359 .shape-fill {
            fill: #FFFFFF;
        }

        @media (max-width: 768px) {
            .hero-section {
                height: auto !important;
                padding-top: 6rem !important;
                padding-bottom: 6rem !important;
            }
        }

        /* Chrome, Safari, Edge */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body class="antialiased selection:bg-amber-500 selection:text-white">

    <header id="main-header" class="fixed top-4 left-0 right-0 z-[100] transition-all duration-500 px-4 md:px-0">
        <div class="max-w-7xl mx-auto glass-effect rounded-2xl md:rounded-3xl px-6 py-3 transition-all duration-500">
            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group cursor-pointer">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-building-user text-slate-900 text-xl"></i>
                    </div>
                    <span class="text-xl md:text-2xl font-black tracking-tight text-white">بُنيان</span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-bold text-slate-300">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active text-white' : 'hover:text-white' }}">الرئيسية</a>
                    <a href="{{ route('projects.index') }}"
                        class="nav-link {{ request()->routeIs('projects.*') ? 'active text-white' : 'hover:text-white' }}">المشاريع</a>
                    <a href="{{ route('workers.index') }}"
                        class="nav-link {{ request()->routeIs('workers.*') ? 'active text-white' : 'hover:text-white' }}">العمال</a>
                    <a href="{{ route('customers.index') }}"
                        class="nav-link {{ request()->routeIs('customers.*') ? 'active text-white' : 'hover:text-white' }}">العملاء</a>
                </nav>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-black text-white">{{ Auth::user()->name }}</div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="text-[9px] text-rose-500 font-bold uppercase hover:text-rose-400 transition-colors">تسجيل
                                    الخروج</button>
                            </form>
                        </div>
                        <div
                            class="w-9 h-9 rounded-lg bg-amber-500 flex items-center justify-center text-slate-900 font-black text-sm ring-2 ring-amber-500/20 ring-offset-2 ring-offset-slate-900">
                            {{ mb_substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <nav
        class="mobile-bottom-nav md:hidden fixed bottom-4 left-4 right-4 bg-slate-900/95 text-white h-16 rounded-2xl flex items-center justify-around z-[100] border border-white/10">
        <a href="{{ route('dashboard') }}"
            class="flex flex-col items-center gap-1 {{ request()->routeIs('dashboard') ? 'text-amber-500' : 'text-slate-400' }}">
            <i class="fas fa-home text-lg"></i>
            <span class="text-[10px] font-bold">الرئيسية</span>
        </a>
        <a href="{{ route('projects.index') }}"
            class="flex flex-col items-center gap-1 {{ request()->routeIs('projects.*') ? 'text-amber-500' : 'text-slate-400' }}">
            <i class="fas fa-briefcase text-lg"></i>
            <span class="text-[10px] font-bold">المشاريع</span>
        </a>
        <a href="{{ route('workers.index') }}"
            class="flex flex-col items-center gap-1 {{ request()->routeIs('workers.*') ? 'text-amber-500' : 'text-slate-400' }}">
            <i class="fas fa-users-gear text-lg"></i>
            <span class="text-[10px] font-bold">العمال</span>
        </a>
        <a href="{{ route('customers.index') }}"
            class="flex flex-col items-center gap-1 {{ request()->routeIs('customers.*') ? 'text-amber-500' : 'text-slate-400' }}">
            <i class="fas fa-user-tie text-lg"></i>
            <span class="text-[10px] font-bold">العملاء</span>
        </a>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-slate-950 border-t border-white/10 pt-24 pb-12 px-6">
        <div class="max-w-7xl mx-auto text-center md:text-right">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16 mb-20">
                <div class="lg:col-span-2">
                    <span
                        class="text-3xl font-black text-white mb-6 flex items-center justify-center md:justify-start gap-3">
                        <i class="fas fa-building-user text-amber-500"></i> بُنيان
                    </span>
                    <p class="text-slate-400 max-w-sm mx-auto md:mx-0 leading-relaxed text-lg">نظام إداري متكامل
                        للمقاولين لإدارة المشاريع، العمال، والتدفقات المالية بكل سهولة ودقة.</p>
                </div>
                <div>
                    <h4 class="text-white font-black text-lg mb-6 border-b-2 border-amber-500/30 inline-block pb-2">
                        روابط سريعة</h4>
                    <ul class="text-slate-400 space-y-4 font-medium">
                        <li><a href="{{ route('dashboard') }}"
                                class="hover:text-amber-500 hover:pr-2 transition-all">لوحة التحكم</a></li>
                        <li><a href="{{ route('projects.index') }}"
                                class="hover:text-amber-500 hover:pr-2 transition-all">إدارة المشاريع</a></li>
                        <li><a href="{{ route('workers.index') }}"
                                class="hover:text-amber-500 hover:pr-2 transition-all">قائمة العمال</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-black text-lg mb-6 border-b-2 border-amber-500/30 inline-block pb-2">
                        الدعم الفني</h4>
                    <ul class="text-slate-400 space-y-4 font-medium">
                        <li><a href="#"
                                class="hover:text-amber-500 flex items-center justify-center md:justify-start gap-3 transition-colors"><i
                                    class="fab fa-whatsapp text-amber-500/50"></i> تواصل عبر واتساب</a></li>
                        <li><a href="#"
                                class="hover:text-amber-500 flex items-center justify-center md:justify-start gap-3 transition-colors"><i
                                    class="fas fa-envelope text-amber-500/50"></i> البريد الإلكتروني</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">© 2026 BONYAN SYSTEM - ALL RIGHTS
                    RESERVED.</p>
                <div
                    class="flex flex-row-reverse items-center gap-3 bg-white/5 px-5 py-2.5 rounded-full border border-white/10">
                    <span class="text-slate-400 text-sm font-medium">Developed by Helal</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script>
        window.addEventListener('scroll', function () {
            const header = document.querySelector('#main-header');
            const innerContainer = header.querySelector('.max-w-7xl');
            if (window.scrollY > 20) {
                header.classList.remove('top-4');
                header.classList.add('top-0', 'px-0');
                innerContainer.classList.remove('rounded-2xl', 'md:rounded-3xl', 'mx-4');
                innerContainer.classList.add('rounded-none', 'max-w-full');
            } else {
                header.classList.add('top-4');
                header.classList.remove('top-0', 'px-0');
                innerContainer.classList.add('rounded-2xl', 'md:rounded-3xl');
                innerContainer.classList.remove('rounded-none', 'max-w-full');
            }
        });
    </script>
    @stack('scripts')
</body>

</html>