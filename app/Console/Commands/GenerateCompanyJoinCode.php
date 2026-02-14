<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;

class GenerateCompanyJoinCode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company:generate-code {company_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a new join code for a company';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $companyId = $this->argument('company_id');
        $company = Company::find($companyId);

        if (!$company) {
            $this->error('❌ الشركة غير موجودة!');
            return 1;
        }

        $oldCode = $company->join_code;
        $newCode = Company::generateJoinCode();

        $company->update(['join_code' => $newCode]);

        $this->info('✅ تم تحديث كود الانضمام بنجاح!');
        $this->info('📌 الشركة: ' . $company->name);
        $this->info('🔑 الكود القديم: ' . $oldCode);
        $this->info('🔑 الكود الجديد: ' . $newCode);

        return 0;
    }
}
