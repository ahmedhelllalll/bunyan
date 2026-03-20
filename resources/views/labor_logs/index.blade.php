@extends('layouts.app')

@section('title', 'سجل اليوميات - بُنيان')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  .client-option { transition: all 0.2s; }
  .client-option:hover { background-color: #fffbeb; }
  .client-option.selected { background-color: #f59e0b; color: white; }
  body.modal-open { overflow: hidden; }

  /* Responsive table styles */
  @media (max-width: 768px) {
    .responsive-table table,
    .responsive-table thead,
    .responsive-table tbody,
    .responsive-table th,
    .responsive-table td,
    .responsive-table tr {
      display: block;
    }
    .responsive-table thead {
      display: none;
    }
    .responsive-table tr {
      margin-bottom: 1rem;
      background: white;
      border-radius: 0.5rem;
      padding: 1rem;
      border: 1px solid #e2e8f0;
      box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
    }
    .responsive-table td {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.5rem 0;
      border: none;
      border-bottom: 1px dashed #e2e8f0;
    }
    .responsive-table td:last-child {
      border-bottom: none;
    }
    .responsive-table td::before {
      content: attr(data-label);
      font-weight: 900;
      font-size: 0.75rem;
      color: #64748b;
      width: 40%;
      text-align: right;
      padding-left: 1rem;
    }
    .responsive-table td > * {
      width: 60%;
      text-align: left;
    }
    .responsive-table td .actions {
      justify-content: flex-end;
    }
  }

  /* Modal enhancements */
  .modal-input {
    transition: all 0.2s;
  }
  .modal-input:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
  }
  .required-star::after {
    content: "*";
    color: #ef4444;
    margin-right: 4px;
    font-size: 1.2rem;
    vertical-align: middle;
  }
</style>

<div class="min-h-screen bg-[#f8fafc] text-slate-800 font-['Cairo'] pb-20" dir="rtl">
    <section class="relative pt-32 px-4 md:px-10">
        <div class="max-w-7xl mx-auto">

            <!-- Header with stats and add button -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 mb-2">سجل <span class="text-amber-500">اليوميات</span></h1>
                    <p class="text-slate-500 font-medium">متابعة حركة العمالة وتكاليف المواقع اليومية</p>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="bg-white px-6 py-4 rounded-lg shadow-sm border border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400">إجمالي المصروفات</p>
                            <p class="text-lg font-black text-slate-900">{{ number_format($laborLogs->sum('wage'), 2) }} <span class="text-xs">ج.م</span></p>
                        </div>
                    </div>

                    <button onclick="openModal('addLogModal')" class="bg-slate-900 hover:bg-amber-500 text-white px-4 py-3 text-sm rounded-lg font-bold transition-all shadow-xl flex items-center gap-2 group focus:outline-none focus:ring-4 focus:ring-amber-300">
                        <i class="fas fa-plus-circle text-base group-hover:rotate-90 transition-transform"></i>
                        <span>تسجيل يومية</span>
                    </button>
                </div>
            </div>

            <!-- Search / Filter (optional enhancement) -->
            <div class="mb-6 flex justify-end">
                <div class="relative w-full md:w-64">
                    <input type="text" id="globalSearch" placeholder="بحث..." class="w-full bg-white border border-slate-200 rounded-lg px-5 py-3 pr-12 focus:ring-2 focus:ring-amber-500 outline-none font-bold text-slate-700 transition-all" onkeyup="filterTable()">
                    <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                </div>
            </div>

            <!-- Responsive Table -->
            <div class="responsive-table overflow-hidden">
                <table class="w-full text-sm bg-white">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/80">
                            <th class="text-right font-black text-slate-500 p-5">العامل</th>
                            <th class="text-right font-black text-slate-500 p-5">المشروع</th>
                            <th class="text-right font-black text-slate-500 p-5">الأجر</th>
                            <th class="text-right font-black text-slate-500 p-5">التاريخ</th>
                            <th class="text-right font-black text-slate-500 p-5">ملاحظات</th>
                            <th class="text-center font-black text-slate-500 p-5">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($laborLogs as $log)
                            <tr class="border-b border-slate-100 hover:bg-amber-50/20 transition-colors">
                                <td class="p-5" data-label="العامل">
                                    <div class="font-black text-slate-900">{{ $log->worker->name }}</div>
                                    <div class="text-xs text-slate-400 font-bold">{{ $log->worker->specialty ?? 'لا يوجد' }}</div>
                                </td>
                                <td class="p-5 font-black text-slate-700" data-label="المشروع">{{ $log->project->name ?? 'لا يوجد' }}</td>
                                <td class="p-5 font-black text-emerald-600" data-label="الأجر">{{ number_format($log->wage, 2) }} ج.م</td>
                                <td class="p-5 font-black text-slate-700" data-label="التاريخ">{{ $log->log_date->format('Y/m/d') }}</td>
                                <td class="p-5" data-label="ملاحظات">
                                    @if($log->description)
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block bg-blue-50/70 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-lg max-w-[150px] truncate" title="{{ $log->description }}">
                                                {{ $log->description }}
                                            </span>
                                            <button type="button" onclick='showDescription({{ json_encode($log->description) }})' class="w-8 h-8 rounded-lg bg-blue-50 text-blue-400 hover:bg-blue-500 hover:text-white transition-all flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-blue-400">
                                                <i class="fas fa-eye text-sm"></i>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-xs font-bold">لا يوجد</span>
                                    @endif
                                </td>
                                <td class="p-5" data-label="الإجراءات">
                                    <div class="flex gap-2 items-center justify-end">
                                        <button type="button"
                                                onclick="openEditModal(this)"
                                                data-id="{{ $log->id }}"
                                                data-project-id="{{ $log->project_id }}"
                                                data-project-name="{{ $log->project->name }}"
                                                data-worker-id="{{ $log->worker_id }}"
                                                data-worker-name="{{ $log->worker->name }}"
                                                data-worker-wage="{{ $log->worker->wage }}"
                                                data-log-date="{{ $log->log_date->format('Y-m-d') }}"
                                                data-wage="{{ $log->wage }}"
                                                data-description="{{ $log->description }}"
                                                class="w-9 h-9 rounded-lg bg-blue-50 text-blue-400 hover:bg-blue-500 hover:text-white transition-all flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            <i class="fas fa-edit text-sm"></i>
                                        </button>

                                        <form action="{{ route('labor-logs.destroy', $log) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete(this)" class="w-9 h-9 rounded-lg bg-rose-50 text-rose-400 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-rose-400">
                                                <i class="fas fa-trash-alt text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="noDataRow">
                                <td colspan="6" class="py-24 text-center">
                                    <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                                        <i class="fas fa-clipboard-list text-4xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-black text-slate-400">لا توجد يوميات حتى الآن</h3>
                                    <p class="text-slate-400 mt-2">ابدأ بإضافة يوميات العمال لمشاريعك النشطة</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $laborLogs->links() }}
            </div>
        </div>
    </section>

    <!-- Add Labor Log Modal -->
    <div id="addLogModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div class="bg-white w-full max-w-lg rounded-lg shadow-2xl overflow-hidden border border-slate-100 animate-in fade-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
            <div class="py-5 px-8 border-b border-slate-50 flex justify-between items-center sticky top-0 bg-white z-10">
                <h3 class="text-2xl font-black text-slate-900">تسجيل يومية عمل</h3>
                <button onclick="closeModal('addLogModal')" class="text-slate-400 hover:text-rose-500 transition-colors focus:outline-none focus:ring-2 focus:ring-rose-400 rounded-full p-1"><i class="fas fa-times-circle text-2xl"></i></button>
            </div>

            <form action="{{ route('labor-logs.store') }}" method="POST" class="p-8 space-y-5">
                @csrf

                <!-- Project selection button -->
                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 mr-1 required-star">المشروع</label>
                    <button type="button" id="selectProjectBtn" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 text-right font-bold text-slate-700 flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-amber-500 transition-all" onclick="openProjectModal('add')">
                        <span id="selectedProjectName">اختر المشروع...</span>
                        <i class="fas fa-chevron-down text-slate-500"></i>
                    </button>
                    <input type="hidden" name="project_id" id="selectedProjectId" value="">
                </div>

                <!-- Worker selection button -->
                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 mr-1 required-star">العامل</label>
                    <button type="button" id="selectWorkerBtn" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 text-right font-bold text-slate-700 flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-amber-500 transition-all" onclick="openWorkerModal('add')">
                        <span id="selectedWorkerName">اختر العامل...</span>
                        <i class="fas fa-chevron-down text-slate-500"></i>
                    </button>
                    <input type="hidden" name="worker_id" id="selectedWorkerId" value="">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 mr-1 required-star">التاريخ</label>
                        <input type="date" name="log_date" value="{{ date('Y-m-d') }}" required class="modal-input w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 focus:outline-none font-bold text-slate-700">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 mr-1 required-star">الأجر المتفق عليه</label>
                        <input type="number" id="wage_input" name="wage" step="0.01" required class="modal-input w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 focus:outline-none font-bold text-slate-700">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 mr-1">ملاحظات / وصف</label>
                    <textarea name="description" rows="2" class="modal-input w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 focus:outline-none font-bold text-slate-700" placeholder="مثلاً: عمل إضافي ساعتين، تأخر في الحضور..."></textarea>
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="submit" class="flex-[2] bg-slate-900 text-white font-black py-4 rounded-lg hover:bg-amber-500 transition-all shadow-lg hover:shadow-amber-200 focus:outline-none focus:ring-4 focus:ring-amber-300">تأكيد الحفظ</button>
                    <button type="button" onclick="closeModal('addLogModal')" class="flex-1 bg-slate-100 text-slate-500 font-black py-4 rounded-lg hover:bg-slate-200 transition-all focus:outline-none focus:ring-4 focus:ring-slate-300">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Labor Log Modal -->
    <div id="editLogModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div class="bg-white w-full max-w-lg rounded-lg shadow-2xl overflow-hidden border border-slate-100 animate-in fade-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
            <div class="py-5 px-8 border-b border-slate-50 flex justify-between items-center sticky top-0 bg-white z-10">
                <h3 class="text-2xl font-black text-slate-900">تعديل يومية العمل</h3>
                <button onclick="closeModal('editLogModal')" class="text-slate-400 hover:text-rose-500 transition-colors focus:outline-none focus:ring-2 focus:ring-rose-400 rounded-full p-1"><i class="fas fa-times-circle text-2xl"></i></button>
            </div>

            <form id="editLaborLogForm" method="POST" class="p-8 space-y-5">
                @csrf
                @method('PUT')
                <input type="hidden" name="log_id" id="edit_log_id">

                <!-- Project selection button (edit) -->
                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 mr-1 required-star">المشروع</label>
                    <button type="button" id="editSelectProjectBtn" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 text-right font-bold text-slate-700 flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-amber-500 transition-all" onclick="openProjectModal('edit')">
                        <span id="editSelectedProjectName">اختر المشروع...</span>
                        <i class="fas fa-chevron-down text-slate-500"></i>
                    </button>
                    <input type="hidden" name="project_id" id="edit_selectedProjectId" value="">
                </div>

                <!-- Worker selection button (edit) -->
                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 mr-1 required-star">العامل</label>
                    <button type="button" id="editSelectWorkerBtn" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 text-right font-bold text-slate-700 flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-amber-500 transition-all" onclick="openWorkerModal('edit')">
                        <span id="editSelectedWorkerName">اختر العامل...</span>
                        <i class="fas fa-chevron-down text-slate-500"></i>
                    </button>
                    <input type="hidden" name="worker_id" id="edit_selectedWorkerId" value="">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 mr-1 required-star">التاريخ</label>
                        <input type="date" name="log_date" id="edit_log_date" required class="modal-input w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 focus:outline-none font-bold text-slate-700">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 mr-1 required-star">الأجر المتفق عليه</label>
                        <input type="number" name="wage" id="edit_wage" step="0.01" required class="modal-input w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 focus:outline-none font-bold text-slate-700">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 mr-1">ملاحظات / وصف</label>
                    <textarea name="description" id="edit_description" rows="2" class="modal-input w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3.5 focus:outline-none font-bold text-slate-700" placeholder="مثلاً: عمل إضافي ساعتين، تأخر في الحضور..."></textarea>
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="submit" class="flex-[2] bg-slate-900 text-white font-black py-4 rounded-lg hover:bg-amber-500 transition-all shadow-lg hover:shadow-amber-200 focus:outline-none focus:ring-4 focus:ring-amber-300">تحديث البيانات</button>
                    <button type="button" onclick="closeModal('editLogModal')" class="flex-1 bg-slate-100 text-slate-500 font-black py-4 rounded-lg hover:bg-slate-200 transition-all focus:outline-none focus:ring-4 focus:ring-slate-300">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Project Selection Modal -->
    <div id="projectModal" class="fixed inset-0 z-[200] hidden items-center justify-center p-2 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div class="bg-white w-full max-w-lg rounded-lg shadow-2xl border border-slate-300 max-h-[90vh] overflow-y-auto">
            <div class="py-4 px-5 border-b border-slate-200 flex justify-between items-center sticky top-0 bg-white z-10">
                <h3 class="text-xl font-black text-slate-900">اختيار المشروع</h3>
                <button onclick="closeProjectModal()" class="text-slate-500 hover:text-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400 rounded-full p-1">
                    <i class="fas fa-times-circle text-2xl"></i>
                </button>
            </div>
            <div class="p-5">
                <div class="mb-4">
                    <input type="text" id="projectSearch" class="w-full bg-white border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none font-bold" placeholder="بحث..." onkeyup="filterProjects()">
                </div>
                <div class="max-h-60 overflow-y-auto border border-slate-100 rounded-lg" id="projectList">
                    @foreach($projects as $project)
                        <div class="client-option p-3 border-b border-slate-100 hover:bg-amber-50 cursor-pointer font-bold" data-id="{{ $project->id }}" data-name="{{ $project->name }}" onclick="selectProject({{ $project->id }}, '{{ $project->name }}')">
                            {{ $project->name }}
                        </div>
                    @endforeach
                    <div id="noProjectsMessage" class="p-4 text-center text-slate-500 font-bold hidden">لا توجد مشاريع تطابق بحثك</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Worker Selection Modal -->
    <div id="workerModal" class="fixed inset-0 z-[200] hidden items-center justify-center p-2 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div class="bg-white w-full max-w-lg rounded-lg shadow-2xl border border-slate-300 max-h-[90vh] overflow-y-auto">
            <div class="py-4 px-5 border-b border-slate-200 flex justify-between items-center sticky top-0 bg-white z-10">
                <h3 class="text-xl font-black text-slate-900">اختيار العامل</h3>
                <button onclick="closeWorkerModal()" class="text-slate-500 hover:text-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400 rounded-full p-1">
                    <i class="fas fa-times-circle text-2xl"></i>
                </button>
            </div>
            <div class="p-5">
                <div class="mb-4">
                    <input type="text" id="workerSearch" class="w-full bg-white border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none font-bold" placeholder="بحث..." onkeyup="filterWorkers()">
                </div>
                <div class="max-h-60 overflow-y-auto border border-slate-100 rounded-lg" id="workerList">
                    @foreach($workers as $worker)
                        <div class="client-option p-3 border-b border-slate-100 hover:bg-amber-50 cursor-pointer font-bold" data-id="{{ $worker->id }}" data-name="{{ $worker->name }}" data-wage="{{ $worker->wage }}" onclick="selectWorker({{ $worker->id }}, '{{ $worker->name }}', {{ $worker->wage }})">
                            <div class="flex justify-between items-center">
                                <span>{{ $worker->name }}</span>
                                <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded">{{ number_format($worker->wage, 2) }} ج.م</span>
                            </div>
                            @if($worker->specialty)
                                <div class="text-xs text-slate-500 mt-1">{{ $worker->specialty }}</div>
                            @endif
                        </div>
                    @endforeach
                    <div id="noWorkersMessage" class="p-4 text-center text-slate-500 font-bold hidden">لا يوجد عمالة تطابق بحثك</div>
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

        // ==================== MODAL CONTROLS ====================
        window.openModal = function(id) {
            document.getElementById(id).classList.replace('hidden', 'flex');
            lockBodyScroll(true);
        };

        window.closeModal = function(id) {
            document.getElementById(id).classList.replace('flex', 'hidden');
            lockBodyScroll(false);
        };

        // ==================== PROJECT SELECTION ====================
        let currentProjectContext = 'add'; // 'add' or 'edit'

        window.openProjectModal = function(context) {
            currentProjectContext = context;
            document.getElementById('projectSearch').value = '';
            filterProjects(); // Reset filter and show all
            document.getElementById('projectModal').classList.replace('hidden', 'flex');
            lockBodyScroll(true);
        };

        window.closeProjectModal = function() {
            document.getElementById('projectModal').classList.replace('flex', 'hidden');
            lockBodyScroll(false);
        };

        window.selectProject = function(id, name) {
            if (currentProjectContext === 'add') {
                document.getElementById('selectedProjectId').value = id;
                document.getElementById('selectedProjectName').textContent = name;
            } else {
                document.getElementById('edit_selectedProjectId').value = id;
                document.getElementById('editSelectedProjectName').textContent = name;
            }
            closeProjectModal();
        };

        window.filterProjects = function() {
            const search = document.getElementById('projectSearch').value.toLowerCase();
            const projects = document.querySelectorAll('#projectList .client-option');
            let visibleCount = 0;
            projects.forEach(project => {
                const name = project.textContent.toLowerCase();
                const isVisible = name.includes(search);
                project.style.display = isVisible ? 'block' : 'none';
                if (isVisible) visibleCount++;
            });
            const noMsg = document.getElementById('noProjectsMessage');
            if (visibleCount === 0) {
                noMsg.classList.remove('hidden');
            } else {
                noMsg.classList.add('hidden');
            }
        };

        // ==================== WORKER SELECTION ====================
        let currentWorkerContext = 'add'; // 'add' or 'edit'

        window.openWorkerModal = function(context) {
            currentWorkerContext = context;
            document.getElementById('workerSearch').value = '';
            filterWorkers(); // Reset filter and show all
            document.getElementById('workerModal').classList.replace('hidden', 'flex');
            lockBodyScroll(true);
        };

        window.closeWorkerModal = function() {
            document.getElementById('workerModal').classList.replace('flex', 'hidden');
            lockBodyScroll(false);
        };

        window.selectWorker = function(id, name, wage) {
            if (currentWorkerContext === 'add') {
                document.getElementById('selectedWorkerId').value = id;
                document.getElementById('selectedWorkerName').textContent = name;
                document.getElementById('wage_input').value = wage; // auto-fill wage
            } else {
                document.getElementById('edit_selectedWorkerId').value = id;
                document.getElementById('editSelectedWorkerName').textContent = name;
                document.getElementById('edit_wage').value = wage; // auto-fill wage
            }
            closeWorkerModal();
        };

        window.filterWorkers = function() {
            const search = document.getElementById('workerSearch').value.toLowerCase();
            const workers = document.querySelectorAll('#workerList .client-option');
            let visibleCount = 0;
            workers.forEach(worker => {
                const name = worker.textContent.toLowerCase();
                const isVisible = name.includes(search);
                worker.style.display = isVisible ? 'block' : 'none';
                if (isVisible) visibleCount++;
            });
            const noMsg = document.getElementById('noWorkersMessage');
            if (visibleCount === 0) {
                noMsg.classList.remove('hidden');
            } else {
                noMsg.classList.add('hidden');
            }
        };

        // ==================== EDIT MODAL POPULATION ====================
        window.openEditModal = function(button) {
            const id = button.getAttribute('data-id');
            const projectId = button.getAttribute('data-project-id');
            const projectName = button.getAttribute('data-project-name');
            const workerId = button.getAttribute('data-worker-id');
            const workerName = button.getAttribute('data-worker-name');
            const workerWage = button.getAttribute('data-worker-wage');
            const logDate = button.getAttribute('data-log-date');
            const wage = button.getAttribute('data-wage');
            const description = button.getAttribute('data-description');

            const form = document.getElementById('editLaborLogForm');
            form.action = `/labor-logs/${id}`;

            document.getElementById('edit_log_id').value = id;
            document.getElementById('edit_selectedProjectId').value = projectId;
            document.getElementById('editSelectedProjectName').textContent = projectName;
            document.getElementById('edit_selectedWorkerId').value = workerId;
            document.getElementById('editSelectedWorkerName').textContent = workerName;
            document.getElementById('edit_log_date').value = logDate;
            document.getElementById('edit_wage').value = wage;
            document.getElementById('edit_description').value = description;

            openModal('editLogModal');
        };

        // ==================== DELETE CONFIRMATION ====================
        window.confirmDelete = function(button) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: 'لن تتمكن من استعادة هذا السجل بعد الحذف!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#101827',
                cancelButtonColor: '#e11d48',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء',
                background: '#fff',
                backdrop: true,
                allowOutsideClick: false,
                customClass: {
                    popup: 'rounded-lg font-["Cairo"]',
                    confirmButton: 'rounded-lg px-6 py-3 font-black',
                    cancelButton: 'rounded-lg px-6 py-3 font-black'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            });
        };

        // ==================== SHOW FULL DESCRIPTION ====================
        window.showDescription = function(description) {
            Swal.fire({
                title: 'الوصف',
                text: description,
                icon: 'info',
                confirmButtonColor: '#f59e0b',
                customClass: {
                    popup: 'rounded-lg font-["Cairo"]',
                    confirmButton: 'rounded-lg px-6 py-3 font-black'
                }
            });
        };

        // ==================== GLOBAL TABLE SEARCH ====================
        window.filterTable = function() {
            const search = document.getElementById('globalSearch').value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr');
            let visibleCount = 0;
            rows.forEach(row => {
                if (row.id === 'noDataRow') return; // Skip the empty state row
                const text = row.textContent.toLowerCase();
                if (text.includes(search)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Handle no results
            let noResultsRow = document.getElementById('noSearchResults');
            if (visibleCount === 0 && rows.length > 0) {
                if (!noResultsRow) {
                    const tbody = document.getElementById('tableBody');
                    const tr = document.createElement('tr');
                    tr.id = 'noSearchResults';
                    tr.innerHTML = `
                        <td colspan="6" class="py-24 text-center">
                            <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                                <i class="fas fa-search text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-black text-slate-400">لا توجد نتائج</h3>
                            <p class="text-slate-400 mt-2">لم يتم العثور على أي يوميات تطابق بحثك</p>
                        </td>
                    `;
                    tbody.appendChild(tr);
                }
            } else {
                if (noResultsRow) noResultsRow.remove();
            }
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
                backdrop: true,
                customClass: {
                    popup: 'rounded-lg font-["Cairo"]',
                    confirmButton: 'rounded-lg px-6 py-3 font-black'
                }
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
                backdrop: true,
                customClass: {
                    popup: 'rounded-lg font-["Cairo"]',
                    confirmButton: 'rounded-lg px-6 py-3 font-black'
                }
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'خطأ في الإدخال',
                html: '<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#e11d48',
                background: '#fff',
                customClass: {
                    popup: 'rounded-lg font-["Cairo"] text-right',
                    confirmButton: 'rounded-lg px-6 py-3 font-black'
                }
            });
        @endif
    })();
</script>
@endsection