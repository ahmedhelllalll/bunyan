@extends('layouts.app')

@section('title', 'إضافة يومية جديدة | بـُنيان')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div class="text-right">
                <h1 class="text-3xl font-black text-white tracking-tight italic">إضافة <span class="text-amber-500">حركة مالية</span></h1>
                <p class="text-slate-500 text-sm font-medium">تسجيل مصروفات العمالة واليوميات للمشاريع</p>
            </div>
            <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-2xl bg-white/5 border border-white/10 text-slate-400 hover:text-white transition-all flex items-center gap-2 font-bold text-sm group">
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                العودة للرئيسية
            </a>
        </div>

        <form action="{{ route('daily-logs.store') }}" method="POST" class="glass-card p-8 md:p-12 rounded-[2.5rem] border border-white/5 shadow-2xl relative overflow-hidden group">
            @csrf
            
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10 text-right">
                
                <div class="space-y-3">
                    <label class="block text-slate-400 font-black text-xs uppercase tracking-widest mr-2">المشروع المستهدف</label>
                    <div class="relative">
                        <select name="project_id" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-white appearance-none focus:outline-none focus:border-amber-500/50 focus:ring-4 focus:ring-amber-500/10 transition-all cursor-pointer font-bold">
                            <option value="" disabled selected>اختر المشروع...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute left-5 top-1/2 -translate-y-1/2 text-slate-600 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-slate-400 font-black text-xs uppercase tracking-widest mr-2">اسم العامل / الصنايعي</label>
                    <div class="relative">
                        <select name="worker_id" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-white appearance-none focus:outline-none focus:border-amber-500/50 focus:ring-4 focus:ring-amber-500/10 transition-all cursor-pointer font-bold">
                            <option value="" disabled selected>اختر العامل...</option>
                            @foreach($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-user-hard-hat absolute left-5 top-1/2 -translate-y-1/2 text-slate-600 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-slate-400 font-black text-xs uppercase tracking-widest mr-2">المبلغ المنصرف (ج.م)</label>
                    <div class="relative">
                        <input type="number" name="amount" required placeholder="0.00" step="0.01"
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-white placeholder:text-slate-700 focus:outline-none focus:border-amber-500/50 focus:ring-4 focus:ring-amber-500/10 transition-all font-mono text-xl font-black">
                        <i class="fas fa-coins absolute left-5 top-1/2 -translate-y-1/2 text-amber-500/30"></i>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-slate-400 font-black text-xs uppercase tracking-widest mr-2">تاريخ العملية</label>
                    <div class="relative">
                        <input type="date" name="log_date" value="{{ date('Y-m-d') }}" required
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-amber-500/50 focus:ring-4 focus:ring-amber-500/10 transition-all font-bold">
                        <i class="fas fa-calendar-day absolute left-5 top-1/2 -translate-y-1/2 text-slate-600 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-3">
                    <label class="block text-slate-400 font-black text-xs uppercase tracking-widest mr-2">تفاصيل إضافية (اختياري)</label>
                    <textarea name="notes" rows="3" placeholder="مثلاً: يومية مبيض محارة، توريد رمل..."
                              class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-white placeholder:text-slate-700 focus:outline-none focus:border-amber-500/50 focus:ring-4 focus:ring-amber-500/10 transition-all font-medium resize-none"></textarea>
                </div>
            </div>

            <div class="mt-12 flex justify-center">
                <button type="submit" class="group relative px-12 py-5 bg-amber-500 rounded-2xl font-black text-slate-900 overflow-hidden transition-all hover:scale-105 active:scale-95 shadow-xl shadow-amber-500/20">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity"></div>
                    <div class="relative z-10 flex items-center gap-3">
                        <i class="fas fa-save text-lg"></i>
                        <span>حفظ العملية المالية</span>
                    </div>
                </button>
            </div>
        </form>

        <div class="mt-8 flex items-center justify-center gap-3 text-slate-600 italic">
            <i class="fas fa-info-circle text-xs"></i>
            <p class="text-[11px] font-bold uppercase tracking-widest">سيتم تحديث ميزانية المشروع تلقائياً بعد الحفظ</p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // دخول أنيميشن احترافي للفورم
    gsap.from("form", {
        opacity: 0,
        scale: 0.95,
        y: 40,
        duration: 1,
        ease: "expo.out"
    });

    // تمييز الحقل النشط
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            gsap.to(input.parentElement, { scale: 1.02, duration: 0.3 });
        });
        input.addEventListener('blur', () => {
            gsap.to(input.parentElement, { scale: 1, duration: 0.3 });
        });
    });
</script>
@endpush