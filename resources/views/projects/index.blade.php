@extends('layouts.app')

@section('title', 'المشاريع - بُنيان')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  .client-option { transition: all 0.2s; }
  .client-option:hover { background-color: #fffbeb; }
  .client-option.selected { background-color: #f59e0b; color: white; }
  body.modal-open { overflow: hidden; }
</style>

<div class="min-h-screen bg-[#f8fafc] text-slate-800 font-['Cairo'] rtl pb-20" dir="rtl">
  <section class="relative pt-32 px-4 md:px-10">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
          <h1 class="text-4xl font-black text-slate-900 mb-2">قائمة <span class="text-amber-500">المشاريع</span></h1>
          <p class="text-slate-500 font-medium">إدارة شاملة لمشاريع شركة بُنيان</p>
        </div>
        <button onclick="openModal('createProjectModal')" class="bg-slate-900 hover:bg-amber-500 text-white px-8 py-4 rounded-2xl font-bold transition-all shadow-xl flex items-center gap-3 group focus:outline-none focus:ring-4 focus:ring-amber-300">
          <i class="fas fa-plus-circle text-lg group-hover:rotate-90 transition-transform"></i>
          <span>مشروع جديد</span>
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($projects as $project)
          <div class="bg-white rounded-3xl border border-slate-200/60 shadow-xl p-6 hover:-translate-y-2 hover:shadow-2xl transition-all duration-500 group relative overflow-hidden focus-within:ring-2 focus-within:ring-amber-500">
            <div class="absolute top-0 right-0 w-1.5 h-full bg-gradient-to-b from-amber-400 to-amber-600 rounded-r-full"></div>
            <div class="flex justify-between items-start mb-5">
              <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl border border-amber-100 group-hover:bg-amber-500 group-hover:text-white transition-all">
                <i class="fas fa-building-columns"></i>
              </div>
              <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black {{ $project->status == 'active' ? 'text-emerald-700 bg-emerald-50' : 'text-amber-700 bg-amber-50' }}">
                <span class="w-2 h-2 rounded-full {{ $project->status == 'active' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                {{ $project->status == 'active' ? 'نشط' : ($project->status == 'completed' ? 'مكتمل' : 'معلق') }}
              </span>
            </div>

            <h3 class="text-xl font-black text-slate-900 mb-3 group-hover:text-amber-600 transition-colors">{{ $project->name }}</h3>

            <div class="space-y-2.5 mb-6">
              <div class="flex items-center gap-3 text-slate-600 font-bold text-sm">
                <i class="fas fa-user-circle w-5 text-slate-400"></i>
                <span>{{ $project->customer->name ?? 'بدون عميل' }}</span>
              </div>
              <div class="flex items-center gap-3 text-slate-600 font-bold text-sm">
                <i class="fas fa-map-pin w-5 text-slate-400"></i>
                <span>{{ $project->location ?? 'غير محدد' }}</span>
              </div>
              <div class="flex items-center gap-3 text-slate-600 font-bold text-sm">
                <i class="fas fa-coins w-5 text-slate-400"></i>
                <span class="text-slate-900">{{ number_format($project->total_contract_value, 2) }} ج.م</span>
              </div>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
              <div class="flex gap-2">
                <button type="button"
                        onclick="openEditModal(this)"
                        data-id="{{ $project->id }}"
                        data-name="{{ $project->name }}"
                        data-location="{{ $project->location }}"
                        data-customer-id="{{ $project->customer_id }}"
                        data-customer-name="{{ $project->customer->name ?? '' }}"
                        data-total-value="{{ $project->total_contract_value }}"
                        data-down-payment="{{ $project->down_payment }}"
                        data-description="{{ $project->contract_description }}"
                        data-status="{{ $project->status }}"
                        class="w-9 h-9 rounded-xl bg-slate-50 text-slate-500 hover:text-blue-600 transition-all flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-blue-400"
                        aria-label="تعديل المشروع">
                  <i class="fas fa-edit text-xs"></i>
                </button>

                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="delete-form">
                  @csrf @method('DELETE')
                  <button type="button" onclick="confirmDelete(this)" class="w-9 h-9 rounded-xl bg-slate-50 text-slate-500 hover:text-rose-500 transition-all flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-rose-400" aria-label="حذف المشروع">
                    <i class="fas fa-trash-alt text-xs"></i>
                  </button>
                </form>
              </div>
              <a href="{{ route('projects.show', $project) }}" class="text-amber-600 font-black text-sm flex items-center gap-2 focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-lg px-2 py-1">
                التفاصيل <i class="fas fa-arrow-left"></i>
              </a>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Create Project Modal --}}
  <div id="createProjectModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-2 bg-slate-900/40 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl border border-slate-300 animate-in fade-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
      <div class="py-5 px-6 border-b border-slate-200 flex justify-between items-center sticky top-0 bg-white z-10">
        <h3 id="modal-title" class="text-2xl font-black text-slate-900">مشروع جديد</h3>
        <button onclick="closeModal('createProjectModal')" class="text-slate-500 hover:text-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400 rounded-full p-1" aria-label="إغلاق">
          <i class="fas fa-times-circle text-2xl"></i>
        </button>
      </div>

      <form id="projectForm" action="{{ route('projects.store') }}" method="POST" class="p-6">
        @csrf

        <div class="flex items-center justify-between mb-8 max-w-md mx-auto">
          <div class="flex flex-col items-center flex-1">
            <div class="step-indicator w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-black" id="step1-indicator">1</div>
            <span class="text-xs font-bold mt-1 text-slate-600">البيانات الأساسية</span>
          </div>
          <div class="h-0.5 flex-1 bg-slate-200 mx-2"></div>
          <div class="flex flex-col items-center flex-1">
            <div class="step-indicator w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-black" id="step2-indicator">2</div>
            <span class="text-xs font-bold mt-1 text-slate-600">تفاصيل التعاقد</span>
          </div>
        </div>

        <div id="step-1" class="step-content space-y-5">
          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">اسم المشروع <span class="text-amber-500">*</span></label>
            <input type="text" name="name" required class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-semibold transition-all" placeholder="مثال: برج النورس">
          </div>
          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">الموقع</label>
            <input type="text" name="location" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-semibold transition-all" placeholder="المدينة، الحي">
          </div>

          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">العميل <span class="text-amber-500">*</span></label>
            <button type="button" id="selectClientBtn" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 text-right font-semibold flex items-center justify-between focus:ring-2 focus:ring-amber-500 outline-none transition-all" onclick="openClientModal()">
              <span id="selectedClientName">اختر العميل...</span>
              <i class="fas fa-chevron-down text-slate-500"></i>
            </button>
            <input type="hidden" name="customer_id" id="selectedClientId" value="">
          </div>
        </div>

        <div id="step-2" class="step-content space-y-5 hidden">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1">
              <label class="text-xs font-black text-slate-500 mr-1">قيمة العقد <span class="text-amber-500">*</span></label>
              <input type="number" name="total_contract_value" required class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-bold transition-all" placeholder="0.0">
            </div>
            <div class="space-y-1">
              <label class="text-xs font-black text-slate-500 mr-1">الدفعة المقدمة</label>
              <input type="number" name="down_payment" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-bold transition-all" placeholder="0.0">
            </div>
          </div>
          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">وصف العقد / ملاحظات</label>
            <textarea name="contract_description" rows="4" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-bold transition-all" placeholder="اكتب تفاصيل الاتفاق هنا..."></textarea>
          </div>
        </div>

        <div class="flex gap-3 mt-8">
          <button type="button" id="prev-step" class="flex-1 bg-slate-100 text-slate-600 font-black py-3 rounded-xl hover:bg-slate-200 transition-all focus:outline-none focus:ring-4 focus:ring-slate-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>السابق</button>
          <button type="button" id="next-step" class="flex-[2] bg-slate-900 text-white font-black py-3 rounded-xl hover:bg-amber-600 shadow-lg shadow-slate-200 transition-all active:scale-95 focus:outline-none focus:ring-4 focus:ring-amber-300">التالي</button>
          <button type="submit" id="submit-step" class="flex-[2] bg-slate-900 text-white font-black py-3 rounded-xl hover:bg-amber-600 shadow-lg shadow-slate-200 transition-all active:scale-95 focus:outline-none focus:ring-4 focus:ring-amber-300 hidden">حفظ المشروع</button>
          <button type="button" onclick="closeModal('createProjectModal')" class="flex-1 bg-slate-100 text-slate-600 font-black py-3 rounded-xl hover:bg-slate-200 transition-all focus:outline-none focus:ring-4 focus:ring-slate-300">إلغاء</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Edit Project Modal with steps --}}
  <div id="editProjectModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-2 bg-slate-900/40 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl border border-slate-300 animate-in fade-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
      <div class="py-5 px-6 border-b border-slate-200 flex justify-between items-center sticky top-0 bg-white z-10">
        <h3 id="editModalTitle" class="text-2xl font-black text-slate-900">تعديل المشروع</h3>
        <button onclick="closeModal('editProjectModal')" class="text-slate-500 hover:text-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400 rounded-full p-1" aria-label="إغلاق">
          <i class="fas fa-times-circle text-2xl"></i>
        </button>
      </div>

      <form id="editProjectForm" method="POST" class="p-6">
        @csrf
        @method('PUT')
        <input type="hidden" name="project_id" id="edit_project_id">

        {{-- Step indicators --}}
        <div class="flex items-center justify-between mb-8 max-w-md mx-auto">
          <div class="flex flex-col items-center flex-1">
            <div class="step-indicator w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-black" id="edit-step1-indicator">1</div>
            <span class="text-xs font-bold mt-1 text-slate-600">البيانات الأساسية</span>
          </div>
          <div class="h-0.5 flex-1 bg-slate-200 mx-2"></div>
          <div class="flex flex-col items-center flex-1">
            <div class="step-indicator w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-black" id="edit-step2-indicator">2</div>
            <span class="text-xs font-bold mt-1 text-slate-600">تفاصيل التعاقد</span>
          </div>
        </div>

        {{-- Step 1: Basic info --}}
        <div id="edit-step-1" class="edit-step-content space-y-5">
          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">اسم المشروع <span class="text-amber-500">*</span></label>
            <input type="text" name="name" id="edit_name" required class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-semibold transition-all" placeholder="مثال: برج النورس">
          </div>
          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">الموقع</label>
            <input type="text" name="location" id="edit_location" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-semibold transition-all" placeholder="المدينة، الحي">
          </div>

          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">العميل <span class="text-amber-500">*</span></label>
            <button type="button" id="editSelectClientBtn" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 text-right font-semibold flex items-center justify-between focus:ring-2 focus:ring-amber-500 outline-none transition-all" onclick="openClientModal('edit')">
              <span id="editSelectedClientName">اختر العميل...</span>
              <i class="fas fa-chevron-down text-slate-500"></i>
            </button>
            <input type="hidden" name="customer_id" id="edit_selectedClientId" value="">
          </div>
        </div>

        {{-- Step 2: Contract details --}}
        <div id="edit-step-2" class="edit-step-content space-y-5 hidden">
          <div class="grid grid-cols-1 gap-4">
            <div class="space-y-1">
              <label class="text-xs font-black text-slate-500 mr-1">قيمة العقد <span class="text-amber-500">*</span></label>
              <input type="number" name="total_contract_value" id="edit_total_value" required class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-bold transition-all" placeholder="0.0">
            </div>
            <div class="space-y-1">
              <label class="text-xs font-black text-slate-500 mr-1">الدفعة المقدمة</label>
              <input type="number" name="down_payment" id="edit_down_payment" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-bold transition-all" placeholder="0.0">
            </div>
          </div>

          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">الحالة</label>
            <div class="relative">
              <select name="status" id="edit_status" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-bold transition-all appearance-none">
                <option value="active">نشط</option>
                <option value="completed">مكتمل</option>
                <option value="on_hold">معلق</option>
              </select>
              <i class="fas fa-chevron-down absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none"></i>
            </div>
          </div>

          <div class="space-y-1">
            <label class="text-xs font-black text-slate-500 mr-1">وصف العقد / ملاحظات</label>
            <textarea name="contract_description" id="edit_description" rows="4" class="w-full bg-white border border-slate-200 rounded-xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none font-bold transition-all" placeholder="اكتب تفاصيل الاتفاق هنا..."></textarea>
          </div>
        </div>

        {{-- Navigation buttons --}}
        <div class="flex gap-3 mt-8">
          <button type="button" id="edit-prev-step" class="flex-1 bg-slate-100 text-slate-600 font-black py-3 rounded-xl hover:bg-slate-200 transition-all focus:outline-none focus:ring-4 focus:ring-slate-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>السابق</button>
          <button type="button" id="edit-next-step" class="flex-[2] bg-slate-900 text-white font-black py-3 rounded-xl hover:bg-amber-600 shadow-lg shadow-slate-200 transition-all active:scale-95 focus:outline-none focus:ring-4 focus:ring-amber-300">التالي</button>
          <button type="submit" id="edit-submit-step" class="flex-[2] bg-slate-900 text-white font-black py-3 rounded-xl hover:bg-amber-600 shadow-lg shadow-slate-200 transition-all active:scale-95 focus:outline-none focus:ring-4 focus:ring-amber-300 hidden">تحديث المشروع</button>
          <button type="button" onclick="closeModal('editProjectModal')" class="flex-1 bg-slate-100 text-slate-600 font-black py-3 rounded-xl hover:bg-slate-200 transition-all focus:outline-none focus:ring-4 focus:ring-slate-300">إلغاء</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Client Selection Modal --}}
  <div id="clientModal" class="fixed inset-0 z-[200] hidden items-center justify-center p-2 bg-slate-900/40 backdrop-blur-sm" role="dialog" aria-modal="true">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-300 max-h-[90vh] overflow-y-auto">
      <div class="py-4 px-5 border-b border-slate-200 flex justify-between items-center sticky top-0 bg-white z-10">
        <h3 class="text-xl font-black text-slate-900">اختيار العميل</h3>
        <button onclick="closeClientModal()" class="text-slate-500 hover:text-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400 rounded-full p-1">
          <i class="fas fa-times-circle text-2xl"></i>
        </button>
      </div>
      <div class="p-5">
        <div class="flex border-b border-slate-200 mb-4">
          <button type="button" id="tabExisting" class="flex-1 py-2 font-black text-sm border-b-2 border-amber-500 text-amber-600" onclick="switchClientTab('existing')">اختيار عميل موجود</button>
          <button type="button" id="tabNew" class="flex-1 py-2 font-black text-sm text-slate-500" onclick="switchClientTab('new')">إضافة عميل جديد</button>
        </div>
        <div id="existingTab" class="space-y-3">
          <input type="text" id="clientSearch" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none font-semibold" placeholder="بحث..." onkeyup="filterClients()">
          <div class="max-h-60 overflow-y-auto border border-slate-100 rounded-xl" id="clientList">
            @foreach($customers as $customer)
              <div class="client-option p-3 border-b border-slate-100 hover:bg-amber-50 cursor-pointer font-semibold" data-id="{{ $customer->id }}" data-name="{{ $customer->name }}" onclick="selectClient({{ $customer->id }}, '{{ $customer->name }}')">
                {{ $customer->name }}
              </div>
            @endforeach
          </div>
        </div>
        <div id="newTab" class="hidden space-y-4">
          <input type="text" id="newClientName" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none font-semibold" placeholder="اسم العميل">
          <input type="text" id="newClientPhone" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none font-semibold" placeholder="رقم الهاتف (اختياري)">
          <button type="button" onclick="createNewClient()" class="w-full bg-slate-900 text-white font-black py-3 rounded-xl hover:bg-amber-600 transition-all">حفظ واختيار</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function() {
    // ==================== BODY SCROLL LOCK ====================
    function lockBodyScroll(lock) {
      if (lock) {
        document.body.classList.add('modal-open');
      } else {
        document.body.classList.remove('modal-open');
      }
    }

    // ==================== CREATE MODAL WIZARD ====================
    let currentStep = 1;
    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const prevBtn = document.getElementById('prev-step');
    const nextBtn = document.getElementById('next-step');
    const submitBtn = document.getElementById('submit-step');
    const step1Indicator = document.getElementById('step1-indicator');
    const step2Indicator = document.getElementById('step2-indicator');
    const projectForm = document.getElementById('projectForm');
    const selectedClientId = document.getElementById('selectedClientId');
    const selectedClientName = document.getElementById('selectedClientName');

    function updateStepUI() {
      if (currentStep === 1) {
        step1.classList.remove('hidden');
        step2.classList.add('hidden');
        prevBtn.disabled = true;
        nextBtn.classList.remove('hidden');
        submitBtn.classList.add('hidden');
        step1Indicator.className = 'w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-black';
        step2Indicator.className = 'w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-black';
      } else {
        step1.classList.add('hidden');
        step2.classList.remove('hidden');
        prevBtn.disabled = false;
        nextBtn.classList.add('hidden');
        submitBtn.classList.remove('hidden');
        step1Indicator.className = 'w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black';
        step2Indicator.className = 'w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-black';
      }
    }

    function validateStep1() {
      const projectName = document.querySelector('input[name="name"]').value.trim();
      if (!projectName) {
        Swal.fire('تنبيه', 'الرجاء إدخال اسم المشروع', 'warning');
        return false;
      }
      if (!selectedClientId.value) {
        Swal.fire('تنبيه', 'الرجاء اختيار العميل', 'warning');
        return false;
      }
      return true;
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function() {
        if (validateStep1()) {
          currentStep = 2;
          updateStepUI();
        }
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function() {
        currentStep = 1;
        updateStepUI();
      });
    }

    // ==================== EDIT MODAL WIZARD ====================
    let editCurrentStep = 1;
    const editStep1 = document.getElementById('edit-step-1');
    const editStep2 = document.getElementById('edit-step-2');
    const editPrevBtn = document.getElementById('edit-prev-step');
    const editNextBtn = document.getElementById('edit-next-step');
    const editSubmitBtn = document.getElementById('edit-submit-step');
    const editStep1Indicator = document.getElementById('edit-step1-indicator');
    const editStep2Indicator = document.getElementById('edit-step2-indicator');
    const editSelectedClientId = document.getElementById('edit_selectedClientId');
    const editSelectedClientName = document.getElementById('editSelectedClientName');

    function updateEditStepUI() {
      if (editCurrentStep === 1) {
        editStep1.classList.remove('hidden');
        editStep2.classList.add('hidden');
        editPrevBtn.disabled = true;
        editNextBtn.classList.remove('hidden');
        editSubmitBtn.classList.add('hidden');
        editStep1Indicator.className = 'w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-black';
        editStep2Indicator.className = 'w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-black';
      } else {
        editStep1.classList.add('hidden');
        editStep2.classList.remove('hidden');
        editPrevBtn.disabled = false;
        editNextBtn.classList.add('hidden');
        editSubmitBtn.classList.remove('hidden');
        editStep1Indicator.className = 'w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black';
        editStep2Indicator.className = 'w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-black';
      }
    }

    function validateEditStep1() {
      const projectName = document.getElementById('edit_name').value.trim();
      if (!projectName) {
        Swal.fire('تنبيه', 'الرجاء إدخال اسم المشروع', 'warning');
        return false;
      }
      if (!editSelectedClientId.value) {
        Swal.fire('تنبيه', 'الرجاء اختيار العميل', 'warning');
        return false;
      }
      return true;
    }

    if (editNextBtn) {
      editNextBtn.addEventListener('click', function() {
        if (validateEditStep1()) {
          editCurrentStep = 2;
          updateEditStepUI();
        }
      });
    }

    if (editPrevBtn) {
      editPrevBtn.addEventListener('click', function() {
        editCurrentStep = 1;
        updateEditStepUI();
      });
    }

    // ==================== MODAL CONTROLS ====================
    window.openModal = function(id) {
      document.getElementById(id).classList.replace('hidden', 'flex');
      lockBodyScroll(true);
      if (id === 'createProjectModal') {
        currentStep = 1;
        updateStepUI();
        document.querySelector('input[name="name"]').value = '';
        document.querySelector('input[name="location"]').value = '';
        document.querySelector('input[name="total_contract_value"]').value = '';
        document.querySelector('input[name="down_payment"]').value = '';
        document.querySelector('textarea[name="contract_description"]').value = '';
        selectedClientId.value = '';
        selectedClientName.textContent = 'اختر العميل...';
      }
    };

    window.closeModal = function(id) {
      document.getElementById(id).classList.replace('flex', 'hidden');
      lockBodyScroll(false);
    };

    // ==================== EDIT MODAL POPULATION ====================
    window.openEditModal = function(button) {
      const id = button.getAttribute('data-id');
      const name = button.getAttribute('data-name');
      const location = button.getAttribute('data-location');
      const customerId = button.getAttribute('data-customer-id');
      const customerName = button.getAttribute('data-customer-name');
      const totalValue = button.getAttribute('data-total-value');
      const downPayment = button.getAttribute('data-down-payment');
      const description = button.getAttribute('data-description');
      const status = button.getAttribute('data-status');

      const form = document.getElementById('editProjectForm');
      form.action = `/projects/${id}`;

      document.getElementById('edit_project_id').value = id;
      document.getElementById('edit_name').value = name;
      document.getElementById('edit_location').value = location;
      document.getElementById('edit_total_value').value = totalValue;
      document.getElementById('edit_down_payment').value = downPayment;
      document.getElementById('edit_description').value = description;
      document.getElementById('edit_status').value = status;

      editSelectedClientId.value = customerId;
      editSelectedClientName.textContent = customerName || 'اختر العميل...';

      // Reset to step 1
      editCurrentStep = 1;
      updateEditStepUI();

      openModal('editProjectModal');
    };

    // ==================== CLIENT MODAL ====================
    let currentClientContext = 'create';

    window.openClientModal = function(context = 'create') {
      currentClientContext = context;
      document.getElementById('clientModal').classList.replace('hidden', 'flex');
      lockBodyScroll(true);
      switchClientTab('existing');
    };

    window.closeClientModal = function() {
      document.getElementById('clientModal').classList.replace('flex', 'hidden');
      lockBodyScroll(false);
    };

    window.switchClientTab = function(tab) {
      const existingTab = document.getElementById('existingTab');
      const newTab = document.getElementById('newTab');
      const tabExisting = document.getElementById('tabExisting');
      const tabNew = document.getElementById('tabNew');
      if (tab === 'existing') {
        existingTab.classList.remove('hidden');
        newTab.classList.add('hidden');
        tabExisting.className = 'flex-1 py-2 font-black text-sm border-b-2 border-amber-500 text-amber-600';
        tabNew.className = 'flex-1 py-2 font-black text-sm text-slate-500';
      } else {
        existingTab.classList.add('hidden');
        newTab.classList.remove('hidden');
        tabExisting.className = 'flex-1 py-2 font-black text-sm text-slate-500';
        tabNew.className = 'flex-1 py-2 font-black text-sm border-b-2 border-amber-500 text-amber-600';
      }
    };

    window.selectClient = function(id, name) {
      if (currentClientContext === 'create') {
        selectedClientId.value = id;
        selectedClientName.textContent = name;
      } else {
        editSelectedClientId.value = id;
        editSelectedClientName.textContent = name;
      }
      closeClientModal();
    };

    window.filterClients = function() {
      const search = document.getElementById('clientSearch').value.toLowerCase();
      const clients = document.querySelectorAll('.client-option');
      clients.forEach(client => {
        const name = client.textContent.toLowerCase();
        client.style.display = name.includes(search) ? 'block' : 'none';
      });
    };

    window.createNewClient = function() {
      const name = document.getElementById('newClientName').value.trim();
      const phone = document.getElementById('newClientPhone').value.trim();
      if (!name) {
        Swal.fire('تنبيه', 'الرجاء إدخال اسم العميل', 'warning');
        return;
      }

      Swal.fire({
        title: 'جاري الحفظ...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
      });

      fetch("{{ route('customers.store') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ name: name, phone: phone })
      })
      .then(response => response.json())
      .then(data => {
        if (data.id) {
          const clientList = document.getElementById('clientList');
          const newClientDiv = document.createElement('div');
          newClientDiv.className = 'client-option p-3 border-b border-slate-100 hover:bg-amber-50 cursor-pointer font-semibold';
          newClientDiv.setAttribute('data-id', data.id);
          newClientDiv.setAttribute('data-name', data.name);
          newClientDiv.setAttribute('onclick', `selectClient(${data.id}, '${data.name}')`);
          newClientDiv.textContent = data.name;
          clientList.appendChild(newClientDiv);

          selectClient(data.id, data.name);

          Swal.fire({
            icon: 'success',
            title: 'تم',
            text: 'تم إضافة العميل بنجاح',
            timer: 1500,
            showConfirmButton: false
          });
        } else {
          Swal.fire('خطأ', data.message || 'حدث خطأ أثناء الحفظ', 'error');
        }
      })
      .catch(() => Swal.fire('خطأ', 'تعذر الاتصال بالخادم', 'error'));
    };

    // ==================== DELETE CONFIRMATION ====================
    window.confirmDelete = function(button) {
      Swal.fire({
        title: 'هل أنت متأكد؟',
        text: 'لن تتمكن من استعادة بيانات هذا المشروع!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء',
        background: '#fff',
        backdrop: true,
        allowOutsideClick: false
      }).then((result) => {
        if (result.isConfirmed) {
          button.closest('form').submit();
        }
      });
    };

    // ==================== SESSION ALERTS ====================
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: 'تم بنجاح',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: true,
        confirmButtonColor: '#f59e0b',
        background: '#fff',
        backdrop: true
      });
    @endif

    @if(session('error'))
      Swal.fire({
        icon: 'error',
        title: 'خطأ',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: true,
        confirmButtonColor: '#e11d48',
        background: '#fff',
        backdrop: true
      });
    @endif

    @if($errors->any())
      Swal.fire({
        icon: 'error',
        title: 'خطأ في الإدخال',
        html: '<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
        confirmButtonColor: '#e11d48',
        background: '#fff'
      });
    @endif
  })();
</script>
@endsection