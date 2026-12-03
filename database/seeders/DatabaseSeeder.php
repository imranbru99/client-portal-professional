<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientPortalProfessionalRecord;
use App\Models\ClientPortalProfessionalParty;
use App\Models\ClientPortalProfessionalCash;
use App\Models\ClientPortalProfessionalCrew;
use App\Models\ClientPortalProfessionalSupply;
use App\Models\ClientPortalProfessionalDiary;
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
                'name' => 'Stonegate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000612',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-portal-professional.test'],
            [
                'name' => 'Elena Novak Stonegate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000006121',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-portal-professional.test'],
            [
                'name' => 'Jonas Vogel Stonegate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000006122',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stonegate',
            'legal_name' => 'Stonegate Client Portal Professional',
            'tagline' => 'Client Portal Professional in Dublin',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '712 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000612',
            'company_email' => 'hello@client-portal-professional.test',
            'whatsapp' => '35300000612',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'STON-0612',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientPortalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Portal Professional record 1 · Elena Novak Stonegate · Stonegate'],
            [
                'matter_code' => 'Client Portal Professional record 1 · Elena Novak Stonegate · Stonegate',
                'client_name' => 'Elena Novak Stonegate',
                'handler_name' => 'Elena Novak Stonegate',
                'balance_due' => 2068.00,
                'external_ref' => 'Dublin External reference 1',
                'renewal_on' => '2026-12-19'
            ]
        );
        ClientPortalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Portal Professional record 2 · Jonas Vogel Stonegate · Stonegate'],
            [
                'matter_code' => 'Client Portal Professional record 2 · Jonas Vogel Stonegate · Stonegate',
                'client_name' => 'Jonas Vogel Stonegate',
                'handler_name' => 'Jonas Vogel Stonegate',
                'balance_due' => 2092.00,
                'external_ref' => 'Dublin External reference 2',
                'renewal_on' => '2026-12-20'
            ]
        );
        ClientPortalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Portal Professional record 3 · Ines Novak Stonegate · Stonegate'],
            [
                'matter_code' => 'Client Portal Professional record 3 · Ines Novak Stonegate · Stonegate',
                'client_name' => 'Ines Novak Stonegate',
                'handler_name' => 'Ines Novak Stonegate',
                'balance_due' => 2116.00,
                'external_ref' => 'Dublin External reference 3',
                'renewal_on' => '2026-12-21'
            ]
        );
        ClientPortalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Portal Professional record 4 · Hugo Vogel Stonegate · Stonegate'],
            [
                'matter_code' => 'Client Portal Professional record 4 · Hugo Vogel Stonegate · Stonegate',
                'client_name' => 'Hugo Vogel Stonegate',
                'handler_name' => 'Hugo Vogel Stonegate',
                'balance_due' => 2140.00,
                'external_ref' => 'Dublin External reference 4',
                'renewal_on' => '2026-12-22'
            ]
        );
        ClientPortalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Professional party 1 · Greta Novak Stonegate · Stonegate'],
            [
                'account_name' => 'Client Portal Professional party 1 · Greta Novak Stonegate · Stonegate',
                'contact_name' => 'Greta Novak Stonegate',
                'reference_code' => 'Dublin Reference 1',
                'priority_band' => 'low',
                'channel_name' => 'Greta Novak Stonegate',
                'window_start' => '2026-12-19 08:15:00'
            ]
        );
        ClientPortalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Professional party 2 · Luca Vogel Stonegate · Stonegate'],
            [
                'account_name' => 'Client Portal Professional party 2 · Luca Vogel Stonegate · Stonegate',
                'contact_name' => 'Luca Vogel Stonegate',
                'reference_code' => 'Dublin Reference 2',
                'priority_band' => 'normal',
                'channel_name' => 'Luca Vogel Stonegate',
                'window_start' => '2026-12-20 09:15:00'
            ]
        );
        ClientPortalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Professional party 3 · Freya Novak Stonegate · Stonegate'],
            [
                'account_name' => 'Client Portal Professional party 3 · Freya Novak Stonegate · Stonegate',
                'contact_name' => 'Freya Novak Stonegate',
                'reference_code' => 'Dublin Reference 3',
                'priority_band' => 'high',
                'channel_name' => 'Freya Novak Stonegate',
                'window_start' => '2026-12-21 10:15:00'
            ]
        );
        ClientPortalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Professional party 4 · Mateo Vogel Stonegate · Stonegate'],
            [
                'account_name' => 'Client Portal Professional party 4 · Mateo Vogel Stonegate · Stonegate',
                'contact_name' => 'Mateo Vogel Stonegate',
                'reference_code' => 'Dublin Reference 4',
                'priority_band' => 'urgent',
                'channel_name' => 'Mateo Vogel Stonegate',
                'window_start' => '2026-12-22 11:15:00'
            ]
        );
        ClientPortalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Professional cash 1 · Clara Novak Stonegate · Stonegate'],
            [
                'money_title' => 'Client Portal Professional cash 1 · Clara Novak Stonegate · Stonegate',
                'tax_amount' => 2090.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'currency_code' => 'Dublin Currency 1',
                'approved_flag' => true
            ]
        );
        ClientPortalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Professional cash 2 · Soren Vogel Stonegate · Stonegate'],
            [
                'money_title' => 'Client Portal Professional cash 2 · Soren Vogel Stonegate · Stonegate',
                'tax_amount' => 2114.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'currency_code' => 'Dublin Currency 2',
                'approved_flag' => false
            ]
        );
        ClientPortalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Professional cash 3 · Petra Novak Stonegate · Stonegate'],
            [
                'money_title' => 'Client Portal Professional cash 3 · Petra Novak Stonegate · Stonegate',
                'tax_amount' => 2138.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'currency_code' => 'Dublin Currency 3',
                'approved_flag' => true
            ]
        );
        ClientPortalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Professional cash 4 · Nolan Vogel Stonegate · Stonegate'],
            [
                'money_title' => 'Client Portal Professional cash 4 · Nolan Vogel Stonegate · Stonegate',
                'tax_amount' => 2162.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'currency_code' => 'Dublin Currency 4',
                'approved_flag' => false
            ]
        );
        ClientPortalProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Professional crew 1 · Elena Novak Stonegate · Stonegate'],
            [
                'crew_name' => 'Client Portal Professional crew 1 · Elena Novak Stonegate · Stonegate',
                'hours_week' => 74,
                'active_crew' => true,
                'skill_name' => 'Elena Novak Stonegate',
                'review_on' => '2026-12-19',
                'overtime_ok' => true
            ]
        );
        ClientPortalProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Professional crew 2 · Jonas Vogel Stonegate · Stonegate'],
            [
                'crew_name' => 'Client Portal Professional crew 2 · Jonas Vogel Stonegate · Stonegate',
                'hours_week' => 79,
                'active_crew' => false,
                'skill_name' => 'Jonas Vogel Stonegate',
                'review_on' => '2026-12-20',
                'overtime_ok' => false
            ]
        );
        ClientPortalProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Professional crew 3 · Ines Novak Stonegate · Stonegate'],
            [
                'crew_name' => 'Client Portal Professional crew 3 · Ines Novak Stonegate · Stonegate',
                'hours_week' => 84,
                'active_crew' => true,
                'skill_name' => 'Ines Novak Stonegate',
                'review_on' => '2026-12-21',
                'overtime_ok' => true
            ]
        );
        ClientPortalProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Professional crew 4 · Hugo Vogel Stonegate · Stonegate'],
            [
                'crew_name' => 'Client Portal Professional crew 4 · Hugo Vogel Stonegate · Stonegate',
                'hours_week' => 89,
                'active_crew' => false,
                'skill_name' => 'Hugo Vogel Stonegate',
                'review_on' => '2026-12-22',
                'overtime_ok' => false
            ]
        );
        ClientPortalProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Professional supply 1 · Greta Novak Stonegate · Stonegate'],
            [
                'supplier_name' => 'Client Portal Professional supply 1 · Greta Novak Stonegate · Stonegate',
                'preferred' => true,
                'contact_name' => 'Greta Novak Stonegate',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Novak Stonegate',
                'tax_number' => 'Dublin Tax number 1'
            ]
        );
        ClientPortalProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Professional supply 2 · Luca Vogel Stonegate · Stonegate'],
            [
                'supplier_name' => 'Client Portal Professional supply 2 · Luca Vogel Stonegate · Stonegate',
                'preferred' => false,
                'contact_name' => 'Luca Vogel Stonegate',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Vogel Stonegate',
                'tax_number' => 'Dublin Tax number 2'
            ]
        );
        ClientPortalProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Professional supply 3 · Freya Novak Stonegate · Stonegate'],
            [
                'supplier_name' => 'Client Portal Professional supply 3 · Freya Novak Stonegate · Stonegate',
                'preferred' => true,
                'contact_name' => 'Freya Novak Stonegate',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Novak Stonegate',
                'tax_number' => 'Dublin Tax number 3'
            ]
        );
        ClientPortalProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Professional supply 4 · Mateo Vogel Stonegate · Stonegate'],
            [
                'supplier_name' => 'Client Portal Professional supply 4 · Mateo Vogel Stonegate · Stonegate',
                'preferred' => false,
                'contact_name' => 'Mateo Vogel Stonegate',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Vogel Stonegate',
                'tax_number' => 'Dublin Tax number 4'
            ]
        );
        ClientPortalProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Professional diary 1 · Clara Novak Stonegate · Stonegate'],
            [
                'owner_name' => 'Client Portal Professional diary 1 · Clara Novak Stonegate · Stonegate',
                'location_name' => 'Clara Novak Stonegate',
                'severity' => 'info',
                'public_flag' => true,
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 08:15:00'
            ]
        );
        ClientPortalProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Professional diary 2 · Soren Vogel Stonegate · Stonegate'],
            [
                'owner_name' => 'Client Portal Professional diary 2 · Soren Vogel Stonegate · Stonegate',
                'location_name' => 'Soren Vogel Stonegate',
                'severity' => 'watch',
                'public_flag' => false,
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 09:15:00'
            ]
        );
        ClientPortalProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Professional diary 3 · Petra Novak Stonegate · Stonegate'],
            [
                'owner_name' => 'Client Portal Professional diary 3 · Petra Novak Stonegate · Stonegate',
                'location_name' => 'Petra Novak Stonegate',
                'severity' => 'act',
                'public_flag' => true,
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 10:15:00'
            ]
        );
        ClientPortalProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Client Portal Professional diary 4 · Nolan Vogel Stonegate · Stonegate'],
            [
                'owner_name' => 'Client Portal Professional diary 4 · Nolan Vogel Stonegate · Stonegate',
                'location_name' => 'Nolan Vogel Stonegate',
                'severity' => 'stop',
                'public_flag' => false,
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-portal-professional-open'],
            [
                'title' => 'How Stonegate opens Client Portal Professional',
                'excerpt' => 'Client Portal Professional at Stonegate is how a Dublin office opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Stonegate in Dublin runs Client Portal Professional from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-portal-professional-monday'],
            [
                'title' => 'Client Portal Professional Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Client Portal Professional, then Money · Stonegate, then Diary · Stonegate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
