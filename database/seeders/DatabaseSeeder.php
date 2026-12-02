<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VendorPaymentFoodRecord;
use App\Models\VendorPaymentFoodParty;
use App\Models\VendorPaymentFoodCash;
use App\Models\VendorPaymentFoodCrew;
use App\Models\VendorPaymentFoodSupply;
use App\Models\VendorPaymentFoodDiary;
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
                'name' => 'Fielddesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000108',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vendor-payment-food.test'],
            [
                'name' => 'Elena Lind Fielddesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000001081',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@vendor-payment-food.test'],
            [
                'name' => 'Jonas Keller Fielddesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000001082',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fielddesk',
            'legal_name' => 'Fielddesk Vendor Payment Food',
            'tagline' => 'Vendor Payment Food in Paris',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '208 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000108',
            'company_email' => 'hello@vendor-payment-food.test',
            'whatsapp' => '3300000108',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'FIEL-0108',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                VendorPaymentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Vendor Payment Food record 1 · Elena Lind Fielddesk · Fielddesk'],
            [
                'ticket_no' => 'Vendor Payment Food record 1 · Elena Lind Fielddesk · Fielddesk',
                'table_code' => 'Paris Table 1',
                'cover_count' => 20,
                'priority_band' => 'low',
                'tax_amount' => 2092.00,
                'external_ref' => 'Paris External reference 1'
            ]
        );
        VendorPaymentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Vendor Payment Food record 2 · Jonas Keller Fielddesk · Fielddesk'],
            [
                'ticket_no' => 'Vendor Payment Food record 2 · Jonas Keller Fielddesk · Fielddesk',
                'table_code' => 'Paris Table 2',
                'cover_count' => 25,
                'priority_band' => 'normal',
                'tax_amount' => 2116.00,
                'external_ref' => 'Paris External reference 2'
            ]
        );
        VendorPaymentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Vendor Payment Food record 3 · Ines Lind Fielddesk · Fielddesk'],
            [
                'ticket_no' => 'Vendor Payment Food record 3 · Ines Lind Fielddesk · Fielddesk',
                'table_code' => 'Paris Table 3',
                'cover_count' => 30,
                'priority_band' => 'high',
                'tax_amount' => 2140.00,
                'external_ref' => 'Paris External reference 3'
            ]
        );
        VendorPaymentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Vendor Payment Food record 4 · Hugo Keller Fielddesk · Fielddesk'],
            [
                'ticket_no' => 'Vendor Payment Food record 4 · Hugo Keller Fielddesk · Fielddesk',
                'table_code' => 'Paris Table 4',
                'cover_count' => 35,
                'priority_band' => 'urgent',
                'tax_amount' => 2164.00,
                'external_ref' => 'Paris External reference 4'
            ]
        );
        VendorPaymentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Vendor Payment Food party 1 · Greta Lind Fielddesk · Fielddesk'],
            [
                'guest_name' => 'Vendor Payment Food party 1 · Greta Lind Fielddesk · Fielddesk',
                'favourite_dish' => 'Paris Favourite dish 1',
                'cover_count' => 20,
                'guest_note' => 'Vendor Payment Food party 1 · Greta Lind Fielddesk · Fielddesk is a restaurant row for Fielddesk in Paris, France. The amount on this row is 2103.00 EUR. It belongs on the Accounts · Vendor Payment Food book and is not reused by another application.',
                'credit_ok' => true,
                'reference_code' => 'Paris Reference 1'
            ]
        );
        VendorPaymentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Vendor Payment Food party 2 · Luca Keller Fielddesk · Fielddesk'],
            [
                'guest_name' => 'Vendor Payment Food party 2 · Luca Keller Fielddesk · Fielddesk',
                'favourite_dish' => 'Paris Favourite dish 2',
                'cover_count' => 25,
                'guest_note' => 'Vendor Payment Food party 2 · Luca Keller Fielddesk · Fielddesk is a restaurant row for Fielddesk in Paris, France. The amount on this row is 2127.00 EUR. It belongs on the Accounts · Vendor Payment Food book and is not reused by another application.',
                'credit_ok' => false,
                'reference_code' => 'Paris Reference 2'
            ]
        );
        VendorPaymentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Vendor Payment Food party 3 · Freya Lind Fielddesk · Fielddesk'],
            [
                'guest_name' => 'Vendor Payment Food party 3 · Freya Lind Fielddesk · Fielddesk',
                'favourite_dish' => 'Paris Favourite dish 3',
                'cover_count' => 30,
                'guest_note' => 'Vendor Payment Food party 3 · Freya Lind Fielddesk · Fielddesk is a restaurant row for Fielddesk in Paris, France. The amount on this row is 2151.00 EUR. It belongs on the Accounts · Vendor Payment Food book and is not reused by another application.',
                'credit_ok' => true,
                'reference_code' => 'Paris Reference 3'
            ]
        );
        VendorPaymentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Vendor Payment Food party 4 · Mateo Keller Fielddesk · Fielddesk'],
            [
                'guest_name' => 'Vendor Payment Food party 4 · Mateo Keller Fielddesk · Fielddesk',
                'favourite_dish' => 'Paris Favourite dish 4',
                'cover_count' => 35,
                'guest_note' => 'Vendor Payment Food party 4 · Mateo Keller Fielddesk · Fielddesk is a restaurant row for Fielddesk in Paris, France. The amount on this row is 2175.00 EUR. It belongs on the Accounts · Vendor Payment Food book and is not reused by another application.',
                'credit_ok' => false,
                'reference_code' => 'Paris Reference 4'
            ]
        );
        VendorPaymentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Payment Food cash 1 · Clara Lind Fielddesk · Fielddesk'],
            [
                'money_title' => 'Vendor Payment Food cash 1 · Clara Lind Fielddesk · Fielddesk',
                'due_on' => '2026-12-01',
                'paid_amount' => 2114.00,
                'currency_code' => 'Paris Currency 1',
                'late_fee' => 2114.00,
                'approved_flag' => true
            ]
        );
        VendorPaymentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Payment Food cash 2 · Soren Keller Fielddesk · Fielddesk'],
            [
                'money_title' => 'Vendor Payment Food cash 2 · Soren Keller Fielddesk · Fielddesk',
                'due_on' => '2026-12-02',
                'paid_amount' => 2138.00,
                'currency_code' => 'Paris Currency 2',
                'late_fee' => 2138.00,
                'approved_flag' => false
            ]
        );
        VendorPaymentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Payment Food cash 3 · Petra Lind Fielddesk · Fielddesk'],
            [
                'money_title' => 'Vendor Payment Food cash 3 · Petra Lind Fielddesk · Fielddesk',
                'due_on' => '2026-12-03',
                'paid_amount' => 2162.00,
                'currency_code' => 'Paris Currency 3',
                'late_fee' => 2162.00,
                'approved_flag' => true
            ]
        );
        VendorPaymentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Payment Food cash 4 · Nolan Keller Fielddesk · Fielddesk'],
            [
                'money_title' => 'Vendor Payment Food cash 4 · Nolan Keller Fielddesk · Fielddesk',
                'due_on' => '2026-12-04',
                'paid_amount' => 2186.00,
                'currency_code' => 'Paris Currency 4',
                'late_fee' => 2186.00,
                'approved_flag' => false
            ]
        );
        VendorPaymentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Payment Food crew 1 · Elena Lind Fielddesk · Fielddesk'],
            [
                'crew_name' => 'Vendor Payment Food crew 1 · Elena Lind Fielddesk · Fielddesk',
                'phone_no' => 'Paris Phone 1',
                'hired_on' => '2026-12-01',
                'hours_week' => 20,
                'active_crew' => true,
                'skill_name' => 'Elena Lind Fielddesk'
            ]
        );
        VendorPaymentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Payment Food crew 2 · Jonas Keller Fielddesk · Fielddesk'],
            [
                'crew_name' => 'Vendor Payment Food crew 2 · Jonas Keller Fielddesk · Fielddesk',
                'phone_no' => 'Paris Phone 2',
                'hired_on' => '2026-12-02',
                'hours_week' => 25,
                'active_crew' => false,
                'skill_name' => 'Jonas Keller Fielddesk'
            ]
        );
        VendorPaymentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Payment Food crew 3 · Ines Lind Fielddesk · Fielddesk'],
            [
                'crew_name' => 'Vendor Payment Food crew 3 · Ines Lind Fielddesk · Fielddesk',
                'phone_no' => 'Paris Phone 3',
                'hired_on' => '2026-12-03',
                'hours_week' => 30,
                'active_crew' => true,
                'skill_name' => 'Ines Lind Fielddesk'
            ]
        );
        VendorPaymentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Payment Food crew 4 · Hugo Keller Fielddesk · Fielddesk'],
            [
                'crew_name' => 'Vendor Payment Food crew 4 · Hugo Keller Fielddesk · Fielddesk',
                'phone_no' => 'Paris Phone 4',
                'hired_on' => '2026-12-04',
                'hours_week' => 35,
                'active_crew' => false,
                'skill_name' => 'Hugo Keller Fielddesk'
            ]
        );
        VendorPaymentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Payment Food supply 1 · Greta Lind Fielddesk · Fielddesk'],
            [
                'supplier_name' => 'Vendor Payment Food supply 1 · Greta Lind Fielddesk · Fielddesk',
                'last_cost' => 2136.00,
                'next_delivery' => '2026-12-01',
                'preferred' => true,
                'min_order' => 20,
                'currency_code' => 'Paris Currency 1'
            ]
        );
        VendorPaymentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Payment Food supply 2 · Luca Keller Fielddesk · Fielddesk'],
            [
                'supplier_name' => 'Vendor Payment Food supply 2 · Luca Keller Fielddesk · Fielddesk',
                'last_cost' => 2160.00,
                'next_delivery' => '2026-12-02',
                'preferred' => false,
                'min_order' => 25,
                'currency_code' => 'Paris Currency 2'
            ]
        );
        VendorPaymentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Payment Food supply 3 · Freya Lind Fielddesk · Fielddesk'],
            [
                'supplier_name' => 'Vendor Payment Food supply 3 · Freya Lind Fielddesk · Fielddesk',
                'last_cost' => 2184.00,
                'next_delivery' => '2026-12-03',
                'preferred' => true,
                'min_order' => 30,
                'currency_code' => 'Paris Currency 3'
            ]
        );
        VendorPaymentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Payment Food supply 4 · Mateo Keller Fielddesk · Fielddesk'],
            [
                'supplier_name' => 'Vendor Payment Food supply 4 · Mateo Keller Fielddesk · Fielddesk',
                'last_cost' => 2208.00,
                'next_delivery' => '2026-12-04',
                'preferred' => false,
                'min_order' => 35,
                'currency_code' => 'Paris Currency 4'
            ]
        );
        VendorPaymentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Payment Food diary 1 · Clara Lind Fielddesk · Fielddesk'],
            [
                'entry_title' => 'Vendor Payment Food diary 1 · Clara Lind Fielddesk · Fielddesk',
                'location_name' => 'Clara Lind Fielddesk',
                'severity' => 'info',
                'witness_name' => 'Clara Lind Fielddesk',
                'attachment_ref' => 'Paris File reference 1',
                'next_step' => 'Paris Next step 1'
            ]
        );
        VendorPaymentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Payment Food diary 2 · Soren Keller Fielddesk · Fielddesk'],
            [
                'entry_title' => 'Vendor Payment Food diary 2 · Soren Keller Fielddesk · Fielddesk',
                'location_name' => 'Soren Keller Fielddesk',
                'severity' => 'watch',
                'witness_name' => 'Soren Keller Fielddesk',
                'attachment_ref' => 'Paris File reference 2',
                'next_step' => 'Paris Next step 2'
            ]
        );
        VendorPaymentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Payment Food diary 3 · Petra Lind Fielddesk · Fielddesk'],
            [
                'entry_title' => 'Vendor Payment Food diary 3 · Petra Lind Fielddesk · Fielddesk',
                'location_name' => 'Petra Lind Fielddesk',
                'severity' => 'act',
                'witness_name' => 'Petra Lind Fielddesk',
                'attachment_ref' => 'Paris File reference 3',
                'next_step' => 'Paris Next step 3'
            ]
        );
        VendorPaymentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Payment Food diary 4 · Nolan Keller Fielddesk · Fielddesk'],
            [
                'entry_title' => 'Vendor Payment Food diary 4 · Nolan Keller Fielddesk · Fielddesk',
                'location_name' => 'Nolan Keller Fielddesk',
                'severity' => 'stop',
                'witness_name' => 'Nolan Keller Fielddesk',
                'attachment_ref' => 'Paris File reference 4',
                'next_step' => 'Paris Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'vendor-payment-food-open'],
            [
                'title' => 'How Fielddesk opens Vendor Payment Food',
                'excerpt' => 'Vendor Payment Food at Fielddesk is how a Paris kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Fielddesk in Paris runs Vendor Payment Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'vendor-payment-food-monday'],
            [
                'title' => 'Vendor Payment Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Vendor Payment Food, then Money · Fielddesk, then Diary · Fielddesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
