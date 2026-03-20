<x-auth-layout>
    <x-slot:title>إنشاء حساب جديد | بُنيان</x-slot>

    <div class="mb-8 text-center">
        <h2 class="text-3xl font-[900] text-slate-900 mb-3">إنشاء حساب</h2>
        <p class="text-slate-500 font-medium">ابدأ بإدارة مشاريعك الإنشائية بذكاء</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4 text-right">
        @csrf

        <div class="space-y-1.5">
            <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">الاسم الكامل</label>
            <div class="relative group">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 group-focus-within:text-amber-500 transition-colors">
                    <i class="fas fa-user text-sm"></i>
                </div>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus 
                    class="w-full pr-12 pl-4 py-3 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" placeholder="الاسم ثلاثي">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">البريد الإلكتروني</label>
            <div class="relative group">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 group-focus-within:text-amber-500 transition-colors">
                    <i class="fas fa-at text-sm"></i>
                </div>
                <input id="email" type="email" name="email" :value="old('email')" required 
                    class="w-full pr-12 pl-4 py-3 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" placeholder="mail@company.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">كلمة المرور</label>
                <input id="password" type="password" name="password" required 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" placeholder="••••••••">
            </div>
            <div class="space-y-1.5">
                <label for="password_confirmation" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">تأكيد الكلمة</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" placeholder="••••••••">
            </div>
        </div>
        <x-input-error :messages="$errors->get('password')" class="mt-1" />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />

        <button type="submit" class="w-full btn-primary text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center gap-3 mt-4">
            <span>تسجيل المؤسسة</span>
            <i class="fas fa-chevron-left text-[10px]"></i>
        </button>

        <p class="text-center pt-4 text-sm font-bold text-slate-500">
            لديك حساب بالفعل؟ 
            <a href="{{ route('login') }}" class="text-amber-600 hover:underline">سجل دخولك</a>
        </p>
    </form>
</x-auth-layout>    