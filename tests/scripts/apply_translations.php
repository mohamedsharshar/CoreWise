<?php

// Script to apply translations to HR documents views
$files = [
    'resources/views/hr/documents/grouped.blade.php',
    'resources/views/hr/documents/index.blade.php'
];

$replacements = [
    // Employee card
    'مستند' => "{{ __('hr_documents.documents_count_label') }}",
    'إضافة مستند' => "{{ __('hr_documents.add_document') }}",
    'لا يوجد قسم' => "{{ __('hr_documents.no_department') }}",
    
    // Actions
    'عرض' => "{{ __('hr_documents.view') }}",
    'تحميل' => "{{ __('hr_documents.download') }}",
    'قبول' => "{{ __('hr_documents.approve') }}",
    'رفض' => "{{ __('hr_documents.reject') }}",
    'مراجعة' => "{{ __('hr_documents.review') }}",
    
    // Toggle button
    'عرض المزيد' => "{{ __('hr_documents.show_more') }}",
    'عرض أقل' => "{{ __('hr_documents.show_less') }}",
    
    // Empty states
    'لا توجد مستندات لهذا الموظف' => "{{ __('hr_documents.no_employee_documents') }}",
    'ابدأ برفع المستندات الخاصة بهذا الموظف' => "{{ __('hr_documents.start_uploading_employee') }}",
    'رفع مستند الآن' => "{{ __('hr_documents.upload_now') }}",
    'لا توجد مستندات بعد' => "{{ __('hr_documents.no_documents_yet') }}",
    'لا يوجد موظفين لديهم مستندات مرفوعة حتى الآن' => "{{ __('hr_documents.no_employees_with_docs') }}",
    'ابدأ برفع المستندات للموظفين' => "{{ __('hr_documents.start_uploading') }}",
    'لا يوجد موظفين مسجلين في النظام حاليًا' => "{{ __('hr_documents.no_employees_registered') }}",
    'قم بإضافة موظفين أولاً لتتمكن من إدارة مستنداتهم' => "{{ __('hr_documents.add_employees_first') }}",
    'عرض جميع الموظفين' => "{{ __('hr_documents.view_all_employees') }}",
    'رفع مستند جديد' => "{{ __('hr_documents.upload_new_document') }}",
    'لم يتم العثور على نتائج' => "{{ __('hr_documents.no_results') }}",
    'لم نجد أي موظفين يطابقون البحث' => "{{ __('hr_documents.no_employees_match') }}",
    'جرب البحث بكلمات مختلفة أو تحقق من الإملاء' => "{{ __('hr_documents.try_different_search') }}",
    'لا يوجد موظفين' => "{{ __('hr_documents.no_employees') }}",
    
    // Pagination
    'عرض:' => "{{ __('hr_documents.show') }}",
    'من أصل' => "{{ __('hr_documents.of') }}",
    'موظف' => "{{ __('hr_documents.employees') }}",
    
    // Upload modal
    'عنوان المستند' => "{{ __('hr_documents.document_title') }}",
    'اختر موظف' => "{{ __('hr_documents.select_employee') }}",
    'نوع المستند' => "{{ __('hr_documents.document_type') }}",
    'اختر نوع' => "{{ __('hr_documents.select_type') }}",
    'الوصف' => "{{ __('hr_documents.description') }}",
    'وصف اختياري للمستند' => "{{ __('hr_documents.description_placeholder') }}",
    'تاريخ الإصدار' => "{{ __('hr_documents.issue_date') }}",
    'تاريخ الانتهاء' => "{{ __('hr_documents.expiry_date') }}",
    'الملف' => "{{ __('hr_documents.file') }}",
    'حد أقصى 10 ميجابايت' => "{{ __('hr_documents.max_file_size') }}",
    'الصيغ المدعومة: PDF, DOC, DOCX, JPG, PNG' => "{{ __('hr_documents.supported_formats') }}",
    'جاري الرفع...' => "{{ __('hr_documents.uploading') }}",
    'إلغاء' => "{{ __('hr_documents.cancel') }}",
    'مثال: عقد عمل 2026' => "{{ __('hr_documents.document_title_placeholder') }}",
];

echo "Translation replacement mappings created.\n";
echo "Total replacements: " . count($replacements) . "\n";
echo "\nTo apply, manually replace each Arabic text with its translation key in:\n";
foreach ($files as $file) {
    echo "- $file\n";
}
