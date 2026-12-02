<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DailySalesRestaurantRecord;
use App\Models\DailySalesRestaurantParty;
use App\Models\DailySalesRestaurantCash;
use App\Models\DailySalesRestaurantCrew;
use App\Models\DailySalesRestaurantSupply;
use App\Models\DailySalesRestaurantDiary;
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
                'name' => 'Orchardworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000091',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@daily-sales-restaurant.test'],
            [
                'name' => 'Elena Berg Orchardworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000000911',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@daily-sales-restaurant.test'],
            [
                'name' => 'Jonas Rossi Orchardworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000000912',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardworks',
            'legal_name' => 'Orchardworks Daily Sales Restaurant',
            'tagline' => 'Daily Sales Restaurant in Sydney',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '191 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000091',
            'company_email' => 'hello@daily-sales-restaurant.test',
            'whatsapp' => '6100000091',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'ORCH-0091',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DailySalesRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Daily Sales Restaurant record 1 · Elena Berg Orchardworks · Orchardworks'],
            [
                'ticket_no' => 'Daily Sales Restaurant record 1 · Elena Berg Orchardworks · Orchardworks',
                'table_code' => 'Sydney Table 1',
                'cover_count' => 3,
                'opened_on' => '2026-12-11',
                'location_name' => 'Elena Berg Orchardworks',
                'money_amount' => 1769.00
            ]
        );
        DailySalesRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Daily Sales Restaurant record 2 · Jonas Rossi Orchardworks · Orchardworks'],
            [
                'ticket_no' => 'Daily Sales Restaurant record 2 · Jonas Rossi Orchardworks · Orchardworks',
                'table_code' => 'Sydney Table 2',
                'cover_count' => 8,
                'opened_on' => '2026-12-12',
                'location_name' => 'Jonas Rossi Orchardworks',
                'money_amount' => 1793.00
            ]
        );
        DailySalesRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Daily Sales Restaurant record 3 · Ines Berg Orchardworks · Orchardworks'],
            [
                'ticket_no' => 'Daily Sales Restaurant record 3 · Ines Berg Orchardworks · Orchardworks',
                'table_code' => 'Sydney Table 3',
                'cover_count' => 13,
                'opened_on' => '2026-12-13',
                'location_name' => 'Ines Berg Orchardworks',
                'money_amount' => 1817.00
            ]
        );
        DailySalesRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Daily Sales Restaurant record 4 · Hugo Rossi Orchardworks · Orchardworks'],
            [
                'ticket_no' => 'Daily Sales Restaurant record 4 · Hugo Rossi Orchardworks · Orchardworks',
                'table_code' => 'Sydney Table 4',
                'cover_count' => 18,
                'opened_on' => '2026-12-14',
                'location_name' => 'Hugo Rossi Orchardworks',
                'money_amount' => 1841.00
            ]
        );
        DailySalesRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Daily Sales Restaurant party 1 · Greta Berg Orchardworks · Orchardworks'],
            [
                'guest_name' => 'Daily Sales Restaurant party 1 · Greta Berg Orchardworks · Orchardworks',
                'favourite_dish' => 'Sydney Favourite dish 1',
                'cover_count' => 3,
                'house_account' => true,
                'opened_on' => '2026-12-11',
                'external_ref' => 'Sydney External reference 1'
            ]
        );
        DailySalesRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Daily Sales Restaurant party 2 · Luca Rossi Orchardworks · Orchardworks'],
            [
                'guest_name' => 'Daily Sales Restaurant party 2 · Luca Rossi Orchardworks · Orchardworks',
                'favourite_dish' => 'Sydney Favourite dish 2',
                'cover_count' => 8,
                'house_account' => false,
                'opened_on' => '2026-12-12',
                'external_ref' => 'Sydney External reference 2'
            ]
        );
        DailySalesRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Daily Sales Restaurant party 3 · Freya Berg Orchardworks · Orchardworks'],
            [
                'guest_name' => 'Daily Sales Restaurant party 3 · Freya Berg Orchardworks · Orchardworks',
                'favourite_dish' => 'Sydney Favourite dish 3',
                'cover_count' => 13,
                'house_account' => true,
                'opened_on' => '2026-12-13',
                'external_ref' => 'Sydney External reference 3'
            ]
        );
        DailySalesRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Daily Sales Restaurant party 4 · Mateo Rossi Orchardworks · Orchardworks'],
            [
                'guest_name' => 'Daily Sales Restaurant party 4 · Mateo Rossi Orchardworks · Orchardworks',
                'favourite_dish' => 'Sydney Favourite dish 4',
                'cover_count' => 18,
                'house_account' => false,
                'opened_on' => '2026-12-14',
                'external_ref' => 'Sydney External reference 4'
            ]
        );
        DailySalesRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Restaurant cash 1 · Clara Berg Orchardworks · Orchardworks'],
            [
                'money_title' => 'Daily Sales Restaurant cash 1 · Clara Berg Orchardworks · Orchardworks',
                'due_on' => '2026-12-11',
                'net_amount' => 1791.00,
                'paid_amount' => 1791.00,
                'currency_code' => 'Sydney Currency 1',
                'approved_flag' => true
            ]
        );
        DailySalesRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Restaurant cash 2 · Soren Rossi Orchardworks · Orchardworks'],
            [
                'money_title' => 'Daily Sales Restaurant cash 2 · Soren Rossi Orchardworks · Orchardworks',
                'due_on' => '2026-12-12',
                'net_amount' => 1815.00,
                'paid_amount' => 1815.00,
                'currency_code' => 'Sydney Currency 2',
                'approved_flag' => false
            ]
        );
        DailySalesRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Restaurant cash 3 · Petra Berg Orchardworks · Orchardworks'],
            [
                'money_title' => 'Daily Sales Restaurant cash 3 · Petra Berg Orchardworks · Orchardworks',
                'due_on' => '2026-12-13',
                'net_amount' => 1839.00,
                'paid_amount' => 1839.00,
                'currency_code' => 'Sydney Currency 3',
                'approved_flag' => true
            ]
        );
        DailySalesRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Restaurant cash 4 · Nolan Rossi Orchardworks · Orchardworks'],
            [
                'money_title' => 'Daily Sales Restaurant cash 4 · Nolan Rossi Orchardworks · Orchardworks',
                'due_on' => '2026-12-14',
                'net_amount' => 1863.00,
                'paid_amount' => 1863.00,
                'currency_code' => 'Sydney Currency 4',
                'approved_flag' => false
            ]
        );
        DailySalesRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Restaurant crew 1 · Elena Berg Orchardworks · Orchardworks'],
            [
                'crew_name' => 'Daily Sales Restaurant crew 1 · Elena Berg Orchardworks · Orchardworks',
                'hourly_rate' => 1802.00,
                'hired_on' => '2026-12-11',
                'active_crew' => true,
                'station_name' => 'Elena Berg Orchardworks',
                'language_name' => 'Elena Berg Orchardworks'
            ]
        );
        DailySalesRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Restaurant crew 2 · Jonas Rossi Orchardworks · Orchardworks'],
            [
                'crew_name' => 'Daily Sales Restaurant crew 2 · Jonas Rossi Orchardworks · Orchardworks',
                'hourly_rate' => 1826.00,
                'hired_on' => '2026-12-12',
                'active_crew' => false,
                'station_name' => 'Jonas Rossi Orchardworks',
                'language_name' => 'Jonas Rossi Orchardworks'
            ]
        );
        DailySalesRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Restaurant crew 3 · Ines Berg Orchardworks · Orchardworks'],
            [
                'crew_name' => 'Daily Sales Restaurant crew 3 · Ines Berg Orchardworks · Orchardworks',
                'hourly_rate' => 1850.00,
                'hired_on' => '2026-12-13',
                'active_crew' => true,
                'station_name' => 'Ines Berg Orchardworks',
                'language_name' => 'Ines Berg Orchardworks'
            ]
        );
        DailySalesRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Restaurant crew 4 · Hugo Rossi Orchardworks · Orchardworks'],
            [
                'crew_name' => 'Daily Sales Restaurant crew 4 · Hugo Rossi Orchardworks · Orchardworks',
                'hourly_rate' => 1874.00,
                'hired_on' => '2026-12-14',
                'active_crew' => false,
                'station_name' => 'Hugo Rossi Orchardworks',
                'language_name' => 'Hugo Rossi Orchardworks'
            ]
        );
        DailySalesRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Restaurant supply 1 · Greta Berg Orchardworks · Orchardworks'],
            [
                'supplier_name' => 'Daily Sales Restaurant supply 1 · Greta Berg Orchardworks · Orchardworks',
                'pack_qty' => 3,
                'next_delivery' => '2026-12-11',
                'min_order' => 3,
                'contract_until' => '2026-12-11',
                'currency_code' => 'Sydney Currency 1'
            ]
        );
        DailySalesRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Restaurant supply 2 · Luca Rossi Orchardworks · Orchardworks'],
            [
                'supplier_name' => 'Daily Sales Restaurant supply 2 · Luca Rossi Orchardworks · Orchardworks',
                'pack_qty' => 8,
                'next_delivery' => '2026-12-12',
                'min_order' => 8,
                'contract_until' => '2026-12-12',
                'currency_code' => 'Sydney Currency 2'
            ]
        );
        DailySalesRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Restaurant supply 3 · Freya Berg Orchardworks · Orchardworks'],
            [
                'supplier_name' => 'Daily Sales Restaurant supply 3 · Freya Berg Orchardworks · Orchardworks',
                'pack_qty' => 13,
                'next_delivery' => '2026-12-13',
                'min_order' => 13,
                'contract_until' => '2026-12-13',
                'currency_code' => 'Sydney Currency 3'
            ]
        );
        DailySalesRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Restaurant supply 4 · Mateo Rossi Orchardworks · Orchardworks'],
            [
                'supplier_name' => 'Daily Sales Restaurant supply 4 · Mateo Rossi Orchardworks · Orchardworks',
                'pack_qty' => 18,
                'next_delivery' => '2026-12-14',
                'min_order' => 18,
                'contract_until' => '2026-12-14',
                'currency_code' => 'Sydney Currency 4'
            ]
        );
        DailySalesRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Restaurant diary 1 · Clara Berg Orchardworks · Orchardworks'],
            [
                'entry_title' => 'Daily Sales Restaurant diary 1 · Clara Berg Orchardworks · Orchardworks',
                'owner_name' => 'Clara Berg Orchardworks',
                'witness_name' => 'Clara Berg Orchardworks',
                'attachment_ref' => 'Sydney File reference 1',
                'next_step' => 'Sydney Next step 1',
                'diary_note' => 'Daily Sales Restaurant diary 1 · Clara Berg Orchardworks · Orchardworks is a restaurant row for Orchardworks in Sydney, Australia. The amount on this row is 1824.00 AUD. It belongs on the Diary · Orchardworks book and is not reused by another application.'
            ]
        );
        DailySalesRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Restaurant diary 2 · Soren Rossi Orchardworks · Orchardworks'],
            [
                'entry_title' => 'Daily Sales Restaurant diary 2 · Soren Rossi Orchardworks · Orchardworks',
                'owner_name' => 'Soren Rossi Orchardworks',
                'witness_name' => 'Soren Rossi Orchardworks',
                'attachment_ref' => 'Sydney File reference 2',
                'next_step' => 'Sydney Next step 2',
                'diary_note' => 'Daily Sales Restaurant diary 2 · Soren Rossi Orchardworks · Orchardworks is a restaurant row for Orchardworks in Sydney, Australia. The amount on this row is 1848.00 AUD. It belongs on the Diary · Orchardworks book and is not reused by another application.'
            ]
        );
        DailySalesRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Restaurant diary 3 · Petra Berg Orchardworks · Orchardworks'],
            [
                'entry_title' => 'Daily Sales Restaurant diary 3 · Petra Berg Orchardworks · Orchardworks',
                'owner_name' => 'Petra Berg Orchardworks',
                'witness_name' => 'Petra Berg Orchardworks',
                'attachment_ref' => 'Sydney File reference 3',
                'next_step' => 'Sydney Next step 3',
                'diary_note' => 'Daily Sales Restaurant diary 3 · Petra Berg Orchardworks · Orchardworks is a restaurant row for Orchardworks in Sydney, Australia. The amount on this row is 1872.00 AUD. It belongs on the Diary · Orchardworks book and is not reused by another application.'
            ]
        );
        DailySalesRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Restaurant diary 4 · Nolan Rossi Orchardworks · Orchardworks'],
            [
                'entry_title' => 'Daily Sales Restaurant diary 4 · Nolan Rossi Orchardworks · Orchardworks',
                'owner_name' => 'Nolan Rossi Orchardworks',
                'witness_name' => 'Nolan Rossi Orchardworks',
                'attachment_ref' => 'Sydney File reference 4',
                'next_step' => 'Sydney Next step 4',
                'diary_note' => 'Daily Sales Restaurant diary 4 · Nolan Rossi Orchardworks · Orchardworks is a restaurant row for Orchardworks in Sydney, Australia. The amount on this row is 1896.00 AUD. It belongs on the Diary · Orchardworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'daily-sales-restaurant-open'],
            [
                'title' => 'How Orchardworks opens Daily Sales Restaurant',
                'excerpt' => 'Orchardworks keeps Daily Sales Restaurant on one screen so a restaurant team in Sydney can see jobs, stock, and cash together.',
                'body' => 'Orchardworks in Sydney runs Daily Sales Restaurant from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'daily-sales-restaurant-monday'],
            [
                'title' => 'Daily Sales Restaurant Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Daily Sales Restaurant, then Money · Orchardworks, then Diary · Orchardworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
