<x-auth-layout>
    <x-slot:title>استعادة الوصول | بُنيان</x-slot>

    <div class="mb-10 text-center text-right">
        <h2 class="text-3xl font-[900] text-slate-900 mb-4">نسيت كلمة السر؟</h2>
        <p class="text-slate-500 font-medium leading-relaxed">أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة مرور جديدة تمكنك من الدخول مرة أخرى.</p>
    </div>

    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6 text-right">
        @csrf
        <div class="space-y-2">
            <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">البريد الإلكتروني المرتبط بالحساب</label>
            <div class="relative group">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 group-focus-within:text-amber-500 transition-colors">
                    <i class="fas fa-envelope-open-text text-sm"></i>
                </div>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                    class="w-full pr-12 pl-4 py-4 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" placeholder="example@domain.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="w-full btn-primary text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center gap-3">
            <span>إرسال رابط الاستعادة</span>
            <i class="fas fa-paper-plane text-[10px]"></i>
        </button>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-400 hover:text-amber-600 transition-colors">
                <i class="fas fa-arrow-right ml-2 text-[10px]"></i> العودة لتسجيل الدخول
            </a>
        </div>
    </form>
</x-auth-layout>