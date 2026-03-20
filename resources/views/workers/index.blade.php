@extends('layouts.app')

@section('title', 'إدارة الفنيين والعمال')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="min-h-screen bg-[#f8fafc] text-slate-800 font-['Cairo'] rtl pb-20" dir="rtl">
        <section class="relative pt-32 px-4 md:px-10">
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <span
                            class="inline-block px-4 py-1.5 bg-amber-50 text-amber-600 rounded-full text-xs font-bold mb-3 border border-amber-100">في
                            مكان واحد نظم حساباتك</span>
                        <h1 class="text-4xl font-black text-slate-900 mb-2 tracking-tight">إدارة <span
                                class="text-amber-500">الفنيين</span></h1>
                        <p class="text-slate-500 font-medium">إدارة بيانات الفنيين المتخصيين و العماله الخاصه بك </p>
                    </div>
                    <button onclick="openModal('createWorkerModal')"
                        class="bg-slate-900 hover:bg-amber-500 text-white px-8 py-4 rounded-2xl font-bold transition-all shadow-xl shadow-slate-200 flex items-center justify-center gap-3 active:scale-95 group hover:-translate-y-1">
                        <i class="fas fa-plus-circle text-lg transition-transform group-hover:rotate-90"></i>
                        <span>إضافة فني جديد</span>
                    </button>
                </div>

                <div
                    class="bg-white/70 backdrop-blur-md p-5 rounded-[2rem] shadow-sm border border-slate-200/60 mb-8 relative">
                    <form action="{{ route('workers.index') }}" method="GET" class="relative z-10" id="filter-form">
                        <div class="flex flex-col lg:flex-row gap-4">
                            <div class="relative flex-[2]">
                                <i class="fas fa-search absolute right-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="ابحث بالاسم، التخصص، أو الهاتف..."
                                    class="w-full bg-white border border-slate-200 rounded-2xl pr-12 pl-5 py-4 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none transition-all font-bold placeholder:font-medium placeholder:text-slate-400">
                            </div>

                            <div class="flex flex-1 gap-3">
                                <div class="relative flex-1" id="custom-select-container">
                                    <input type="hidden" name="sort" id="sort-input"
                                        value="{{ request('sort', 'latest') }}">
                                    <button type="button" onclick="toggleDropdown()"
                                        class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none transition-all font-bold text-slate-600 flex items-center justify-between cursor-pointer group">
                                        <div class="flex items-center gap-3">
                                            <i class="fas fa-filter text-amber-500 text-sm"></i>
                                            <span id="selected-text" class="text-sm">
                                                @if(request('sort') == 'oldest') الأقدم أولاً
                                                @elseif(request('sort') == 'alpha') أبجدياً (أ-ي)
                                                @else الأحدث أولاً
                                                @endif
                                            </span>
                                        </div>
                                        <i class="fas fa-chevron-down text-slate-400 text-[10px] transition-transform duration-300"
                                            id="dropdown-icon"></i>
                                    </button>

                                    <div id="dropdown-menu"
                                        class="absolute z-50 w-full mt-3 bg-white border border-slate-100 rounded-2xl shadow-2xl opacity-0 invisible transform -translate-y-4 transition-all duration-300 overflow-hidden">
                                        <ul class="p-2 text-sm font-bold text-slate-600">
                                            <li>
                                                <button type="button" onclick="selectOption('latest', 'الأحدث أولاً')"
                                                    class="w-full text-right px-4 py-3.5 rounded-xl hover:bg-slate-50 hover:text-amber-600 transition-colors flex items-center justify-between group {{ request('sort') == 'latest' || !request('sort') ? 'bg-amber-50 text-amber-600' : '' }}">
                                                    <span>الأحدث أولاً</span>
                                                    <i
                                                        class="fas fa-circle text-[6px] {{ request('sort') == 'latest' || !request('sort') ? 'opacity-100' : 'opacity-0' }}"></i>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" onclick="selectOption('oldest', 'الأقدم أولاً')"
                                                    class="w-full text-right px-4 py-3.5 rounded-xl hover:bg-slate-50 hover:text-amber-600 transition-colors flex items-center justify-between group {{ request('sort') == 'oldest' ? 'bg-amber-50 text-amber-600' : '' }}">
                                                    <span>الأقدم أولاً</span>
                                                    <i
                                                        class="fas fa-circle text-[6px] {{ request('sort') == 'oldest' ? 'opacity-100' : 'opacity-0' }}"></i>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" onclick="selectOption('alpha', 'أبجدياً (أ-ي)')"
                                                    class="w-full text-right px-4 py-3.5 rounded-xl hover:bg-slate-50 hover:text-amber-600 transition-colors flex items-center justify-between group {{ request('sort') == 'alpha' ? 'bg-amber-50 text-amber-600' : '' }}">
                                                    <span>أبجدياً (أ-ي)</span>
                                                    <i
                                                        class="fas fa-circle text-[6px] {{ request('sort') == 'alpha' ? 'opacity-100' : 'opacity-0' }}"></i>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="bg-amber-500 hover:bg-amber-600 text-white px-8 rounded-2xl font-black transition-all shadow-lg shadow-amber-200/50">تطبيق</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div
                    class="bg-white rounded-[1rem] border border-slate-200/60 shadow-xl shadow-slate-200/40 overflow-hidden">
                    <div class="hidden md:block">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold text-[11px] uppercase tracking-widest">
                                    <th class="px-8 py-6">البيانات الأساسية</th>
                                    <th class="px-8 py-6 text-center">التخصص المهني</th>
                                    <th class="px-8 py-6 text-center">الأجر اليومي</th>
                                    <th class="px-8 py-6 text-center lg:table-cell">تاريخ التسجيل</th>
                                    <th class="px-8 py-6 text-left">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($workers as $worker)
                                    <tr class="hover:bg-slate-50/80 transition-all group">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center gap-4">
                                                <div
                                                    class="shrink-0 w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center font-black text-lg group-hover:bg-amber-500 group-hover:text-white transition-all duration-500">
                                                    {{ mb_substr($worker->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <p class="font-black text-slate-900 leading-none mb-1.5 text-base">
                                                        {{ $worker->name }}</p>
                                                    <div class="flex items-center gap-2 text-slate-400">
                                                        <i class="fas fa-phone text-[10px]"></i>
                                                        <span
                                                            class="text-xs font-bold">{{ $worker->phone ?? 'لا يوجد هاتف' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5 text-center">
                                            <span
                                                class="px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 text-[11px] font-black border border-blue-100">
                                                {{ $worker->specialty ?? 'فني عام' }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-center">
                                            <span
                                                class="text-slate-900 font-black text-sm">{{ number_format($worker->wage, 2) }}</span>
                                            <span class="text-[10px] text-slate-400 mr-1">ج.م</span>
                                        </td>
                                        <td class="px-8 py-5 text-center hidden lg:table-cell">
                                            <div class="flex flex-col items-center">
                                                <span
                                                    class="text-slate-700 font-bold text-xs">{{ $worker->created_at->format('Y/m/d') }}</span>
                                                <span
                                                    class="text-[10px] text-slate-400 font-medium">{{ $worker->created_at->diffForHumans() }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex items-center justify-end gap-2">
                                                <button onclick="viewDetails({{ json_encode($worker) }})"
                                                    class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 transition-all flex items-center justify-center"><i
                                                        class="fas fa-expand text-xs"></i></button>
                                                <button onclick="openEditModal({{ json_encode($worker) }})"
                                                    class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 transition-all flex items-center justify-center"><i
                                                        class="fas fa-user-edit text-xs"></i></button>
                                                <form action="{{ route('workers.destroy', $worker) }}" method="POST"
                                                    class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="button" onclick="confirmDelete(this)"
                                                        class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 transition-all flex items-center justify-center"><i
                                                            class="fas fa-trash-alt text-xs"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-20 text-center opacity-30 font-bold">لا توجد سجلات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden divide-y divide-slate-100">
                        @forelse($workers as $worker)
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-black">
                                            {{ mb_substr($worker->name, 0, 1) }}</div>
                                        <div>
                                            <h4 class="font-black text-slate-900">{{ $worker->name }}</h4>
                                            <span
                                                class="text-[10px] text-blue-600 font-bold">{{ $worker->specialty ?? 'فني عام' }}</span>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-slate-900 font-black text-xs">{{ number_format($worker->wage, 2) }} ج.م
                                        </div>
                                        <span
                                            class="text-[9px] text-slate-400 font-bold">{{ $worker->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="text-slate-500 text-xs font-bold"><i
                                            class="fas fa-phone ml-1 text-slate-300"></i>{{ $worker->phone }}</div>
                                    <div class="flex gap-2">
                                        <button onclick="openEditModal({{ json_encode($worker) }})"
                                            class="w-9 h-9 rounded-lg bg-slate-50 text-slate-400 flex items-center justify-center"><i
                                                class="fas fa-edit text-xs"></i></button>
                                        <form action="{{ route('workers.destroy', $worker) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete(this)"
                                                class="w-9 h-9 rounded-lg bg-slate-50 text-rose-400 flex items-center justify-center"><i
                                                    class="fas fa-trash text-xs"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center opacity-30 font-bold">لا توجد سجلات</div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-12 pagination-container">
                    {{ $workers->links('pagination::tailwind') }}
                </div>
            </div>
        </section>

        <div id="viewWorkerModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 modal-overlay">
            <div
                class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl modal-content overflow-hidden border border-slate-100">
                <div class="p-8 pb-4 text-center">
                    <h3 class="text-2xl font-black text-slate-900">بطاقة التعريف</h3>
                    <p class="text-amber-500 font-bold text-xs mt-1">عرض بيانات الفني المسجلة في النظام</p>
                </div>
                <hr class="mx-8 border-slate-50">
                <div class="p-8 pt-6 space-y-6">
                    <div class="flex flex-col items-center mb-4">
                        <div class="w-20 h-20 bg-slate-50 text-amber-500 rounded-3xl flex items-center justify-center text-3xl font-black mb-3 border border-slate-100 shadow-sm"
                            id="detail_avatar"></div>
                        <h4 class="text-xl font-black text-slate-800" id="detail_name"></h4>
                        <span class="px-4 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black mt-2"
                            id="detail_specialty"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <label class="block text-[10px] text-slate-400 font-bold mb-1">رقم الهاتف</label>
                            <span class="text-slate-800 font-black text-sm" id="detail_phone"></span>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <label class="block text-[10px] text-slate-400 font-bold mb-1">الأجر اليومي</label>
                            <span class="text-emerald-600 font-black text-sm" id="detail_wage"></span>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 col-span-2 text-center">
                            <label class="block text-[10px] text-slate-400 font-bold mb-1">منذ تاريخ</label>
                            <span class="text-slate-800 font-black text-sm" id="detail_date"></span>
                        </div>
                    </div>
                    <button onclick="closeModal('viewWorkerModal')"
                        class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black hover:bg-black transition-all shadow-lg">إغلاق</button>
                </div>
            </div>
        </div>

        <div id="createWorkerModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 modal-overlay">
            <div
                class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl modal-content border border-slate-100 overflow-hidden">
                <div class="p-8 pb-4">
                    <h3 class="text-2xl font-black text-slate-900">فني جديد</h3>
                    <p class="text-amber-600 font-bold text-xs mt-1">أضف كفاءات جديدة إلى فريق عملك الآن</p>
                </div>
                <hr class="mx-8 border-slate-50">
                <form action="{{ route('workers.store') }}" method="POST" class="p-8 pt-6 space-y-5">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="text-xs font-black text-slate-500 mr-1">الاسم بالكامل</label>
                        <input type="text" name="name" required placeholder="مثال: محمد أحمد علي"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-amber-500 outline-none transition-all font-bold">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-500 mr-1">التخصص</label>
                            <input type="text" name="specialty" placeholder="مثلاً: سباك"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-amber-500 outline-none font-bold">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-500 mr-1">رقم الهاتف</label>
                            <input type="text" name="phone" placeholder="01xxxxxxxxx"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-amber-500 outline-none font-bold">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-black text-slate-500 mr-1">الأجر اليومي (ج.م)</label>
                        <input type="number" step="0.01" name="wage" placeholder="0.00"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-amber-500 outline-none font-bold">
                    </div>
                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                            class="flex-[2] bg-amber-500 text-white font-black py-4 rounded-2xl hover:bg-amber-600 shadow-lg shadow-amber-100 transition-all">حفظ
                            البيانات</button>
                        <button type="button" onclick="closeModal('createWorkerModal')"
                            class="flex-1 bg-slate-100 text-slate-500 font-black py-4 rounded-2xl">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="editWorkerModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 modal-overlay">
            <div
                class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl modal-content border border-slate-100 overflow-hidden">
                <div class="p-8 pb-4">
                    <h3 class="text-2xl font-black text-slate-900">تعديل البيانات</h3>
                    <p class="text-blue-600 font-bold text-xs mt-1">تأكد من صحة المعلومات قبل عملية التحديث</p>
                </div>
                <hr class="mx-8 border-slate-50">
                <form id="editForm" method="POST" class="p-8 pt-6 space-y-5">
                    @csrf @method('PATCH')
                    <div class="space-y-1.5">
                        <label class="text-xs font-black text-slate-500 mr-1">الاسم المعدل</label>
                        <input type="text" id="edit_name" name="name" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-blue-500 outline-none font-bold">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-500 mr-1">التخصص</label>
                            <input type="text" id="edit_specialty" name="specialty"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-blue-500 outline-none font-bold">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-500 mr-1">الهاتف</label>
                            <input type="text" id="edit_phone" name="phone"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-blue-500 outline-none font-bold">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-black text-slate-500 mr-1">الأجر اليومي المعدل</label>
                        <input type="number" step="0.01" id="edit_wage" name="wage"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:border-blue-500 outline-none font-bold">
                    </div>
                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                            class="flex-[2] bg-slate-900 text-white font-black py-4 rounded-2xl hover:bg-black shadow-xl shadow-slate-200 transition-all">تحديث
                            السجل</button>
                        <button type="button" onclick="closeModal('editWorkerModal')"
                            class="flex-1 bg-slate-100 text-slate-500 font-black py-4 rounded-2xl">تراجع</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .pagination-container nav div:last-child {
            display: flex !important;
            justify-content: center;
            gap: 0.5rem;
        }

        .pagination-container span,
        .pagination-container a {
            width: 2.5rem;
            height: 2.5rem;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            background: white !important;
            border-radius: 0.8rem !important;
            border: 1px solid #f1f5f9 !important;
            font-weight: bold;
            text-decoration: none !important;
            color: #64748b !important;
        }

        .pagination-container .active span {
            background: #f59e0b !important;
            color: white !important;
            border-color: #f59e0b !important;
        }

        .modal-overlay {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            transition: all 0.3s ease;
        }

        .modal-content {
            animation: modalEntry 0.3s ease-out;
        }

        @keyframes modalEntry {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(30px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .swal2-popup {
            border-radius: 2rem !important;
            padding: 1.5rem !important;
            font-family: 'Cairo' !important;
        }

        .swal2-title {
            font-weight: 900 !important;
            color: #0f172a !important;
            padding-top: 10px !important;
        }

        .swal2-html-container {
            font-weight: 600 !important;
            color: #64748b !important;
        }

        .swal-custom-actions {
            display: flex !important;
            flex-direction: row !important;
            justify-content: center !important;
            gap: 12px !important;
            width: 100% !important;
            margin-top: 20px !important;
        }

        .swal2-confirm,
        .swal2-cancel {
            margin: 0 !important;
            height: 55px !important;
            flex: 1 !important;
            border-radius: 1.2rem !important;
            font-weight: 800 !important;
            font-size: 14px !important;
        }

        .swal2-confirm {
            background-color: #e11d48 !important;
        }

        .swal2-cancel {
            background-color: #f1f5f9 !important;
            color: #64748b !important;
        }
    </style>
@endsection

@push('scripts')
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'تمت العملية!',
                text: "{{ session('success') }}",
                showConfirmButton: false, 
                timer: 1500,
                timerProgressBar: false,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'خطأ في العملية',
                text: "{{ session('error') }}",
                confirmButtonText: 'حاول مجددًا',
                confirmButtonColor: '#e11d48'
            });
        @endif

            function toggleDropdown() {
                const menu = document.getElementById('dropdown-menu');
                const icon = document.getElementById('dropdown-icon');
                menu.classList.toggle('opacity-0');
                menu.classList.toggle('invisible');
                menu.classList.toggle('-translate-y-4');
                icon.classList.toggle('rotate-180');
            }

        function selectOption(value, text) {
            document.getElementById('sort-input').value = value;
            document.getElementById('selected-text').innerText = text;
            document.getElementById('filter-form').submit();
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.replace('hidden', 'flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.replace('flex', 'hidden');
            document.body.style.overflow = 'auto';
        }

        function viewDetails(worker) {
            document.getElementById('detail_name').innerText = worker.name;
            document.getElementById('detail_specialty').innerText = worker.specialty || 'فني عام';
            document.getElementById('detail_phone').innerText = worker.phone || 'غير مسجل';
            document.getElementById('detail_wage').innerText = (worker.wage || 0) + ' ج.م';
            document.getElementById('detail_date').innerText = new Date(worker.created_at).toLocaleDateString('ar-EG');
            document.getElementById('detail_avatar').innerText = worker.name.substring(0, 1);
            openModal('viewWorkerModal');
        }

        function openEditModal(worker) {
            document.getElementById('editForm').action = `/workers/${worker.id}`;
            document.getElementById('edit_name').value = worker.name;
            document.getElementById('edit_specialty').value = worker.specialty || '';
            document.getElementById('edit_phone').value = worker.phone || '';
            document.getElementById('edit_wage').value = worker.wage || '';
            openModal('editWorkerModal');
        }

        function confirmDelete(button) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: "سيتم حذف بيانات هذا الفني نهائيًا من النظام",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'نعم، حذف',
                cancelButtonText: 'تراجع',
                reverseButtons: true,
                customClass: {
                    actions: 'swal-custom-actions',
                    confirmButton: 'swal2-confirm text-white',
                    cancelButton: 'swal2-cancel'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            });
        }
    </script>
@endpush