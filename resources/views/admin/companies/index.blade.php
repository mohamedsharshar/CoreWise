@extends('layouts.dashboard')

@section('page_title', 'إعدادات الشركة')

@push('styles')
<style>
    .d-page { width: 100%; }
    .d-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; }
    .d-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; gap: 12px; flex-wrap: wrap; }
    .d-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .d-card .card-body { padding: 24px; }
    .d-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .d-btn-primary { background: #0b7d88; color: #fff; }
    .d-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3); }
    .d-btn-warning { background: #f59e0b; color: #fff; }
    .d-btn-warning:hover { background: #d97706; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
    .d-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .d-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .d-label { display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 8px; }
    .stats-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; text-align: center; }
    .stats-card i { font-size: 24px; color: #0b7d88; margin-bottom: 8px; }
    .stats-card h4 { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin: 0; }
    .stats-card p { font-size: 0.8rem; color: #64748b; margin: 4px 0 0 0; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="d-page px-2 sm:px-3 py-2 space-y-4">

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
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

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <!-- إحصائيات ومعلومات سريعة -->
        <div class="md:col-span-1 space-y-4">
            <div class="d-card">
                <div class="card-header">
                    <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> كود الانضمام (Join Code)</h3>
                </div>
                <div class="card-body text-center">
                    <p class="text-sm text-gray-500 mb-4 font-bold">شارك هذا الكود مع الموظفين الجدد لتسجيل حساباتهم والانضمام لشركتك.</p>
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-4">
                        <span class="text-2xl font-mono font-black text-blue-700 tracking-widest">{{ $company->join_code }}</span>
                    </div>
                    <form method="POST" action="{{ route('admin.company.regenerate-code') }}" onsubmit="event.preventDefault(); showConfirm('هل أنت متأكد من تغيير كود الانضمام؟ الكود القديم لن يكون صالحاً.', () => this.submit(), { type: 'warning' });">
                        @csrf
                        <button class="d-btn d-btn-warning w-full justify-center"><i class="fa-solid fa-arrows-rotate"></i> تجديد كود الانضمام</button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="stats-card">
                    <i class="fa-solid fa-users"></i>
                    <h4>{{ $company->employee_count }}</h4>
                    <p>إجمالي الموظفين</p>
                </div>
                <div class="stats-card">
                    <i class="fa-solid fa-user-check text-emerald-500"></i>
                    <h4>{{ $company->active_users_count ?? 0 }}</h4>
                    <p>الموظفين النشطين</p>
                </div>
            </div>
        </div>

        <!-- إعدادات الشركة -->
        <div class="md:col-span-2">
            <div class="d-card">
                <div class="card-header">
                    <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> البيانات الأساسية للشركة</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.company.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="d-label">{{ __('companies.name') }} (العربية) <span class="text-red-500">*</span></label>
                                    <input type="text" name="name[ar]" class="d-input" required value="{{ old('name.ar', $company->getTranslation('name', 'ar', false)) }}">
                                </div>
                                <div>
                                    <label class="d-label">{{ __('companies.name') }} (English)</label>
                                    <input type="text" name="name[en]" class="d-input" required value="{{ old('name.en', $company->getTranslation('name', 'en', false)) }}">
                                </div>
                            </div>
                            <div>
                                <label class="d-label">البريد الإلكتروني</label>
                                <input type="email" name="email" class="d-input" value="{{ old('email', $company->email) }}">
                            </div>
                            <div>
                                <label class="d-label">رقم الهاتف</label>
                                <input type="text" name="phone" class="d-input" value="{{ old('phone', $company->phone) }}" dir="ltr">
                            </div>
                            <div class="md:col-span-2">
                                <label class="d-label">مجال العمل (الصناعة)</label>
                                <input type="text" name="industry" class="d-input" value="{{ old('industry', $company->industry) }}">
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-100 mt-6">
                            <button type="submit" class="d-btn d-btn-primary"><i class="fa-solid fa-save"></i> حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
