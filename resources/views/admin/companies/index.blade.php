@extends('layouts.dashboard')

@section('page_title', 'إدارة الشركات')

@push('styles')
<style>
    .d-page { width: 100%; }
    .d-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; }
    .d-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; gap: 12px; flex-wrap: wrap; }
    .d-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .d-card .card-body { padding: 16px 20px; }
    .d-badge { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
    .d-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .d-btn:hover { transform: translateY(-1px); }
    .d-btn-primary { background: #0b7d88; color: #fff; }
    .d-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3); }
    .d-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .d-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .d-btn-danger { background: #ef4444; color: #fff; }
    .d-btn-danger:hover { background: #dc2626; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
    .d-btn-success { background: #10b981; color: #fff; }
    .d-btn-success:hover { background: #059669; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .d-btn-warning { background: #f59e0b; color: #fff; }
    .d-btn-warning:hover { background: #d97706; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
    .d-btn-sm { padding: 5px 10px; font-size: 0.75rem; border-radius: 8px; }
    .d-btn-xs { padding: 3px 8px; font-size: 0.7rem; border-radius: 6px; }
    .d-table { width: 100%; border-collapse: collapse; }
    .d-table th { padding: 12px 14px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .d-table td { padding: 12px 14px; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .d-table tr:last-child td { border-bottom: none; }
    .d-table tr:hover td { background: #f8fafc; }
    .d-empty { text-align: center; padding: 48px 20px; color: #94a3b8; }
    .d-empty-icon { width: 56px; height: 56px; border-radius: 14px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 24px; color: #cbd5e1; }
    .d-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .d-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .d-select { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; }
    .d-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); }
    .d-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .d-action-group { display: flex; flex-wrap: wrap; gap: 6px; }

    .modal-overlay { display: none; position: fixed; inset: 0; z-index: 50; align-items: center; justify-content: center; padding: 1rem; background: rgba(15,23,42,0.5); backdrop-filter: blur(4px); }
    .modal-overlay.active { display: flex; }
    .modal-content { background: #fff; border-radius: 18px; box-shadow: 0 20px 60px rgba(15,23,42,0.16); width: 100%; max-height: 90vh; overflow-y: auto; }
    .modal-content--md { max-width: 640px; }
    .modal-content--lg { max-width: 800px; }
    .modal-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; background: #fff; z-index: 1; }
    .modal-header h2 { font-size: 1.1rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 8px; }
    .modal-body { padding: 20px 24px; }
    .modal-footer { padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 8px; position: sticky; bottom: 0; background: #fff; }
    .modal-close { width: 32px; height: 32px; border-radius: 8px; border: none; background: #f1f5f9; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .modal-close:hover { background: #e2e8f0; color: #334155; }
    .modal-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
    .modal-grid .full-width { grid-column: 1 / -1; }
</style>
@endpush

@section('content')
<div class="d-page px-2 sm:px-3 py-2 space-y-4">

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-exclamation text-red-500"></i> {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="flex flex-col gap-1 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm font-medium">
        @foreach($errors->all() as $error)
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-red-500"></i> {{ $error }}
        </div>
        @endforeach
    </div>
    @endif

    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> إدارة الشركات</h3>
            <div class="flex items-center gap-3">
                <form method="GET" class="flex items-center gap-2">
                    <input type="text" name="search" class="d-input" style="width:200px;padding:6px 10px;font-size:0.75rem;" placeholder="بحث..." value="{{ request('search') }}">
                    <select name="status" class="d-input" style="width:auto;padding:6px 10px;font-size:0.75rem;" onchange="this.form.submit()">
                        <option value="">جميع الحالات</option>
                        <option value="active" @selected(request('status')==='active')>مفعلة</option>
                        <option value="inactive" @selected(request('status')==='inactive')>معطلة</option>
                    </select>
                    @if(request('search') || request('status'))
                    <a href="{{ route('admin.companies.index') }}" class="d-btn d-btn-outline d-btn-sm" title="إلغاء الفلتر"><i class="fa-solid fa-xmark"></i></a>
                    @endif
                </form>
                <button onclick="openModal('createModal')" class="d-btn d-btn-primary d-btn-sm">
                    <i class="fa-solid fa-plus"></i> إضافة شركة
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="d-table">
                <thead>
                    <tr>
                        <th>الشركة</th>
                        <th>كود الانضمام</th>
                        <th>الموظفين</th>
                        <th>التواصل</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td>
                            <div class="font-bold text-gray-800">{{ $company->name }}</div>
                            @if($company->name_en)
                            <div class="text-xs text-gray-500">{{ $company->name_en }}</div>
                            @endif
                            @if($company->industry)
                            <div class="text-xs text-blue-500 mt-1"><i class="fa-solid fa-briefcase mr-1"></i> {{ $company->industry }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm font-mono tracking-wider font-bold">{{ $company->join_code }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="text-sm">
                                <span class="font-bold text-gray-700">{{ $company->employee_count }}</span> موظف
                                <div class="text-xs text-emerald-600">({{ $company->active_users_count ?? 0 }} نشط)</div>
                            </div>
                        </td>
                        <td>
                            @if($company->email)
                            <div class="text-xs text-gray-600 mb-1"><i class="fa-regular fa-envelope mr-1"></i> {{ $company->email }}</div>
                            @endif
                            @if($company->phone)
                            <div class="text-xs text-gray-600"><i class="fa-solid fa-phone mr-1"></i> <span dir="ltr">{{ $company->phone }}</span></div>
                            @endif
                            @if(!$company->email && !$company->phone)
                            <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                        <td>
                            @if($company->is_active)
                            <span class="d-badge bg-emerald-100 text-emerald-700">مفعلة</span>
                            @else
                            <span class="d-badge bg-red-100 text-red-700">معطلة</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-action-group">
                                <button onclick='openEditModal(@json($company))' class="d-btn d-btn-outline d-btn-xs" title="تعديل"><i class="fa-solid fa-pen"></i></button>
                                
                                <form method="POST" action="{{ route('admin.companies.regenerate-code', $company) }}" onsubmit="event.preventDefault(); showConfirm('هل أنت متأكد من تغيير كود الانضمام؟ الكود القديم لن يكون صالحاً.', () => this.submit(), { type: 'warning' });">
                                    @csrf
                                    <button class="d-btn d-btn-outline d-btn-xs" title="تجديد الكود"><i class="fa-solid fa-arrows-rotate"></i></button>
                                </form>

                                <form method="POST" action="{{ route('admin.companies.toggle-status', $company) }}" onsubmit="event.preventDefault(); showConfirm('هل أنت متأكد من تغيير حالة هذه الشركة؟', () => this.submit(), { type: 'warning' });">
                                    @csrf
                                    @if($company->is_active)
                                    <button class="d-btn d-btn-warning d-btn-xs" title="تعطيل"><i class="fa-solid fa-ban"></i></button>
                                    @else
                                    <button class="d-btn d-btn-success d-btn-xs" title="تفعيل"><i class="fa-solid fa-check"></i></button>
                                    @endif
                                </form>

                                <form method="POST" action="{{ route('admin.companies.destroy', $company) }}" onsubmit="event.preventDefault(); showConfirm('هل أنت متأكد من حذف هذه الشركة نهائياً مع جميع موظفيها وبياناتها؟ هذا الإجراء لا يمكن التراجع عنه.', () => this.submit(), { type: 'danger' });">
                                    @csrf @method('DELETE')
                                    <button class="d-btn d-btn-danger d-btn-xs" title="حذف"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6">
                        <div class="d-empty">
                            <div class="d-empty-icon"><i class="fa-solid fa-building"></i></div>
                            <p class="font-bold text-gray-500 mb-1">لا توجد شركات</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($companies, 'links'))
        <div class="border-t border-gray-100 px-4 py-3">{{ $companies->links() }}</div>
        @endif
    </div>
</div>

{{-- ═══════════ CREATE MODAL ═══════════ --}}
<div id="createModal" class="modal-overlay">
    <div class="modal-content modal-content--md">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> إضافة شركة جديدة</h2>
            <button onclick="closeModal('createModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.companies.store') }}">
            @csrf
            <div class="modal-body">
                <div class="modal-grid">
                    <div class="full-width">
                        <label class="d-label">اسم الشركة (العربية) <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="d-input" required placeholder="أدخل اسم الشركة">
                    </div>
                    <div class="full-width">
                        <label class="d-label">اسم الشركة (الإنجليزية)</label>
                        <input type="text" name="name_en" class="d-input" placeholder="Company Name">
                    </div>
                    <div>
                        <label class="d-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="d-input" placeholder="email@company.com">
                    </div>
                    <div>
                        <label class="d-label">رقم الهاتف</label>
                        <input type="text" name="phone" class="d-input" placeholder="+201xxxxxxxxx">
                    </div>
                    <div class="full-width">
                        <label class="d-label">مجال العمل (الصناعة)</label>
                        <input type="text" name="industry" class="d-input" placeholder="مثال: تكنولوجيا المعلومات، تجارة التجزئة...">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('createModal')" class="d-btn d-btn-outline">{{ __('messages.cancel') ?? 'إلغاء' }}</button>
                <button type="submit" class="d-btn d-btn-primary"><i class="fa-solid fa-plus"></i> إضافة</button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════ EDIT MODAL ═══════════ --}}
<div id="editModal" class="modal-overlay">
    <div class="modal-content modal-content--md">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> تعديل بيانات الشركة</h2>
            <button onclick="closeModal('editModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="modal-grid">
                    <div class="full-width">
                        <label class="d-label">اسم الشركة (العربية) <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="edit_name" class="d-input" required>
                    </div>
                    <div class="full-width">
                        <label class="d-label">اسم الشركة (الإنجليزية)</label>
                        <input type="text" name="name_en" id="edit_name_en" class="d-input">
                    </div>
                    <div>
                        <label class="d-label">البريد الإلكتروني</label>
                        <input type="email" name="email" id="edit_email" class="d-input">
                    </div>
                    <div>
                        <label class="d-label">رقم الهاتف</label>
                        <input type="text" name="phone" id="edit_phone" class="d-input">
                    </div>
                    <div class="full-width">
                        <label class="d-label">مجال العمل (الصناعة)</label>
                        <input type="text" name="industry" id="edit_industry" class="d-input">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('editModal')" class="d-btn d-btn-outline">{{ __('messages.cancel') ?? 'إلغاء' }}</button>
                <button type="submit" class="d-btn d-btn-primary"><i class="fa-solid fa-save"></i> حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); document.body.style.overflow = 'hidden'; }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); document.body.style.overflow = ''; }

    document.querySelectorAll('.modal-overlay').forEach(m => {
        m.addEventListener('click', function(e) { if (e.target === this) { this.classList.remove('active'); document.body.style.overflow = ''; } });
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(m => { m.classList.remove('active'); document.body.style.overflow = ''; });
        }
    });

    function openEditModal(company) {
        document.getElementById('editForm').action = `{{ url('dashboard/admin/companies') }}/${company.id}`;
        document.getElementById('edit_name').value = company.name || '';
        document.getElementById('edit_name_en').value = company.name_en || '';
        document.getElementById('edit_email').value = company.email || '';
        document.getElementById('edit_phone').value = company.phone || '';
        document.getElementById('edit_industry').value = company.industry || '';
        openModal('editModal');
    }
</script>
@endpush
@endsection
