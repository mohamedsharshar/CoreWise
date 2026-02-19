@extends('layouts.dashboard')

@section('title', __('payroll.manage_transactions'))
@section('page_title', __('payroll.payroll_management'))

@section('content')
    <div class="space-y-6">
        
        {{-- Navigation Tabs --}}
        <div class="bg-white rounded-xl shadow-sm p-1.5 flex flex-wrap gap-2 w-fit">
            <a href="{{ route('hr.payroll.transactions') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.transactions') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-solid fa-money-bill-transfer"></i>
                {{ __('payroll.financial_transactions') }}
            </a>
            <a href="{{ route('hr.payroll.overtime') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.overtime') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-regular fa-clock"></i>
                {{ __('payroll.overtime_management') }}
            </a>
            <a href="{{ route('hr.payroll.calculate') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.calculate') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-solid fa-calculator"></i>
                {{ __('payroll.calculate_payroll') }}
            </a>
            <a href="{{ route('hr.payroll.runs') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.runs*') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-solid fa-list-ul"></i>
                {{ __('payroll.payroll_runs') }}
            </a>
        </div>
        
        {{-- Page Title & Actions --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <button onclick="openAddModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-lg font-bold shadow-md transition flex items-center gap-2 order-1 md:order-2">
                    <i class="fa-solid fa-plus"></i>
                    {{ __('payroll.add_transaction') }}
                </button>
                <div class="order-2 md:order-1">
                    <h3 class="text-xl font-bold text-gray-800">{{ __('payroll.manage_transactions') }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ __('payroll.financial_transactions') }}</p>
                </div>
            </div>

            {{-- Filter Section --}}
            <form method="GET" class="bg-gray-50/50 rounded-xl p-4 border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <!-- Date Picker -->
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-[#00838f] mb-2 text-center">{{ __('payroll.select_month') }}</label>
                        <input type="month" name="month" value="{{ request('month') }}" class="w-full bg-white border border-gray-200 text-gray-700 text-sm rounded-lg focus:ring-[#00838f] focus:border-[#00838f] block p-2.5 shadow-sm text-center font-[Inter]">
                    </div>
                    
                    <!-- Status Select -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-2 text-center">{{ __('payroll.status') }}</label>
                        <div class="relative">
                            <select name="status" class="w-full bg-white border border-gray-200 text-gray-700 text-sm rounded-lg focus:ring-[#00838f] focus:border-[#00838f] block p-2.5 shadow-sm appearance-none text-center">
                                <option value="">{{ __('payroll.all_employees') }}</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('payroll.pending') }}</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('payroll.approved') }}</option>
                            </select>
                            <i class="fa-solid fa-chevron-down absolute left-3 top-3.5 text-gray-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                    
                    <!-- Type Select -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-2 text-center">{{ __('payroll.transaction_type') }}</label>
                        <div class="relative">
                            <select name="type" class="w-full bg-white border border-gray-200 text-gray-700 text-sm rounded-lg focus:ring-[#00838f] focus:border-[#00838f] block p-2.5 shadow-sm appearance-none text-center">
                                <option value="">{{ __('payroll.all_employees') }}</option>
                                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>{{ __('payroll.income') }}</option>
                                <option value="deduction" {{ request('type') == 'deduction' ? 'selected' : '' }}>{{ __('payroll.deduction') }}</option>
                            </select>
                            <i class="fa-solid fa-chevron-down absolute left-3 top-3.5 text-gray-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                    
                    <!-- Employee Select -->
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-gray-600 mb-2 text-center">{{ __('payroll.select_employee') }}</label>
                        <div class="relative">
                            <select name="user_id" class="w-full bg-white border border-gray-200 text-gray-700 text-sm rounded-lg focus:ring-[#00838f] focus:border-[#00838f] block p-2.5 shadow-sm appearance-none text-center">
                                <option value="">{{ __('payroll.all_employees') }}</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ request('user_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down absolute left-3 top-3.5 text-gray-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white font-bold py-2.5 rounded-lg text-sm transition shadow-md flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i>
                            {{ __('payroll.filter') }}
                        </button>
                        <button type="button" onclick="window.location.href='{{ route('hr.payroll.transactions') }}'" class="px-3 bg-gray-100 text-gray-500 hover:bg-gray-200 font-bold py-2.5 rounded-lg text-sm transition shadow-sm flex items-center justify-center">
                            <i class="fa-solid fa-rotate-right"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Table Section --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-right">
                <thead class="bg-gray-50/80 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">{{ __('payroll.edit') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">{{ __('payroll.status') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">{{ __('payroll.transaction_date') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">{{ __('payroll.amount') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">{{ __('payroll.category') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">{{ __('payroll.transaction_type') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">{{ __('payroll.employee_name') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-[#f0fdfa] transition-colors group">
                            <td class="px-6 py-4 text-center">
                                @if(!$transaction->payroll_run_id)
                                    <div class="flex items-center justify-center gap-3 opacity-60 group-hover:opacity-100 transition">
                                        <button onclick="openEditModal({{ $transaction->id }}, {{ json_encode($transaction) }})" class="text-teal-600 hover:bg-teal-50 p-1.5 rounded-md transition" title="{{ __('payroll.edit') }}">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('hr.payroll.transactions.delete', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('payroll.delete') }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:bg-red-50 p-1.5 rounded-md transition" title="{{ __('payroll.delete') }}">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-bold {{ $transaction->status === 'approved' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-yellow-100 text-yellow-700 border border-yellow-200' }}">
                                    {{ __('payroll.' . $transaction->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500 font-[Inter]">
                                {{ $transaction->effective_date ? $transaction->effective_date->format('M Y d') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-bold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }} font-[Inter]" dir="ltr">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 font-medium">
                                {{ $transaction->category }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-bold {{ $transaction->type === 'income' ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }}">
                                    <i class="fa-solid {{ $transaction->type === 'income' ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                                    {{ __('payroll.' . $transaction->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">{{ $transaction->user->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-[Inter]">{{ $transaction->user->employee_id ?? '#N/A' }}</p>
                                    </div>
                                    <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs">
                                        {{ substr($transaction->user->name, 0, 2) }}
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-inbox text-6xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500 text-lg font-medium">{{ __('payroll.no_transactions') }}</p>
                                    <p class="text-gray-400 text-sm mt-2">{{ __('Click the button above to add your first transaction') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            @if($transactions->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <span class="text-xs text-gray-500 font-bold">
                        عرض {{ $transactions->firstItem() }} إلى {{ $transactions->lastItem() }} من أصل {{ $transactions->total() }} معاملة
                    </span>
                    <div class="flex gap-1">
                        @if ($transactions->onFirstPage())
                            <button disabled class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-300 shadow-sm cursor-not-allowed">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </button>
                        @else
                            <a href="{{ $transactions->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition shadow-sm">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </a>
                        @endif

                        @for ($i = 1; $i <= $transactions->lastPage(); $i++)
                            @if ($i == $transactions->currentPage())
                                <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#00838f] text-white font-bold text-xs shadow-md">{{ $i }}</button>
                            @else
                                <a href="{{ $transactions->url($i) }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition text-xs shadow-sm">{{ $i }}</a>
                            @endif
                        @endfor

                        @if ($transactions->hasMorePages())
                            <a href="{{ $transactions->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition shadow-sm">
                                <i class="fa-solid fa-chevron-left text-xs"></i>
                            </a>
                        @else
                            <button disabled class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-300 shadow-sm cursor-not-allowed">
                                <i class="fa-solid fa-chevron-left text-xs"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>

    </div>

    {{-- Add/Edit Modal --}}
    <div id="transactionModal" class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all scale-100">
            <div class="bg-[#00838f] px-6 py-4 flex justify-between items-center">
                <h3 id="modalTitle" class="text-white font-bold text-lg">{{ __('payroll.add_transaction') }}</h3>
                <button onclick="closeModal()" class="text-white/80 hover:text-white transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form id="transactionForm" method="POST" class="p-6">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('payroll.select_employee') }} *</label>
                        <select name="user_id" id="user_id" required class="w-full rounded-lg border-gray-300 focus:border-[#00838f] focus:ring-[#00838f]">
                            <option value="">{{ __('payroll.select_employee') }}</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('payroll.transaction_type') }} *</label>
                        <select name="type" id="type" required class="w-full rounded-lg border-gray-300 focus:border-[#00838f] focus:ring-[#00838f]">
                            <option value="income">{{ __('payroll.income') }}</option>
                            <option value="deduction">{{ __('payroll.deduction') }}</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('payroll.category') }} *</label>
                        <input type="text" name="category" id="category" required class="w-full rounded-lg border-gray-300 focus:border-[#00838f] focus:ring-[#00838f]">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('payroll.amount') }} *</label>
                        <input type="number" step="0.01" name="amount" id="amount" required class="w-full rounded-lg border-gray-300 focus:border-[#00838f] focus:ring-[#00838f]">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('payroll.transaction_date') }} *</label>
                        <input type="date" name="effective_date" id="effective_date" required class="w-full rounded-lg border-gray-300 focus:border-[#00838f] focus:ring-[#00838f]">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('payroll.description') }}</label>
                        <input type="text" name="name" id="name" class="w-full rounded-lg border-gray-300 focus:border-[#00838f] focus:ring-[#00838f]">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                        <textarea name="notes" id="notes" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#00838f] focus:ring-[#00838f]"></textarea>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="is_taxable" id="is_taxable" value="1" class="rounded border-gray-300 text-[#00838f] focus:ring-[#00838f]">
                        <label for="is_taxable" class="mr-2 text-sm text-gray-700">{{ __('payroll.is_taxable') }}</label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="is_social_insurance" id="is_social_insurance" value="1" class="rounded border-gray-300 text-[#00838f] focus:ring-[#00838f]">
                        <label for="is_social_insurance" class="mr-2 text-sm text-gray-700">{{ __('payroll.is_social_insurance') }}</label>
                    </div>
                    
                    <div class="flex items-center md:col-span-2">
                        <input type="checkbox" name="is_recurring" id="is_recurring" value="1" class="rounded border-gray-300 text-[#00838f] focus:ring-[#00838f]">
                        <label for="is_recurring" class="mr-2 text-sm text-gray-700">{{ __('payroll.is_recurring') }}</label>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3 border-t border-gray-100 pt-4">
                    <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white font-bold py-2.5 rounded-lg shadow-sm transition">
                        <i class="fa-solid fa-save mr-2"></i>
                        {{ __('payroll.save') }}
                    </button>
                    <button type="button" onclick="closeModal()" class="px-6 bg-white border border-gray-300 text-gray-600 font-bold py-2.5 rounded-lg hover:bg-gray-50 transition">
                        {{ __('payroll.cancel') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openAddModal() {
        document.getElementById('modalTitle').textContent = '{{ __('payroll.add_transaction') }}';
        document.getElementById('transactionForm').action = '{{ route('hr.payroll.transactions.store') }}';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('transactionForm').reset();
        document.getElementById('transactionModal').classList.remove('hidden');
    }

    function openEditModal(id, transaction) {
        document.getElementById('modalTitle').textContent = '{{ __('payroll.edit_transaction') }}';
        document.getElementById('transactionForm').action = `/dashboard/hr/payroll/transactions/${id}`;
        document.getElementById('formMethod').value = 'PATCH';
        
        document.getElementById('user_id').value = transaction.user_id;
        document.getElementById('type').value = transaction.type;
        document.getElementById('category').value = transaction.category;
        document.getElementById('name').value = transaction.name || transaction.category;
        document.getElementById('amount').value = transaction.amount;
        document.getElementById('effective_date').value = transaction.effective_date;
        document.getElementById('notes').value = transaction.notes || '';
        document.getElementById('is_taxable').checked = transaction.is_taxable;
        document.getElementById('is_social_insurance').checked = transaction.is_social_insurance;
        document.getElementById('is_recurring').checked = transaction.is_recurring;
        
        document.getElementById('transactionModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('transactionModal').classList.add('hidden');
    }
</script>
@endpush
