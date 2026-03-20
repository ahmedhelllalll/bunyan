@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 text-right">
        <div>
            <nav class="flex mb-4 justify-end gap-2 text-sm font-bold text-slate-500">
                <a href="{{ route('projects.index') }}" class="hover:text-amber-500 transition-colors">المشاريع</a>
                <span>/</span>
                <span class="text-slate-300">{{ $project->name }}</span>
            </nav>
            <h1 class="text-4xl font-black text-white mb-2">{{ $project->name }}</h1>
            <p class="text-slate-400">
                <i class="fas fa-user-tie ml-1 text-amber-500/50"></i> العميل: {{ $project->customer->name }} 
                | <i class="fas fa-map-marker-alt ml-1 mr-3 text-amber-500/50"></i> الموقع: {{ $project->location ?? 'غير محدد' }}
            </p>
        </div>
        
        <div class="glass-card px-8 py-4 rounded-2xl border-r-4 border-amber-500">
            <span class="text-slate-400 text-xs font-bold block mb-1 italic">إجمالي المصاريف</span>
            <span class="text-3xl font-black text-white tracking-tighter">
                {{ number_format($project->laborLogs->sum('amount'), 2) }} <small class="text-sm text-amber-500 italic">ج.م</small>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-green-500/10 border border-green-500/20 text-green-400 text-sm font-bold">
            <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-1">
            <div class="glass-card p-6 rounded-[2rem] sticky top-8 border border-white/5">
                <h3 class="text-xl font-black text-white mb-6 border-b border-white/5 pb-4 text-right">تسجيل يومية/مصروف</h3>
                <form action="{{ route('labor-logs.store') }}" method="POST" class="flex flex-col gap-5 text-right">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-amber-500 font-bold text-sm mr-2 italic">التاريخ</label>
                        <input type="date" name="log_date" value="{{ date('Y-m-d') }}" class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:border-amber-500 outline-none text-white transition-all" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-amber-500 font-bold text-sm mr-2 italic">الصنايعي (اختياري)</label>
                        <select name="worker_id" class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:border-amber-500 outline-none text-white appearance-none transition-all cursor-pointer">
                            <option value="" class="bg-slate-900 text-white italic">مصروف عام (بدون اسم)</option>
                            @foreach($workers as $worker)
                                <option value="{{ $worker->id }}" class="bg-slate-900 text-white">{{ $worker->name }} ({{ $worker->specialty }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-amber-500 font-bold text-sm mr-2 italic">المبلغ (جنية)</label>
                        <input type="number" step="0.01" name="amount" placeholder="0.00" class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:border-amber-500 outline-none text-white transition-all font-mono" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-amber-500 font-bold text-sm mr-2 italic">بيان المصروف</label>
                        <textarea name="description" placeholder="يومية نقاشين / شراء رمل.." rows="2" class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:border-amber-500 outline-none text-white transition-all"></textarea>
                    </div>

                    <button type="submit" class="bg-white text-slate-900 font-black py-4 rounded-xl hover:bg-amber-500 transition-all flex items-center justify-center gap-2 mt-2 shadow-lg hover:scale-[1.02] active:scale-95 transition-transform">
                        <i class="fas fa-save"></i> حفظ السجل
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="glass-card rounded-[2rem] overflow-hidden border border-white/5">
                <table class="w-full text-right">
                    <thead>
                        <tr class="bg-white/5 border-b border-white/10 italic">
                            <th class="p-5 text-slate-400 font-bold text-xs uppercase tracking-widest">التاريخ</th>
                            <th class="p-5 text-slate-400 font-bold text-xs uppercase tracking-widest">الصنايعي / البيان</th>
                            <th class="p-5 text-slate-400 font-bold text-xs uppercase tracking-widest text-center">المبلغ</th>
                            <th class="p-5 text-slate-400 font-bold text-xs uppercase tracking-widest text-left">حذف</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($project->laborLogs as $log)
                            <tr class="hover:bg-white/[0.01] transition-colors">
                                <td class="p-5 text-slate-300 font-medium whitespace-nowrap">{{ $log->log_date }}</td>
                                <td class="p-5">
                                    <div class="flex flex-col gap-1">
                                        @if($log->worker)
                                            <span class="text-amber-500 font-bold text-sm flex items-center gap-1">
                                                <i class="fas fa-user-cog text-[10px]"></i> {{ $log->worker->name }}
                                            </span>
                                        @endif
                                        <span class="text-white font-medium">{{ $log->description ?? 'بدون بيان' }}</span>
                                    </div>
                                </td>
                                <td class="p-5 text-center">
                                    <span class="font-black text-white text-lg tracking-tighter">{{ number_format($log->amount, 2) }}</span>
                                </td>
                                <td class="p-5 text-left">
                                    <form action="{{ route('labor-logs.destroy', $log) }}" method="POST" onsubmit="return confirm('هل تريد حذف هذا السجل؟')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-red-500/5 text-red-500/40 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                                            <i class="fas fa-times-circle text-xs"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-20 text-center text-slate-600 font-black italic">
                                    <i class="fas fa-receipt block text-4xl mb-4 opacity-20"></i>
                                    لا توجد مصاريف مسجلة لهذا الموقع بعد..
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection