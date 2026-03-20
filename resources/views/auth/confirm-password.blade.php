<x-auth-layout>
    <x-slot:title>تأكيد الهوية | بُنيان</x-slot>

    <div class="mb-6 md:mb-10 text-center px-4">
        <h2 class="text-2xl md:text-3xl font-[900] text-slate-900 mb-2 md:mb-4">تأكيد كلمة المرور</h2>
        <p class="text-sm md:text-base text-slate-500 font-medium leading-relaxed max-w-xs mx-auto">
            هذه منطقة آمنة. يرجى تأكيد كلمة المرور الخاصة بك للمتابعة.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" 
          class="space-y-5 md:space-y-6 text-right max-w-md mx-auto px-4"
          x-data="{ 
            password: '', 
            loading: false,
            get isValid() { return this.password.length >= 8 } 
          }"
          @submit="if(isValid) loading = true">
        @csrf

        <div class="space-y-2">
            <label for="password" class="block text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">
                كلمة المرور الحالية
            </label>
            
            <div class="relative group">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 transition-colors duration-300"
                     :class="password.length > 0 ? (isValid ? 'text-emerald-500' : 'text-rose-500') : 'text-slate-400 group-focus-within:text-amber-500'">
                    <i class="fas" :class="isValid ? 'fa-check-circle' : 'fa-lock'"></i>
                </div>

                <input id="password" type="password" name="password" required
                    x-model="password"
                    :disabled="loading"
                    class="w-full pr-12 pl-4 py-3.5 md:py-4 rounded-xl bg-slate-50 outline-none text-base text-slate-900 border-2 transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed" 
                    :class="password.length > 0 ? (isValid ? 'border-emerald-100 focus:border-emerald-500' : 'border-rose-100 focus:border-rose-500') : 'border-transparent focus:border-amber-500'"
                    placeholder="••••••••">
            </div>

            <p x-show="password.length > 0 && !isValid" 
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="opacity-0 -translate-y-1"
               class="text-[11px] md:text-xs text-rose-500 font-bold mt-2 mr-1">
                كلمة المرور يجب أن لا تقل عن 8 رموز
            </p>

            @if ($errors->has('password'))
                <p class="text-[11px] md:text-xs text-rose-600 font-bold mt-2 mr-1">
                    <i class="fas fa-exclamation-triangle ml-1"></i> كلمة المرور غير صحيحة.
                </p>
            @endif
        </div>

        <button type="submit" 
                class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3.5 md:py-4 rounded-xl shadow-lg flex items-center justify-center gap-3 transition-all active:scale-[0.98] disabled:opacity-60 disabled:cursor-not-allowed"
                :disabled="!isValid || loading">
            
            <span x-text="loading ? 'جاري التحقق...' : 'تأكيد الدخول'"></span>

            <template x-if="!loading">
                <i class="fas fa-shield-check text-xs"></i>
            </template>
            <template x-if="loading">
                <i class="fas fa-circle-notch fa-spin text-sm"></i>
            </template>
        </button>

        @if (Route::has('password.request'))
            <div class="text-center mt-4 md:mt-6" x-show="!loading">
                <a href="{{ route('password.request') }}" class="text-xs md:text-sm font-bold text-slate-400 hover:text-amber-600 transition-colors inline-block py-2">
                    نسيت كلمة المرور؟
                </a>
            </div>
        @endif
    </form>
</x-auth-layout>