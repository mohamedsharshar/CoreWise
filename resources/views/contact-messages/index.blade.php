@extends('layouts.dashboard')

@section('title', app()->getLocale() == 'ar' ? 'رسائل التواصل' : 'Contact Messages')
@section('page_title', app()->getLocale() == 'ar' ? 'رسائل التواصل' : 'Contact Messages')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-600 border-b border-emerald-100 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-start text-sm whitespace-nowrap">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-6 py-4 font-semibold text-start">{{ app()->getLocale() == 'ar' ? 'الاسم' : 'Name' }}</th>
                    <th class="px-6 py-4 font-semibold text-start">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email' }}</th>
                    <th class="px-6 py-4 font-semibold text-start">{{ app()->getLocale() == 'ar' ? 'الموضوع' : 'Subject' }}</th>
                    <th class="px-6 py-4 font-semibold text-start">{{ app()->getLocale() == 'ar' ? 'الرسالة' : 'Message' }}</th>
                    <th class="px-6 py-4 font-semibold text-start">{{ app()->getLocale() == 'ar' ? 'التاريخ' : 'Date' }}</th>
                    <th class="px-6 py-4 font-semibold text-end">{{ app()->getLocale() == 'ar' ? 'إجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($messages as $message)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 font-medium text-start">{{ $message->name }}</td>
                    <td class="px-6 py-4 text-slate-500 text-start">{{ $message->email }}</td>
                    <td class="px-6 py-4 text-start">{{ $message->subject ?: '-' }}</td>
                    <td class="px-6 py-4 text-start">
                        <div class="truncate max-w-xs" title="{{ $message->message }}">
                            {{ Str::limit($message->message, 50) }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-500 num-font text-start" dir="ltr" style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                        {{ $message->created_at->format('Y-m-d H:i') }}
                    </td>
                    <td class="px-6 py-4 text-end">
                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'view-message-{{ $message->id }}')" class="text-teal-500 hover:text-teal-700 p-2 rounded-lg hover:bg-teal-50 transition" title="{{ app()->getLocale() == 'ar' ? 'عرض الرسالة' : 'View Message' }}">
                            <i class="fa-solid fa-eye"></i>
                        </button>

                        <form action="{{ route('dashboard.contact-messages.destroy', $message) }}" method="POST" class="inline-block" onsubmit="event.preventDefault(); customConfirm('{{ app()->getLocale() == 'ar' ? 'هل أنت متأكد من مسح هذه الرسالة؟' : 'Are you sure you want to delete this message?' }}').then(res => { if (res) this.submit(); });">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 p-2 rounded-lg hover:bg-rose-50 transition" title="{{ app()->getLocale() == 'ar' ? 'حذف' : 'Delete' }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>

                        <!-- Message View Modal -->
                        <x-modal name="view-message-{{ $message->id }}" maxWidth="2xl">
                            <div class="p-6">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                                    <h2 class="text-lg font-bold text-slate-800">
                                        {{ app()->getLocale() == 'ar' ? 'تفاصيل الرسالة' : 'Message Details' }}
                                    </h2>
                                    <button x-on:click="$dispatch('close')" class="text-slate-400 hover:text-slate-600 transition">
                                        <i class="fa-solid fa-xmark text-xl"></i>
                                    </button>
                                </div>
                                
                                <div class="space-y-4 text-start">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ app()->getLocale() == 'ar' ? 'الاسم' : 'Name' }}</label>
                                        <p class="text-slate-800 font-medium">{{ $message->name }}</p>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                                            <p class="text-slate-800" dir="ltr" style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">{{ $message->email }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ app()->getLocale() == 'ar' ? 'التاريخ' : 'Date' }}</label>
                                            <p class="text-slate-800 num-font" dir="ltr" style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">{{ $message->created_at->format('Y-m-d H:i') }}</p>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ app()->getLocale() == 'ar' ? 'الموضوع' : 'Subject' }}</label>
                                        <p class="text-slate-800 font-medium">{{ $message->subject ?: '-' }}</p>
                                    </div>
                                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">{{ app()->getLocale() == 'ar' ? 'الرسالة' : 'Message' }}</label>
                                        <p class="text-slate-700 whitespace-pre-wrap leading-relaxed">{{ $message->message }}</p>
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-4">
                                    <button x-on:click="$dispatch('close')" type="button" class="px-4 py-2 bg-white border border-slate-300 rounded-xl text-slate-700 font-semibold hover:bg-slate-50 transition">
                                        {{ app()->getLocale() == 'ar' ? 'إغلاق' : 'Close' }}
                                    </button>
                                </div>
                            </div>
                        </x-modal>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <i class="fa-regular fa-envelope-open text-4xl text-slate-300"></i>
                            <p>{{ app()->getLocale() == 'ar' ? 'لا يوجد أي رسائل تواصل.' : 'No contact messages found.' }}</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($messages->hasPages())
    <div class="p-4 border-t border-slate-100">
        {{ $messages->links() }}
    </div>
    @endif
</div>
@endsection
