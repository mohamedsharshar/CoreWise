<?php

return [
    'sidebar_label' => 'HR Letters',
    'page_title' => 'Official HR Letters',
    'page_description' => 'Create and manage introduction, salary, and experience letters for employees.',

    'create_letter' => 'New Letter',
    'edit_letter' => 'Edit Letter',
    'letter_type' => 'Letter Type',
    'select_type' => 'Select Type',
    'introduction' => 'Introduction Letter',
    'salary' => 'Salary Letter',
    'experience' => 'Experience Letter',

    'employee' => 'Employee',
    'select_employee' => 'Select Employee',
    'content' => 'Letter Content',
    'content_placeholder' => 'Content will be auto-generated...',
    'notes' => 'Internal Notes',
    'notes_placeholder' => 'Notes for management (optional)...',
    'status' => 'Status',
    'draft' => 'Draft',
    'issued' => 'Issued',
    'issued_at' => 'Issued Date',
    'issued_by' => 'Issued By',
    'created_at' => 'Created Date',
    'actions' => 'Actions',

    'save_draft' => 'Save as Draft',
    'save_and_issue' => 'Save & Issue',
    'issue' => 'Issue',
    'issue_confirm' => 'Issue this letter?',
    'download_pdf' => 'Download PDF',
    'preview_pdf' => 'Preview PDF',
    'delete' => 'Delete',
    'confirm_delete' => 'Delete this letter?',
    'no_letters' => 'No official letters yet.',

    'created' => 'Letter created successfully.',
    'updated' => 'Letter updated successfully.',
    'deleted' => 'Letter deleted.',
    'issued_success' => 'Letter issued successfully.',
    'cannot_edit_issued' => 'Cannot edit an issued letter.',

    'total_letters' => 'Total Letters',
    'draft_count' => 'Drafts',
    'issued_count' => 'Issued',

    'introduction_filename' => 'Introduction_Letter',
    'salary_filename' => 'Salary_Letter',
    'experience_filename' => 'Experience_Letter',

    'introduction_template' => "TO WHOM IT MAY CONCERN\n\nDate: :today\n\nSubject: Introduction Letter\n\nThis is to certify that Mr/Ms. :employee_name\nPosition: :job_title\n\nIs employed at our company and has demonstrated competence and integrity in performing assigned tasks.\n\nThis certificate is issued upon his/her request without any liability on our part.\n\n\nAuthorized Signatory\n___________________",

    'salary_template' => "TO WHOM IT MAY CONCERN\n\nDate: :today\n\nSubject: Salary Letter\n\nThis is to certify that Mr/Ms. :employee_name\nPosition: :job_title\n\nIs employed at our company with a monthly salary of :salary :currency.\n\nThis certificate is issued upon his/her request without any liability on our part.\n\n\nAuthorized Signatory\n___________________",

    'experience_template' => "TO WHOM IT MAY CONCERN\n\nDate: :today\n\nSubject: Experience Certificate\n\nThis is to certify that Mr/Ms. :employee_name\nPosition: :job_title\n\nJoined our company on :hire_date and has demonstrated high competence, integrity, and commitment in performing assigned tasks.\n\nThis certificate is issued upon his/her request without any liability on our part.\n\n\nAuthorized Signatory\n___________________",
];
