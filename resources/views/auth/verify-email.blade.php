<x-auth-layout>
    <x-slot:title>تأكيد الحساب | بُنيان</x-slot>

    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-6 text-amber-500 border-2 border-amber-100">
            <i class="fas fa-envelope-circle-check text-3xl"></i>
        </div>
        <h2 class="text-2xl font-[900] text-slate-900 mb-4">تأكيد البريد الإلكتروني</h2>
        <p class="text-slate-500 font-medium leading-relaxed">شكراً لانضمامك إلينا! قبل البدء، يرجى الضغط على الرابط الذي أرسلناه لبريدك الإلكتروني لتفعيل حسابك.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 bg-green-50 border-r-4 border-green-500 text-green-700 text-sm font-bold text-right">
            تم إرسال رابط تفعيل جديد إلى بريدك بنجاح.
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full btn-primary text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center gap-3">
                <span>إعادة إرسال الرابط</span>
                <i class="fas fa-rotate text-xs"></i>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm font-bold text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest">
                تسجيل الخروج
            </button>
        </form>
    </div>
</x-auth-layout>