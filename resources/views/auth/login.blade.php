<x-auth-layout>
    <x-slot:title>تسجيل الدخول | بُنيان</x-slot>

    <div class="mb-10 text-center">
        <h2 class="text-3xl font-[900] text-slate-900 mb-3">تسجيل الدخول</h2>
        <p class="text-slate-500 font-medium">مرحباً بك، قم بإدخال بياناتك للوصول للمنصة</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5 text-right">
        @csrf

        <div class="space-y-2">
            <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">البريد الإلكتروني</label>
            <div class="relative group">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 group-focus-within:text-amber-500 transition-colors">
                    <i class="fas fa-at text-sm"></i>
                </div>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                    class="w-full pr-12 pl-4 py-3.5 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" 
                    placeholder="name@company.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <div class="flex justify-between items-center px-1">
                <label for="password" class="text-xs font-bold text-slate-500 uppercase tracking-widest">كلمة المرور</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-amber-600 hover:underline font-semibold">فقدت كلمة السر؟</a>
                @endif
            </div>
            <div class="relative group">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 group-focus-within:text-amber-500 transition-colors">
                    <i class="fas fa-shield-lock text-sm"></i>
                </div>
                <input id="password" type="password" name="password" required 
                    class="w-full pr-12 pl-12 py-3.5 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" 
                    placeholder="••••••••">
                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 hover:text-amber-500">
                    <i id="toggleIcon" class="fas fa-eye text-sm"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-start pb-2">
            <label class="flex items-center cursor-pointer group">
                <input type="checkbox" name="remember" class="sr-only peer checkbox-custom">
                <div class="checkbox-icon w-5 h-5 border-2 border-slate-300 rounded bg-white transition-all flex items-center justify-center">
                    <i class="fas fa-check text-[10px] text-white opacity-0 transition-opacity"></i>
                </div>
                <span class="mr-3 text-sm text-slate-600 group-hover:text-slate-900 select-none">تذكرني دائماً</span>
            </label>
        </div>

        <button type="submit" class="w-full btn-primary text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center gap-3">
            <span>دخول للمنصة</span>
            <i class="fas fa-chevron-left text-[10px]"></i>
        </button>

        <div class="relative flex py-4 items-center">
            <div class="flex-grow border-t border-slate-100"></div>
            <span class="flex-shrink mx-4 text-slate-300 text-xs font-bold uppercase tracking-widest">أو</span>
            <div class="flex-grow border-t border-slate-100"></div>
        </div>

        <a href="{{ route('register') }}" class="w-full btn-secondary-outline font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 text-sm">
            <i class="fas fa-user-plus text-xs"></i>
            إنشاء حساب جديد للمؤسسة
        </a>
    </form>
</x-auth-layout>