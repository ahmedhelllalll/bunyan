@extends('layouts.app')

@section('title', 'كشف حساب: ' . $worker->name)

@section('content')
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 text-right">
        <div>
            <nav class="flex mb-4 justify-end gap-2 text-sm font-bold text-slate-500">
                <a href="{{ route('workers.index') }}" class="hover:text-amber-500 transition-colors">العمال</a>
                <span>/</span>
                <span class="text-slate-300">كشف حساب</span>
            </nav>
            <h1 class="text-4xl font-black text-white mb-2">{{ $worker->name }}</h1>
            <p class="text-slate-400">
                <i class="fas fa-tools ml-1 text-amber-500/50"></i> التخصص: {{ $worker->specialty ?? 'عام' }}
                @if($worker->phone)
                    | <i class="fas fa-phone ml-1 mr-3 text-amber-500/50"></i> {{ $worker->phone }}
                @endif
            </p>
        </div>
        
        <div class="glass-card px-8 py-4 rounded-2xl border-r-4 border-amber-500">
            <span class="text-slate-400 text-xs font-bold block mb-1 italic">إجمالي المستحقات المسحوبة</span>
            <span class="text-3xl font-black text-white tracking-tighter">
                {{ number_format($worker->laborLogs->sum('amount'), 2) }} <small class="text-sm text-amber-500 italic">ج.م</small>
            </span>
        </div>
    </div>

    <div class="glass-card rounded-[2rem] overflow-hidden border border-white/5">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10 italic">
                    <th class="p-6 text-slate-400 font-bold uppercase text-xs tracking-widest">التاريخ</th>
                    <th class="p-6 text-slate-400 font-bold uppercase text-xs tracking-widest">المشروع / الموقع</th>
                    <th class="p-6 text-slate-400 font-bold uppercase text-xs tracking-widest text-center">المبلغ</th>
                    <th class="p-6 text-slate-400 font-bold uppercase text-xs tracking-widest">البيان</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($worker->laborLogs as $log)
                    <tr class="hover:bg-white/[0.02] transition-colors">
                        <td class="p-6 text-slate-300 font-medium whitespace-nowrap">
                            {{ $log->log_date }}
                        </td>
                        <td class="p-6">
                            <a href="{{ route('projects.show', $log->project) }}" class="text-amber-500 font-bold hover:underline">
                                <i class="fas fa-external-link-alt text-[10px] ml-1 opacity-50"></i>
                                {{ $log->project->name }}
                            </a>
                        </td>
                        <td class="p-6 text-center">
                            <span class="font-black text-white text-lg tracking-tighter">{{ number_format($log->amount, 2) }}</span>
                        </td>
                        <td class="p-6 text-slate-400 text-sm">
                            {{ $log->description ?? '---' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-24 text-center">
                            <div class="opacity-20 mb-4">
                                <i class="fas fa-file-invoice-dollar text-6xl text-white"></i>
                            </div>
                            <p class="text-slate-600 font-bold text-lg">لا يوجد أي يوميات مسجلة لهذا العامل بعد.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection