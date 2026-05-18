<!DOCTYPE html>
<html dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __("hr_letters.{$letter->letter_type}") }}</title>
    <style>
        @page { margin: 40px; }
        body {
            font-family: {{ $locale === 'ar' ? '"Traditional Arabic", "Arial", sans-serif' : 'DejaVu Sans, sans-serif' }};
            font-size: 14px;
            line-height: 2;
            color: #1e293b;
            padding: 20px;
            direction: {{ $locale === 'ar' ? 'rtl' : 'ltr' }};
            text-align: {{ $locale === 'ar' ? 'right' : 'left' }};
        }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #0b7d88; padding-bottom: 15px; }
        .header h1 { font-size: 20px; color: #0b7d88; margin: 0 0 5px; }
        .header p { font-size: 12px; color: #64748b; margin: 0; }
        .content { white-space: pre-wrap; margin-bottom: 40px; }
        .footer { margin-top: 50px; }
        .footer .signature { margin-top: 40px; }
        .footer .signature-line { width: 200px; border-top: 1px solid #1e293b; margin-top: 40px; {{ $locale === 'ar' ? 'margin-right: 0;' : 'margin-left: 0;' }} }
        .meta { font-size: 12px; color: #94a3b8; margin-bottom: 20px; display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $letter->employee->company->name ?? '' }}</h1>
        <p>{{ $letter->employee->company->address ?? '' }} | {{ $letter->employee->company->phone ?? '' }}</p>
    </div>

    <div class="meta">
        <span>{{ __('hr_letters.issued_at') }}: {{ $letter->issued_at?->format('Y/m/d') ?? now()->format('Y/m/d') }}</span>
        <span>{{ __('hr_letters.issued_by') }}: {{ $letter->issuer?->name ?? '' }}</span>
    </div>

    <div class="content">{{ $letter->content }}</div>

    <div class="footer">
        <div class="signature">
            <p>{{ __('hr_letters.issued_by') }}: {{ $letter->issuer?->name ?? '_______________' }}</p>
            <div class="signature-line"></div>
        </div>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_text(30, ($pdf->get_height() - 20), "{PAGE_NUM} / {PAGE_COUNT}", null, 10, array(0.58,0.58,0.72));
        }
    </script>
</body>
</html>
