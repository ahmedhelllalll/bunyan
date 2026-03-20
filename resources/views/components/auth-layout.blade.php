<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'بُنيان لإدارة المقاولات' }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Cairo', sans-serif; min-height: 100vh; background-color: #f8fafc; margin: 0; }
        @media (min-width: 1024px) { body { overflow: hidden; } }
        .bg-construction {
            background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.95)), 
                        url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&q=80&w=1000');
            background-size: cover; background-position: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.4s ease;
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.08); border-color: rgba(245, 158, 11, 0.4); transform: translateY(-5px);
        }
        .input-custom { transition: all 0.3s ease; border: 1.5px solid #e2e8f0; }
        .input-custom:focus { border-color: #f59e0b; background-color: #fff; box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1); }
        .btn-primary { background: #0f172a; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-primary:hover { background: #1e293b; box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.3); transform: translateY(-1px); }
        .btn-secondary-outline { border: 1.5px solid #cbd5e1; color: #475569; transition: all 0.3s ease; }
        .btn-secondary-outline:hover { border-color: #f59e0b; color: #f59e0b; background: rgba(245, 158, 11, 0.02); }
        .fade-in { animation: fadeIn 0.8s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .checkbox-custom:checked + .checkbox-icon { background-color: #f59e0b !important; border-color: #f59e0b !important; }
        .checkbox-custom:checked + .checkbox-icon i { opacity: 1 !important; }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <div class="hidden lg:flex lg:w-1/2 xl:w-5/12 bg-construction relative items-center justify-center p-12 text-white shadow-2xl z-20">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 w-full max-w-md fade-in text-right">
                <div class="mb-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-amber-500 rounded-2xl mb-8 shadow-2xl rotate-3">
                        <i class="fas fa-hard-hat text-4xl text-slate-900"></i>
                    </div>
                    <h1 class="text-7xl font-[900] mb-6 tracking-tight">بُنيان</h1>
                    <p class="text-2xl text-slate-300 font-light leading-relaxed">
                        الجيل القادم لإدارة <span class="text-amber-500 font-bold">المشاريع الإنشائية</span> باحترافية.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="glass-card p-5 rounded-2xl flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-amber-500/20 flex items-center justify-center border border-amber-500/30">
                            <i class="fas fa-chart-pie text-amber-500"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-1">ذكاء الأعمال</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">تقارير لحظية تساعدك في اتخاذ القرار المناسب في الوقت المناسب.</p>
                        </div>
                    </div>

                    <div class="glass-card p-5 rounded-2xl flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-amber-500/20 flex items-center justify-center border border-amber-500/30">
                            <i class="fas fa-users-gear text-amber-500"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-1">إدارة الموارد</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">تحكم كامل في العمالة، المعدات، والمواد الخام من مكان واحد.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col items-center justify-center p-6 sm:p-12 bg-white relative">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-amber-500 lg:hidden"></div>
            <i class="fas fa-compass-drafting absolute -bottom-16 -left-16 text-slate-50 text-[15rem] md:text-[25rem] -rotate-12 pointer-events-none select-none opacity-60"></i>

            <div class="w-full max-w-[400px] z-10 fade-in" style="animation-delay: 0.1s;">
                {{ $slot }}
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>