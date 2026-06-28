@extends('layouts.dashboard')

@section('page_title', 'إدارة المستخدمين')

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

    @if(session('warning'))
    <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-triangle-exclamation text-amber-500"></i> {{ session('warning') }}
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
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> إدارة المستخدمين</h3>
            <div class="flex items-center gap-3">
                <form method="GET" class="flex items-center gap-2">
                    <input type="text" name="search" class="d-input" style="width:200px;padding:6px 10px;font-size:0.75rem;" placeholder="بحث بالاسم أو البريد..." value="{{ request('search') }}">
                    <select name="role" class="d-input" style="width:auto;padding:6px 10px;font-size:0.75rem;" onchange="this.form.submit()">
                        <option value="">جميع الصلاحيات</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->name }}" @selected(request('role') == $role->name)>
                            {{ ucfirst($role->name) }}
                        </option>
                        @endforeach
                    </select>
                    @if(request('search') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="d-btn d-btn-outline d-btn-sm" title="إلغاء الفلتر"><i class="fa-solid fa-xmark"></i></a>
                    @endif
                </form>
                <button onclick="openModal('createModal')" class="d-btn d-btn-primary d-btn-sm">
                    <i class="fa-solid fa-user-plus"></i> إضافة مستخدم
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="d-table">
                <thead>
                    <tr>
                        <th>الموظف</th>
                        <th>البريد الإلكتروني</th>
                        <th>تاريخ الانضمام</th>
                        <th>الصلاحية (Role)</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-500 text-xs">
                                    {{ mb_substr($user->name, 0, 2) }}
                                </div>
                                <div class="font-bold text-gray-800">
                                    {{ $user->name }}
                                    @if($user->id === Auth::id())
                                    <span class="ml-1 text-xs text-blue-500">(أنت)</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-sm text-gray-600">{{ $user->email }}</div>
                        </td>
                        <td>
                            <div class="text-sm text-gray-500">{{ $user->created_at->format('Y-m-d') }}</div>
                        </td>
                        <td>
                            @php
                                $roleNames = $user->roles->pluck('name')->toArray();
                                $primaryRole = !empty($roleNames) ? $roleNames[0] : 'employee';
                                $roleColors = [
                                    'admin' => 'bg-indigo-100 text-indigo-700',
                                    'hr' => 'bg-emerald-100 text-emerald-700',
                                    'employee' => 'bg-gray-100 text-gray-700'
                                ];
                                $color = $roleColors[$primaryRole] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="d-badge {{ $color }}">{{ ucfirst($primaryRole) }}</span>
                        </td>
                        <td>
                            <div class="d-action-group">
                                <button onclick='openEditModal(@json($user), "{{ $primaryRole }}")' class="d-btn d-btn-outline d-btn-xs" title="تعديل"><i class="fa-solid fa-pen"></i></button>
                                
                                @if($user->id !== Auth::id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="event.preventDefault(); showConfirm('هل أنت متأكد من حذف هذا المستخدم؟', () => this.submit(), { type: 'danger' });">
                                    @csrf @method('DELETE')
                                    <button class="d-btn d-btn-danger d-btn-xs" title="حذف"><i class="fa-solid fa-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5">
                        <div class="d-empty">
                            <div class="d-empty-icon"><i class="fa-solid fa-users"></i></div>
                            <p class="font-bold text-gray-500 mb-1">لا يوجد مستخدمين</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($users, 'links'))
        <div class="border-t border-gray-100 px-4 py-3">{{ $users->links() }}</div>
        @endif
    </div>
</div>

{{-- ═══════════ CREATE MODAL ═══════════ --}}
<div id="createModal" class="modal-overlay">
    <div class="modal-content modal-content--md">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> إضافة مستخدم جديد</h2>
            <button onclick="closeModal('createModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="modal-body">
                <div class="modal-grid">
                    <div class="full-width grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="d-label">اسم المستخدم (العربية) <span class="text-red-500">*</span></label>
                            <input type="text" name="name" class="d-input" required placeholder="أدخل اسم المستخدم">
                        </div>
                        <div>
                            <label class="d-label">اسم المستخدم (English)</label>
                            <input type="text" name="name_en" class="d-input" placeholder="Enter username in English" dir="ltr">
                        </div>
                    </div>
                    <div class="full-width">
                        <label class="d-label">البريد الإلكتروني <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="d-input" required placeholder="user@example.com" autocomplete="off">
                    </div>
                    <div class="full-width">
                        <label class="d-label">كلمة المرور <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="d-input" required placeholder="••••••••" minlength="8" autocomplete="new-password">
                    </div>
                    <div class="full-width">
                        <label class="d-label">الصلاحية (Role) <span class="text-red-500">*</span></label>
                        <select name="role" class="d-select" required>
                            @foreach($roles as $role)
                            <option value="{{ $role->name }}" @selected($role->name === 'employee')>
                                {{ ucfirst($role->name) }}
                            </option>
                            @endforeach
                        </select>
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
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> تعديل بيانات المستخدم</h2>
            <button onclick="closeModal('editModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="modal-grid">
                    <div class="full-width grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="d-label">اسم المستخدم (العربية) <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="edit_name" class="d-input" required>
                        </div>
                        <div>
                            <label class="d-label">اسم المستخدم (English)</label>
                            <input type="text" name="name_en" id="edit_name_en" class="d-input" dir="ltr">
                        </div>
                    </div>
                    <div class="full-width">
                        <label class="d-label">البريد الإلكتروني <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="edit_email" class="d-input" required>
                    </div>
                    <div class="full-width">
                        <label class="d-label">كلمة المرور (اتركها فارغة إذا لم ترد تغييرها)</label>
                        <input type="password" name="password" class="d-input" placeholder="••••••••" minlength="8" autocomplete="new-password">
                    </div>
                    <div class="full-width">
                        <label class="d-label">الصلاحية (Role) <span class="text-red-500">*</span></label>
                        <select name="role" id="edit_role" class="d-select" required>
                            @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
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

    function openEditModal(user, currentRole) {
        document.getElementById('editForm').action = `{{ url('dashboard/admin/users') }}/${user.id}`;
        document.getElementById('edit_name').value = user.name || '';
        document.getElementById('edit_name_en').value = user.name_en || '';
        document.getElementById('edit_email').value = user.email || '';
        
        // Select current role
        const roleSelect = document.getElementById('edit_role');
        for (let i = 0; i < roleSelect.options.length; i++) {
            if (roleSelect.options[i].value === currentRole) {
                roleSelect.selectedIndex = i;
                break;
            }
        }
        
        openModal('editModal');
    }
</script>
@endpush
@endsection
