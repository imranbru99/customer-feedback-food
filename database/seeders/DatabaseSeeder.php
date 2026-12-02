<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerFeedbackFoodRecord;
use App\Models\CustomerFeedbackFoodParty;
use App\Models\CustomerFeedbackFoodCash;
use App\Models\CustomerFeedbackFoodCrew;
use App\Models\CustomerFeedbackFoodSupply;
use App\Models\CustomerFeedbackFoodDiary;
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
                'name' => 'Nimbusworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000090',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-feedback-food.test'],
            [
                'name' => 'Hana Pham Nimbusworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000000901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-feedback-food.test'],
            [
                'name' => 'Kenji Tan Nimbusworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000000902',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusworks',
            'legal_name' => 'Nimbusworks Customer Feedback Food',
            'tagline' => 'Customer Feedback Food in Manila',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '190 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000090',
            'company_email' => 'hello@customer-feedback-food.test',
            'whatsapp' => '6300000090',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'NIMB-0090',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerFeedbackFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Feedback Food record 1 · Hana Pham Nimbusworks · Nimbusworks'],
            [
                'ticket_no' => 'Customer Feedback Food record 1 · Hana Pham Nimbusworks · Nimbusworks',
                'table_code' => 'Manila Table 1',
                'cover_count' => 2,
                'opened_on' => '2026-12-10',
                'priority_band' => 'low',
                'source_name' => 'Hana Pham Nimbusworks'
            ]
        );
        CustomerFeedbackFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Feedback Food record 2 · Kenji Tan Nimbusworks · Nimbusworks'],
            [
                'ticket_no' => 'Customer Feedback Food record 2 · Kenji Tan Nimbusworks · Nimbusworks',
                'table_code' => 'Manila Table 2',
                'cover_count' => 7,
                'opened_on' => '2026-12-11',
                'priority_band' => 'normal',
                'source_name' => 'Kenji Tan Nimbusworks'
            ]
        );
        CustomerFeedbackFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Feedback Food record 3 · Mei Pham Nimbusworks · Nimbusworks'],
            [
                'ticket_no' => 'Customer Feedback Food record 3 · Mei Pham Nimbusworks · Nimbusworks',
                'table_code' => 'Manila Table 3',
                'cover_count' => 12,
                'opened_on' => '2026-12-12',
                'priority_band' => 'high',
                'source_name' => 'Mei Pham Nimbusworks'
            ]
        );
        CustomerFeedbackFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Feedback Food record 4 · Sora Tan Nimbusworks · Nimbusworks'],
            [
                'ticket_no' => 'Customer Feedback Food record 4 · Sora Tan Nimbusworks · Nimbusworks',
                'table_code' => 'Manila Table 4',
                'cover_count' => 17,
                'opened_on' => '2026-12-13',
                'priority_band' => 'urgent',
                'source_name' => 'Sora Tan Nimbusworks'
            ]
        );
        CustomerFeedbackFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Feedback Food party 1 · Minh Pham Nimbusworks · Nimbusworks'],
            [
                'guest_name' => 'Customer Feedback Food party 1 · Minh Pham Nimbusworks · Nimbusworks',
                'favourite_dish' => 'Manila Favourite dish 1',
                'cover_count' => 2,
                'house_account' => true,
                'owner_name' => 'Minh Pham Nimbusworks',
                'external_ref' => 'Manila External reference 1'
            ]
        );
        CustomerFeedbackFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Feedback Food party 2 · Aya Tan Nimbusworks · Nimbusworks'],
            [
                'guest_name' => 'Customer Feedback Food party 2 · Aya Tan Nimbusworks · Nimbusworks',
                'favourite_dish' => 'Manila Favourite dish 2',
                'cover_count' => 7,
                'house_account' => false,
                'owner_name' => 'Aya Tan Nimbusworks',
                'external_ref' => 'Manila External reference 2'
            ]
        );
        CustomerFeedbackFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Feedback Food party 3 · Wei Pham Nimbusworks · Nimbusworks'],
            [
                'guest_name' => 'Customer Feedback Food party 3 · Wei Pham Nimbusworks · Nimbusworks',
                'favourite_dish' => 'Manila Favourite dish 3',
                'cover_count' => 12,
                'house_account' => true,
                'owner_name' => 'Wei Pham Nimbusworks',
                'external_ref' => 'Manila External reference 3'
            ]
        );
        CustomerFeedbackFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Feedback Food party 4 · Haruto Tan Nimbusworks · Nimbusworks'],
            [
                'guest_name' => 'Customer Feedback Food party 4 · Haruto Tan Nimbusworks · Nimbusworks',
                'favourite_dish' => 'Manila Favourite dish 4',
                'cover_count' => 17,
                'house_account' => false,
                'owner_name' => 'Haruto Tan Nimbusworks',
                'external_ref' => 'Manila External reference 4'
            ]
        );
        CustomerFeedbackFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Food cash 1 · Linh Pham Nimbusworks · Nimbusworks'],
            [
                'money_title' => 'Customer Feedback Food cash 1 · Linh Pham Nimbusworks · Nimbusworks',
                'due_on' => '2026-12-10',
                'net_amount' => 1772.00,
                'paid_amount' => 1772.00,
                'money_state' => 'draft',
                'money_note' => 'Customer Feedback Food cash 1 · Linh Pham Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1772.00 PHP. It belongs on the Money · Nimbusworks book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Food cash 2 · Jiwoo Tan Nimbusworks · Nimbusworks'],
            [
                'money_title' => 'Customer Feedback Food cash 2 · Jiwoo Tan Nimbusworks · Nimbusworks',
                'due_on' => '2026-12-11',
                'net_amount' => 1796.00,
                'paid_amount' => 1796.00,
                'money_state' => 'sent',
                'money_note' => 'Customer Feedback Food cash 2 · Jiwoo Tan Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1796.00 PHP. It belongs on the Money · Nimbusworks book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Food cash 3 · An Pham Nimbusworks · Nimbusworks'],
            [
                'money_title' => 'Customer Feedback Food cash 3 · An Pham Nimbusworks · Nimbusworks',
                'due_on' => '2026-12-12',
                'net_amount' => 1820.00,
                'paid_amount' => 1820.00,
                'money_state' => 'partial',
                'money_note' => 'Customer Feedback Food cash 3 · An Pham Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1820.00 PHP. It belongs on the Money · Nimbusworks book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Feedback Food cash 4 · Riku Tan Nimbusworks · Nimbusworks'],
            [
                'money_title' => 'Customer Feedback Food cash 4 · Riku Tan Nimbusworks · Nimbusworks',
                'due_on' => '2026-12-13',
                'net_amount' => 1844.00,
                'paid_amount' => 1844.00,
                'money_state' => 'paid',
                'money_note' => 'Customer Feedback Food cash 4 · Riku Tan Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1844.00 PHP. It belongs on the Money · Nimbusworks book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Food crew 1 · Hana Pham Nimbusworks · Nimbusworks'],
            [
                'crew_name' => 'Customer Feedback Food crew 1 · Hana Pham Nimbusworks · Nimbusworks',
                'hourly_rate' => 1783.00,
                'hired_on' => '2026-12-10',
                'hours_week' => 2,
                'review_on' => '2026-12-10',
                'language_name' => 'Hana Pham Nimbusworks'
            ]
        );
        CustomerFeedbackFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Food crew 2 · Kenji Tan Nimbusworks · Nimbusworks'],
            [
                'crew_name' => 'Customer Feedback Food crew 2 · Kenji Tan Nimbusworks · Nimbusworks',
                'hourly_rate' => 1807.00,
                'hired_on' => '2026-12-11',
                'hours_week' => 7,
                'review_on' => '2026-12-11',
                'language_name' => 'Kenji Tan Nimbusworks'
            ]
        );
        CustomerFeedbackFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Food crew 3 · Mei Pham Nimbusworks · Nimbusworks'],
            [
                'crew_name' => 'Customer Feedback Food crew 3 · Mei Pham Nimbusworks · Nimbusworks',
                'hourly_rate' => 1831.00,
                'hired_on' => '2026-12-12',
                'hours_week' => 12,
                'review_on' => '2026-12-12',
                'language_name' => 'Mei Pham Nimbusworks'
            ]
        );
        CustomerFeedbackFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Feedback Food crew 4 · Sora Tan Nimbusworks · Nimbusworks'],
            [
                'crew_name' => 'Customer Feedback Food crew 4 · Sora Tan Nimbusworks · Nimbusworks',
                'hourly_rate' => 1855.00,
                'hired_on' => '2026-12-13',
                'hours_week' => 17,
                'review_on' => '2026-12-13',
                'language_name' => 'Sora Tan Nimbusworks'
            ]
        );
        CustomerFeedbackFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Food supply 1 · Minh Pham Nimbusworks · Nimbusworks'],
            [
                'supplier_name' => 'Customer Feedback Food supply 1 · Minh Pham Nimbusworks · Nimbusworks',
                'pack_qty' => 2,
                'next_delivery' => '2026-12-10',
                'contact_name' => 'Minh Pham Nimbusworks',
                'contract_until' => '2026-12-10',
                'supply_note' => 'Customer Feedback Food supply 1 · Minh Pham Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1794.00 PHP. It belongs on the Suppliers · Customer Feedback Food book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Food supply 2 · Aya Tan Nimbusworks · Nimbusworks'],
            [
                'supplier_name' => 'Customer Feedback Food supply 2 · Aya Tan Nimbusworks · Nimbusworks',
                'pack_qty' => 7,
                'next_delivery' => '2026-12-11',
                'contact_name' => 'Aya Tan Nimbusworks',
                'contract_until' => '2026-12-11',
                'supply_note' => 'Customer Feedback Food supply 2 · Aya Tan Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1818.00 PHP. It belongs on the Suppliers · Customer Feedback Food book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Food supply 3 · Wei Pham Nimbusworks · Nimbusworks'],
            [
                'supplier_name' => 'Customer Feedback Food supply 3 · Wei Pham Nimbusworks · Nimbusworks',
                'pack_qty' => 12,
                'next_delivery' => '2026-12-12',
                'contact_name' => 'Wei Pham Nimbusworks',
                'contract_until' => '2026-12-12',
                'supply_note' => 'Customer Feedback Food supply 3 · Wei Pham Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1842.00 PHP. It belongs on the Suppliers · Customer Feedback Food book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Feedback Food supply 4 · Haruto Tan Nimbusworks · Nimbusworks'],
            [
                'supplier_name' => 'Customer Feedback Food supply 4 · Haruto Tan Nimbusworks · Nimbusworks',
                'pack_qty' => 17,
                'next_delivery' => '2026-12-13',
                'contact_name' => 'Haruto Tan Nimbusworks',
                'contract_until' => '2026-12-13',
                'supply_note' => 'Customer Feedback Food supply 4 · Haruto Tan Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1866.00 PHP. It belongs on the Suppliers · Customer Feedback Food book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Food diary 1 · Linh Pham Nimbusworks · Nimbusworks'],
            [
                'entry_title' => 'Customer Feedback Food diary 1 · Linh Pham Nimbusworks · Nimbusworks',
                'owner_name' => 'Linh Pham Nimbusworks',
                'severity' => 'info',
                'minutes_spent' => 2,
                'cost_impact' => 1805.00,
                'diary_note' => 'Customer Feedback Food diary 1 · Linh Pham Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1805.00 PHP. It belongs on the Diary · Nimbusworks book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Food diary 2 · Jiwoo Tan Nimbusworks · Nimbusworks'],
            [
                'entry_title' => 'Customer Feedback Food diary 2 · Jiwoo Tan Nimbusworks · Nimbusworks',
                'owner_name' => 'Jiwoo Tan Nimbusworks',
                'severity' => 'watch',
                'minutes_spent' => 7,
                'cost_impact' => 1829.00,
                'diary_note' => 'Customer Feedback Food diary 2 · Jiwoo Tan Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1829.00 PHP. It belongs on the Diary · Nimbusworks book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Food diary 3 · An Pham Nimbusworks · Nimbusworks'],
            [
                'entry_title' => 'Customer Feedback Food diary 3 · An Pham Nimbusworks · Nimbusworks',
                'owner_name' => 'An Pham Nimbusworks',
                'severity' => 'act',
                'minutes_spent' => 12,
                'cost_impact' => 1853.00,
                'diary_note' => 'Customer Feedback Food diary 3 · An Pham Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1853.00 PHP. It belongs on the Diary · Nimbusworks book and is not reused by another application.'
            ]
        );
        CustomerFeedbackFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Feedback Food diary 4 · Riku Tan Nimbusworks · Nimbusworks'],
            [
                'entry_title' => 'Customer Feedback Food diary 4 · Riku Tan Nimbusworks · Nimbusworks',
                'owner_name' => 'Riku Tan Nimbusworks',
                'severity' => 'stop',
                'minutes_spent' => 17,
                'cost_impact' => 1877.00,
                'diary_note' => 'Customer Feedback Food diary 4 · Riku Tan Nimbusworks · Nimbusworks is a restaurant row for Nimbusworks in Manila, Philippines. The amount on this row is 1877.00 PHP. It belongs on the Diary · Nimbusworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-feedback-food-open'],
            [
                'title' => 'How Nimbusworks opens Customer Feedback Food',
                'excerpt' => 'In Manila, Nimbusworks runs Customer Feedback Food as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Nimbusworks in Manila runs Customer Feedback Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-feedback-food-monday'],
            [
                'title' => 'Customer Feedback Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Customer Feedback Food, then Money · Nimbusworks, then Diary · Nimbusworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
