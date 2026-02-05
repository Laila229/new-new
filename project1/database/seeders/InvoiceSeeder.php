<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Company;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $company = Company::first();
        if(!$company) {
            $this->command->info('No company found, Seeder skipped.');
            return;
        }

        $user = User::where('company_id', $company->id)->first();
        if(!$user) {
            $this->command->info('No user found for this company, Seeder skipped.');
            return;
        }
 
        for($i = 1; $i <= 10; $i++) {
            Invoice::create([
                'company_id' => $company->id,
                'created_by' => $user->id,
                'phone' => '07723456' . $i,
                'governorate' => 'عمان',
                'address' => 'شارع رقم ' . $i,
                'product' => 'منتج ' . $i,
                'warranty_period' => rand(1, 12),
                'notes' => 'ملاحظة تجريبية ' . $i,
                'is_printed' => false,
                'printed_count' => 0,
            ]);
        }

        $this->command->info('Invoices seeded successfully.');
    }
}

