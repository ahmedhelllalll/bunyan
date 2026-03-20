<x-auth-layout>
    <x-slot:title>تحديث كلمة السر | بُنيان</x-slot>

    <div class="mb-8 text-center">
        <h2 class="text-3xl font-[900] text-slate-900 mb-3">كلمة مرور جديدة</h2>
        <p class="text-slate-500 font-medium">قم بتعيين كلمة مرور قوية لحماية بيانات مؤسستك</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5 text-right">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="space-y-2">
            <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">البريد الإلكتروني</label>
            <input id="email" type="email" name="email" :value="old('email', $request->email)" required readonly 
                class="w-full px-4 py-3 rounded-xl bg-slate-100 border-1.5 border-slate-200 outline-none text-slate-500 font-bold cursor-not-allowed">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="space-y-2">
            <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">كلمة المرور الجديدة</label>
            <input id="password" type="password" name="password" required autofocus 
                class="w-full px-4 py-3 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="space-y-2">
            <label for="password_confirmation" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mr-1">تأكيد كلمة المرور</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required 
                class="w-full px-4 py-3 rounded-xl bg-slate-50 input-custom outline-none text-slate-900" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit" class="w-full btn-primary text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center gap-3 mt-4">
            <span>تحديث كلمة السر</span>
            <i class="fas fa-lock-open text-[10px]"></i>
        </button>
    </form>
</x-auth-layout>