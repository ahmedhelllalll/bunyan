@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')

    <section class="hero-section relative w-full bg-[#0f172a] md:h-[90vh] flex items-center">
        <div class="custom-shape-divider-bottom-1773705359">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                    class="shape-fill"></path>
            </svg>
        </div>

        <div
            class="absolute top-0 right-1/4 w-64 md:w-96 h-64 md:h-96 bg-amber-500/10 rounded-full mix-blend-screen filter blur-[80px] md:blur-[120px] animate-pulse">
        </div>
        <div class="absolute bottom-0 left-1/4 w-64 md:w-96 h-64 md:h-96 bg-blue-500/10 rounded-full mix-blend-screen filter blur-[80px] md:blur-[120px] animate-pulse"
            style="animation-delay: 2s;"></div>

        <div class="max-w-7xl mx-auto px-6 w-full relative z-20">
            <div class="mb-10 md:mb-14 text-center reveal-on-scroll">
                <h1 class="text-3xl md:text-5xl font-black text-white mb-4 md:mb-6 leading-tight tracking-tight">
                    مرحباً بعودتك، <span
                        class="text-transparent bg-clip-text bg-gradient-to-l from-amber-400 to-amber-600 drop-shadow-lg">{{ Auth::user()->name }}</span>
                </h1>
                <p
                    class="text-slate-400 mx-auto text-center text-base md:text-lg max-w-2xl leading-relaxed font-medium px-4">
                    لديك الكثير لإنجازه اليوم. إليك الأدوات السريعة لإدارة المشاريع، الفنيين، والمهام الأساسية بضغطة واحدة.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-5 reveal-on-scroll">
                {{-- تسجيل يومية --}}
                <a href="{{ route('labor-logs.index') }}"
                    class="group p-5 md:p-6 rounded-[1.5rem] md:rounded-[2rem] bg-white/5 border border-white/10 hover:border-amber-500/50 hover:bg-white/10 backdrop-blur-xl transition-all duration-500 text-center flex flex-col items-center justify-center hover:-translate-y-2">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mb-4 rounded-xl md:rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-slate-900 shadow-lg shadow-amber-500/30 group-hover:scale-110 transition-transform">
                        <i class="fas fa-calendar-check text-xl md:text-2xl"></i>
                    </div>
                    <span class="block text-white font-bold text-xs md:text-sm tracking-wide">تسجيل يومية</span>
                </a>

                <a href="{{ route('workers.index') }}"
                    class="group p-5 md:p-6 rounded-[1.5rem] md:rounded-[2rem] bg-white/5 border border-white/10 hover:border-blue-500/50 hover:bg-white/10 backdrop-blur-xl transition-all duration-500 text-center flex flex-col items-center justify-center hover:-translate-y-2">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mb-4 rounded-xl md:rounded-2xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-plus text-xl md:text-2xl"></i>
                    </div>
                    <span class="block text-white font-bold text-xs md:text-sm tracking-wide">إضافة فني جديد</span>
                </a>

                <a href="{{ route('projects.create') }}"
                    class="group p-5 md:p-6 rounded-[1.5rem] md:rounded-[2rem] bg-white/5 border border-white/10 hover:border-emerald-500/50 hover:bg-white/10 backdrop-blur-xl transition-all duration-500 text-center flex flex-col items-center justify-center hover:-translate-y-2">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mb-4 rounded-xl md:rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform">
                        <i class="fas fa-project-diagram text-xl md:text-2xl"></i>
                    </div>
                    <span class="block text-white font-bold text-xs md:text-sm tracking-wide">مشروع جديد</span>
                </a>

                {{-- العملاء --}}
                <a href="{{ route('customers.index') }}"
                    class="group p-5 md:p-6 rounded-[1.5rem] md:rounded-[2rem] bg-white/5 border border-white/10 hover:border-purple-500/50 hover:bg-white/10 backdrop-blur-xl transition-all duration-500 text-center flex flex-col items-center justify-center hover:-translate-y-2">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mb-4 rounded-xl md:rounded-2xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-xl md:text-2xl"></i>
                    </div>
                    <span class="block text-white font-bold text-xs md:text-sm tracking-wide">العملاء</span>
                </a>

                {{-- إنشاء تقرير --}}
                <a href="#"
                    class="group p-5 md:p-6 rounded-[1.5rem] md:rounded-[2rem] bg-white/5 border border-white/10 hover:border-red-500/50 hover:bg-white/10 backdrop-blur-xl transition-all duration-500 text-center flex flex-col items-center justify-center col-span-2 lg:col-span-1 hover:-translate-y-2">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mb-4 rounded-xl md:rounded-2xl bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center text-white shadow-lg shadow-red-500/30 group-hover:scale-110 transition-transform">
                        <i class="fas fa-file-invoice text-xl md:text-2xl"></i>
                    </div>
                    <span class="block text-white font-bold text-xs md:text-sm tracking-wide">إنشاء تقرير</span>
                </a>
            </div>
        </div>
    </section>

    <section class="w-full bg-white relative z-30 pt-10 pb-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-10 reveal-on-scroll">
                <h2 class="text-2xl md:text-3xl font-black text-slate-800">الملخص والإحصائيات</h2>
                <p class="text-slate-500 mt-2 text-base md:text-lg">نظرة عامة على أداء المؤسسة</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16 reveal-on-scroll">
                {{-- إحصائية المشاريع --}}
                <div
                    class="group bg-white p-6 md:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 hover:-translate-y-2 transition-all duration-500 relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-24 h-24 bg-amber-50 rounded-bl-full -z-10 group-hover:scale-125 transition-transform duration-700">
                    </div>
                    <div class="flex justify-between items-start mb-6">
                        <div
                            class="w-14 h-14 rounded-2xl bg-amber-100/50 flex items-center justify-center text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-all duration-500">
                            <i class="fas fa-hard-hat text-xl"></i>
                        </div>
                    </div>
                    <p class="text-slate-500 text-xs font-bold mb-1">إجمالي المشاريع</p>
                    <div class="flex items-baseline gap-2">
                        <p class="text-4xl font-black text-slate-800 tracking-tight">{{ $projects_count ?? 0 }}</p>
                        <span class="text-xs font-medium text-slate-400">مشروع</span>
                    </div>
                </div>

                {{-- إحصائية الفنيين --}}
                <div
                    class="group bg-white p-6 md:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 hover:-translate-y-2 transition-all duration-500 relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-10 group-hover:scale-125 transition-transform duration-700">
                    </div>
                    <div class="flex justify-between items-start mb-6">
                        <div
                            class="w-14 h-14 rounded-2xl bg-blue-100/50 flex items-center justify-center text-blue-600 group-hover:bg-blue-500 group-hover:text-white transition-all duration-500">
                            <i class="fas fa-users-gear text-xl"></i>
                        </div>
                    </div>
                    <p class="text-slate-500 text-xs font-bold mb-1">إجمالي الفنيين</p>
                    <div class="flex items-baseline gap-2">
                        <p class="text-4xl font-black text-slate-800 tracking-tight">{{ $workers_count ?? 0 }}</p>
                        <span class="text-xs font-medium text-slate-400">فني</span>
                    </div>
                </div>

                {{-- إحصائية العملاء --}}
                <div
                    class="group bg-white p-6 md:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 hover:-translate-y-2 transition-all duration-500 relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-bl-full -z-10 group-hover:scale-125 transition-transform duration-700">
                    </div>
                    <div class="flex justify-between items-start mb-6">
                        <div
                            class="w-14 h-14 rounded-2xl bg-emerald-100/50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-500">
                            <i class="fas fa-user-tie text-xl"></i>
                        </div>
                    </div>
                    <p class="text-slate-500 text-xs font-bold mb-1">إجمالي العملاء</p>
                    <div class="flex items-baseline gap-2">
                        <p class="text-4xl font-black text-slate-800 tracking-tight">{{ $customers_count ?? 0 }}</p>
                        <span class="text-xs font-medium text-slate-400">عميل</span>
                    </div>
                </div>

                {{-- إحصائية المصروفات --}}
                <div
                    class="group bg-white p-6 md:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 hover:-translate-y-2 transition-all duration-500 relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-24 h-24 bg-rose-50 rounded-bl-full -z-10 group-hover:scale-125 transition-transform duration-700">
                    </div>
                    <div class="flex justify-between items-start mb-6">
                        <div
                            class="w-14 h-14 rounded-2xl bg-rose-100/50 flex items-center justify-center text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-all duration-500">
                            <i class="fas fa-wallet text-xl"></i>
                        </div>
                    </div>
                    <p class="text-slate-500 text-xs font-bold mb-1">مصروفات الشهر</p>
                    <div class="flex items-baseline gap-2">
                        <p class="text-4xl font-black text-slate-800 tracking-tight">
                            {{ number_format($monthly_expenses ?? 0) }}</p>
                        <span class="text-xs font-medium text-slate-400">ج.م</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 reveal-on-scroll">
                {{-- المشاريع النشطة --}}
                <div class="bg-white rounded-[2rem] p-6 md:p-8 border border-slate-100 shadow-xl shadow-slate-200/30">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl md:text-2xl font-black text-slate-800 flex items-center gap-3">
                            <span class="w-1.5 h-6 bg-amber-500 rounded-full"></span>
                            المشاريع النشطة
                        </h2>
                        <a href="{{ route('projects.index') }}"
                            class="text-xs font-bold text-amber-600 bg-amber-50 px-4 py-2 rounded-full transition-colors hover:bg-amber-100">الكل</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recent_projects ?? [] as $project)
                            <div onclick="window.location='{{ route('projects.show', $project->id) }}'"
                                class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-lg transition-all duration-300 group cursor-pointer">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-amber-600 shadow-sm group-hover:bg-amber-50 transition-colors">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-sm md:text-base">{{ $project->name }}</h3>
                                        <p class="text-[10px] md:text-xs text-slate-500 mt-0.5">العميل:
                                            {{ $project->customer->name ?? 'غير محدد' }}</p>
                                    </div>
                                </div>
                                <span
                                    class="px-3 py-1 rounded-full {{ $project->status == 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }} text-[10px] font-bold">
                                    {{ $project->status_label ?? 'نشط' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-center text-slate-400 py-4 text-sm">لا توجد مشاريع نشطة حالياً</p>
                        @endforelse
                    </div>
                </div>

                {{-- آخر الفنيين المضافين - تم التعديل لعرض الأجر الجديد --}}
                <div class="bg-white rounded-[2rem] p-6 md:p-8 border border-slate-100 shadow-xl shadow-slate-200/30">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl md:text-2xl font-black text-slate-800 flex items-center gap-3">
                            <span class="w-1.5 h-6 bg-slate-800 rounded-full"></span>
                            آخر الفنيين المنضمين
                        </h2>
                        <a href="{{ route('workers.index') }}"
                            class="text-xs font-bold text-slate-600 bg-slate-100 px-4 py-2 rounded-full transition-colors hover:bg-slate-200">الكل</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recent_workers ?? [] as $worker)
                            <div onclick="window.location='{{ route('workers.show', $worker->id) }}'"
                                class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-lg transition-all duration-300 cursor-pointer group">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-black shadow-md">
                                        {{ mb_substr($worker->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-sm md:text-base">{{ $worker->name }}</h3>
                                        {{-- عرض المسمى الوظيفي والأجر المحدث --}}
                                        <p class="text-[10px] md:text-xs text-slate-500 mt-0.5">
                                            {{ $worker->job_title }} - 
                                            <span class="text-emerald-600 font-bold">
                                                {{ number_format($worker->wage, 2) }} ج.م / يوم
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-center bg-white px-3 py-1.5 rounded-xl border border-slate-100 shadow-sm">
                                    <span class="block text-[9px] text-slate-400 font-medium">اتصال</span>
                                    <span class="block text-xs font-black text-slate-700">{{ $worker->phone }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-slate-400 py-4 text-sm">لم يتم إضافة فنيين بعد</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reveals = document.querySelectorAll('.reveal-on-scroll');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            reveals.forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = `all 0.6s cubic-bezier(0.22, 1, 0.36, 1) ${index * 0.1}s`;
                observer.observe(el);
            });
        });
    </script>
@endpush