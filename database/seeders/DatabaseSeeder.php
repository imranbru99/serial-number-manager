<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SerialNumberManagerRecord;
use App\Models\SerialNumberManagerParty;
use App\Models\SerialNumberManagerCash;
use App\Models\SerialNumberManagerCrew;
use App\Models\SerialNumberManagerSupply;
use App\Models\SerialNumberManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Stoneforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2000000212',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@serial-number-manager.test'],
            [
                'name' => 'Omar Farouk Stoneforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+20000002121',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@serial-number-manager.test'],
            [
                'name' => 'Layla Rahal Stoneforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+20000002122',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stoneforge',
            'legal_name' => 'Stoneforge Serial Number Manager',
            'tagline' => 'Serial Number Manager in Cairo',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Egypt',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'address' => '312 Talaat Harb, Cairo, Egypt',
            'timezone' => 'Africa/Cairo',
            'locale' => 'ar_EG',
            'company_phone' => '+2000000212',
            'company_email' => 'hello@serial-number-manager.test',
            'whatsapp' => '2000000212',
            'service_area' => 'Cairo, Egypt',
            'tax_name' => 'VAT',
            'tax_rate' => '14',
            'invoice_prefix' => 'STON-0212',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SerialNumberManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Serial Number Manager record 1 · Omar Farouk Stoneforge · Stoneforge'],
            [
                'work_order_no' => 'Serial Number Manager record 1 · Omar Farouk Stoneforge · Stoneforge',
                'batch_code' => 'Cairo Batch 1',
                'qty_good' => 34,
                'opened_on' => '2026-12-24',
                'money_amount' => 4068.00,
                'source_name' => 'Omar Farouk Stoneforge'
            ]
        );
        SerialNumberManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Serial Number Manager record 2 · Layla Rahal Stoneforge · Stoneforge'],
            [
                'work_order_no' => 'Serial Number Manager record 2 · Layla Rahal Stoneforge · Stoneforge',
                'batch_code' => 'Cairo Batch 2',
                'qty_good' => 39,
                'opened_on' => '2026-12-25',
                'money_amount' => 4092.00,
                'source_name' => 'Layla Rahal Stoneforge'
            ]
        );
        SerialNumberManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Serial Number Manager record 3 · Hassan Farouk Stoneforge · Stoneforge'],
            [
                'work_order_no' => 'Serial Number Manager record 3 · Hassan Farouk Stoneforge · Stoneforge',
                'batch_code' => 'Cairo Batch 3',
                'qty_good' => 44,
                'opened_on' => '2026-12-26',
                'money_amount' => 4116.00,
                'source_name' => 'Hassan Farouk Stoneforge'
            ]
        );
        SerialNumberManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Serial Number Manager record 4 · Yara Rahal Stoneforge · Stoneforge'],
            [
                'work_order_no' => 'Serial Number Manager record 4 · Yara Rahal Stoneforge · Stoneforge',
                'batch_code' => 'Cairo Batch 4',
                'qty_good' => 49,
                'opened_on' => '2026-12-27',
                'money_amount' => 4140.00,
                'source_name' => 'Yara Rahal Stoneforge'
            ]
        );
        SerialNumberManagerParty::query()->updateOrCreate(
            ['account_name' => 'Serial Number Manager party 1 · Karim Farouk Stoneforge · Stoneforge'],
            [
                'account_name' => 'Serial Number Manager party 1 · Karim Farouk Stoneforge · Stoneforge',
                'contact_name' => 'Karim Farouk Stoneforge',
                'city_name' => 'Karim Farouk Stoneforge',
                'due_on' => '2026-12-24',
                'handler_name' => 'Karim Farouk Stoneforge',
                'sequence_no' => 34
            ]
        );
        SerialNumberManagerParty::query()->updateOrCreate(
            ['account_name' => 'Serial Number Manager party 2 · Hiba Rahal Stoneforge · Stoneforge'],
            [
                'account_name' => 'Serial Number Manager party 2 · Hiba Rahal Stoneforge · Stoneforge',
                'contact_name' => 'Hiba Rahal Stoneforge',
                'city_name' => 'Hiba Rahal Stoneforge',
                'due_on' => '2026-12-25',
                'handler_name' => 'Hiba Rahal Stoneforge',
                'sequence_no' => 39
            ]
        );
        SerialNumberManagerParty::query()->updateOrCreate(
            ['account_name' => 'Serial Number Manager party 3 · Samir Farouk Stoneforge · Stoneforge'],
            [
                'account_name' => 'Serial Number Manager party 3 · Samir Farouk Stoneforge · Stoneforge',
                'contact_name' => 'Samir Farouk Stoneforge',
                'city_name' => 'Samir Farouk Stoneforge',
                'due_on' => '2026-12-26',
                'handler_name' => 'Samir Farouk Stoneforge',
                'sequence_no' => 44
            ]
        );
        SerialNumberManagerParty::query()->updateOrCreate(
            ['account_name' => 'Serial Number Manager party 4 · Dina Rahal Stoneforge · Stoneforge'],
            [
                'account_name' => 'Serial Number Manager party 4 · Dina Rahal Stoneforge · Stoneforge',
                'contact_name' => 'Dina Rahal Stoneforge',
                'city_name' => 'Dina Rahal Stoneforge',
                'due_on' => '2026-12-27',
                'handler_name' => 'Dina Rahal Stoneforge',
                'sequence_no' => 49
            ]
        );
        SerialNumberManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Serial Number Manager cash 1 · Rashid Farouk Stoneforge · Stoneforge'],
            [
                'payer_name' => 'Serial Number Manager cash 1 · Rashid Farouk Stoneforge · Stoneforge',
                'due_on' => '2026-12-24',
                'net_amount' => 4090.00,
                'reference_code' => 'Cairo Reference 1',
                'chase_on' => '2026-12-24',
                'currency_code' => 'Cairo Currency 1'
            ]
        );
        SerialNumberManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Serial Number Manager cash 2 · Salma Rahal Stoneforge · Stoneforge'],
            [
                'payer_name' => 'Serial Number Manager cash 2 · Salma Rahal Stoneforge · Stoneforge',
                'due_on' => '2026-12-25',
                'net_amount' => 4114.00,
                'reference_code' => 'Cairo Reference 2',
                'chase_on' => '2026-12-25',
                'currency_code' => 'Cairo Currency 2'
            ]
        );
        SerialNumberManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Serial Number Manager cash 3 · Farid Farouk Stoneforge · Stoneforge'],
            [
                'payer_name' => 'Serial Number Manager cash 3 · Farid Farouk Stoneforge · Stoneforge',
                'due_on' => '2026-12-26',
                'net_amount' => 4138.00,
                'reference_code' => 'Cairo Reference 3',
                'chase_on' => '2026-12-26',
                'currency_code' => 'Cairo Currency 3'
            ]
        );
        SerialNumberManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Serial Number Manager cash 4 · Amira Rahal Stoneforge · Stoneforge'],
            [
                'payer_name' => 'Serial Number Manager cash 4 · Amira Rahal Stoneforge · Stoneforge',
                'due_on' => '2026-12-27',
                'net_amount' => 4162.00,
                'reference_code' => 'Cairo Reference 4',
                'chase_on' => '2026-12-27',
                'currency_code' => 'Cairo Currency 4'
            ]
        );
        SerialNumberManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Serial Number Manager crew 1 · Omar Farouk Stoneforge · Stoneforge'],
            [
                'role_title' => 'Serial Number Manager crew 1 · Omar Farouk Stoneforge · Stoneforge',
                'hourly_rate' => 4101.00,
                'hired_on' => '2026-12-24',
                'skill_name' => 'Omar Farouk Stoneforge',
                'crew_note' => 'Serial Number Manager crew 1 · Omar Farouk Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4101.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Omar Farouk Stoneforge'
            ]
        );
        SerialNumberManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Serial Number Manager crew 2 · Layla Rahal Stoneforge · Stoneforge'],
            [
                'role_title' => 'Serial Number Manager crew 2 · Layla Rahal Stoneforge · Stoneforge',
                'hourly_rate' => 4125.00,
                'hired_on' => '2026-12-25',
                'skill_name' => 'Layla Rahal Stoneforge',
                'crew_note' => 'Serial Number Manager crew 2 · Layla Rahal Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4125.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Layla Rahal Stoneforge'
            ]
        );
        SerialNumberManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Serial Number Manager crew 3 · Hassan Farouk Stoneforge · Stoneforge'],
            [
                'role_title' => 'Serial Number Manager crew 3 · Hassan Farouk Stoneforge · Stoneforge',
                'hourly_rate' => 4149.00,
                'hired_on' => '2026-12-26',
                'skill_name' => 'Hassan Farouk Stoneforge',
                'crew_note' => 'Serial Number Manager crew 3 · Hassan Farouk Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4149.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Hassan Farouk Stoneforge'
            ]
        );
        SerialNumberManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Serial Number Manager crew 4 · Yara Rahal Stoneforge · Stoneforge'],
            [
                'role_title' => 'Serial Number Manager crew 4 · Yara Rahal Stoneforge · Stoneforge',
                'hourly_rate' => 4173.00,
                'hired_on' => '2026-12-27',
                'skill_name' => 'Yara Rahal Stoneforge',
                'crew_note' => 'Serial Number Manager crew 4 · Yara Rahal Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4173.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Yara Rahal Stoneforge'
            ]
        );
        SerialNumberManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Serial Number Manager supply 1 · Karim Farouk Stoneforge · Stoneforge'],
            [
                'item_name' => 'Serial Number Manager supply 1 · Karim Farouk Stoneforge · Stoneforge',
                'pack_qty' => 34,
                'preferred' => true,
                'min_order' => 34,
                'contract_until' => '2026-12-24',
                'tax_number' => 'Cairo Tax number 1'
            ]
        );
        SerialNumberManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Serial Number Manager supply 2 · Hiba Rahal Stoneforge · Stoneforge'],
            [
                'item_name' => 'Serial Number Manager supply 2 · Hiba Rahal Stoneforge · Stoneforge',
                'pack_qty' => 39,
                'preferred' => false,
                'min_order' => 39,
                'contract_until' => '2026-12-25',
                'tax_number' => 'Cairo Tax number 2'
            ]
        );
        SerialNumberManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Serial Number Manager supply 3 · Samir Farouk Stoneforge · Stoneforge'],
            [
                'item_name' => 'Serial Number Manager supply 3 · Samir Farouk Stoneforge · Stoneforge',
                'pack_qty' => 44,
                'preferred' => true,
                'min_order' => 44,
                'contract_until' => '2026-12-26',
                'tax_number' => 'Cairo Tax number 3'
            ]
        );
        SerialNumberManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Serial Number Manager supply 4 · Dina Rahal Stoneforge · Stoneforge'],
            [
                'item_name' => 'Serial Number Manager supply 4 · Dina Rahal Stoneforge · Stoneforge',
                'pack_qty' => 49,
                'preferred' => false,
                'min_order' => 49,
                'contract_until' => '2026-12-27',
                'tax_number' => 'Cairo Tax number 4'
            ]
        );
        SerialNumberManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Serial Number Manager diary 1 · Rashid Farouk Stoneforge · Stoneforge'],
            [
                'location_name' => 'Serial Number Manager diary 1 · Rashid Farouk Stoneforge · Stoneforge',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => true,
                'minutes_spent' => 34,
                'diary_note' => 'Serial Number Manager diary 1 · Rashid Farouk Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4123.00 EGP. It belongs on the Diary · Stoneforge book and is not reused by another application.',
                'happened_on' => '2026-12-24'
            ]
        );
        SerialNumberManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Serial Number Manager diary 2 · Salma Rahal Stoneforge · Stoneforge'],
            [
                'location_name' => 'Serial Number Manager diary 2 · Salma Rahal Stoneforge · Stoneforge',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => false,
                'minutes_spent' => 39,
                'diary_note' => 'Serial Number Manager diary 2 · Salma Rahal Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4147.00 EGP. It belongs on the Diary · Stoneforge book and is not reused by another application.',
                'happened_on' => '2026-12-25'
            ]
        );
        SerialNumberManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Serial Number Manager diary 3 · Farid Farouk Stoneforge · Stoneforge'],
            [
                'location_name' => 'Serial Number Manager diary 3 · Farid Farouk Stoneforge · Stoneforge',
                'follow_up_on' => '2026-12-26',
                'closed_flag' => true,
                'minutes_spent' => 44,
                'diary_note' => 'Serial Number Manager diary 3 · Farid Farouk Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4171.00 EGP. It belongs on the Diary · Stoneforge book and is not reused by another application.',
                'happened_on' => '2026-12-26'
            ]
        );
        SerialNumberManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Serial Number Manager diary 4 · Amira Rahal Stoneforge · Stoneforge'],
            [
                'location_name' => 'Serial Number Manager diary 4 · Amira Rahal Stoneforge · Stoneforge',
                'follow_up_on' => '2026-12-27',
                'closed_flag' => false,
                'minutes_spent' => 49,
                'diary_note' => 'Serial Number Manager diary 4 · Amira Rahal Stoneforge · Stoneforge is a manufacturing row for Stoneforge in Cairo, Egypt. The amount on this row is 4195.00 EGP. It belongs on the Diary · Stoneforge book and is not reused by another application.',
                'happened_on' => '2026-12-27'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'serial-number-manager-open'],
            [
                'title' => 'How Stoneforge opens Serial Number Manager',
                'excerpt' => 'Serial Number Manager at Stoneforge is how a Cairo plant opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Stoneforge in Cairo runs Serial Number Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'serial-number-manager-monday'],
            [
                'title' => 'Serial Number Manager Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Serial Number Manager, then Money · Stoneforge, then Diary · Stoneforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
